<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Contact;
use App\Support\LeadFollowUp;
use App\Support\LeadStatus;
use Illuminate\Support\Facades\File;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AdminContactController extends Controller
{

    public function backend_Contact_Index(Request $request)
    {
        $query = Contact::query();

        if ($request->boolean('follow_up')) {
            $query = LeadFollowUp::contactQuery();
        } elseif ($request->filled('status') && $request->input('status') !== 'all') {
            $status = $request->input('status');

            if ($status === LeadStatus::CONTACT_SPAM) {
                $query->where(function ($query) {
                    $query->where('status', LeadStatus::CONTACT_SPAM)->orWhere('spam_status', 'spam');
                });
            } elseif ($status === LeadStatus::CONTACT_PENDING) {
                $query->where(function ($query) {
                        $query->whereNull('status')->orWhere('status', LeadStatus::CONTACT_PENDING);
                    })
                    ->where(function ($query) {
                        $query->whereNull('spam_status')->orWhere('spam_status', 'clean');
                    });
            } else {
                $query->where('status', $status);
            }
        }

        $contacts = $query->latest('created_at')->latest('id')->paginate(10)->withQueryString();
        $contactsCount = Contact::count();
        $followUpCount = LeadFollowUp::contactQuery()->count();
        $statusLabels = LeadStatus::contactLabels();
        $statusCounts = collect($statusLabels)
            ->mapWithKeys(function ($label, $status) {
                if ($status === LeadStatus::CONTACT_SPAM) {
                    return [$status => Contact::where(function ($query) {
                        $query->where('status', LeadStatus::CONTACT_SPAM)->orWhere('spam_status', 'spam');
                    })->count()];
                }

                if ($status === LeadStatus::CONTACT_PENDING) {
                    return [$status => Contact::where(function ($query) {
                            $query->whereNull('status')->orWhere('status', LeadStatus::CONTACT_PENDING);
                        })
                        ->where(function ($query) {
                            $query->whereNull('spam_status')->orWhere('spam_status', 'clean');
                        })
                        ->count()];
                }

                return [$status => Contact::where('status', $status)->count()];
            })
            ->all();
        $contactIntelligence = $this->contactIntelligence($contactsCount, $followUpCount, $statusCounts);
        $contactAutomationOptions = $this->contactAutomationOptions($followUpCount, $statusCounts);

        return view('backend.contact.index', compact(
            'contacts',
            'contactsCount',
            'followUpCount',
            'statusLabels',
            'statusCounts',
            'contactIntelligence',
            'contactAutomationOptions',
        ));
    }

    public function backend_Contact_View(Contact $contact)
    {
        $statusLabels = LeadStatus::contactLabels();

        return view('backend.contact.view', compact('contact', 'statusLabels'));
    }

    public function backend_Contact_Bulk_Action(Request $request)
    {
        $validated = $request->validate([
            'contact_ids' => ['required', 'array', 'min:1'],
            'contact_ids.*' => ['integer', 'exists:contacts,id'],
            'bulk_action' => ['required', Rule::in(['mark_spam', 'delete'])],
        ]);

        $query = Contact::whereIn('id', $validated['contact_ids']);

        if ($validated['bulk_action'] === 'delete') {
            $contacts = $query->get();

            foreach ($contacts as $contact) {
                if ($contact->attachment) {
                    $path = 'media/contact/' . $contact->attachment;
                    if (File::exists($path)) {
                        File::delete($path);
                    }
                }
                $contact->delete();
            }

            return redirect()->back()->with('success_message', $contacts->count() . ' contact enquiry(s) deleted successfully.');
        }

        $count = $query->update([
            'spam_status' => 'spam',
            'status' => LeadStatus::CONTACT_SPAM,
        ]);

        return redirect()->back()->with('success_message', "{$count} contact enquiry(s) marked as spam.");
    }

    public function backend_Contact_Status(Request $request, $id)
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in(array_keys(LeadStatus::contactLabels()))],
        ]);

        Contact::findOrFail($id)->update([
            'status' => $validated['status'],
            'spam_status' => $validated['status'] === LeadStatus::CONTACT_SPAM ? 'spam' : 'clean',
        ]);

        return redirect()->back()->with('success_message', 'Contact enquiry status updated successfully.');
    }

    public function backend_Contact_Update(Request $request)
    {
        $validated = $request->validate([
            'contact_id' => ['required', 'integer', 'exists:contacts,id'],
            'status' => ['required', Rule::in(array_keys(LeadStatus::contactLabels()))],
        ]);

        Contact::findOrFail($validated['contact_id'])->update([
            'status' => $validated['status'],
            'spam_status' => $validated['status'] === LeadStatus::CONTACT_SPAM ? 'spam' : 'clean',
        ]);

        return redirect()->back()->with('success_message', 'Contact enquiry updated successfully.');
    }


    public function backend_Contact_Destory($id)
    {
        $contact = Contact::findOrFail($id);
        $deleteOldImage = 'media/contact/' . $contact->attachment;
        if (File::exists($deleteOldImage)) {
            File::delete($deleteOldImage);
        }
        $contact->delete();
        return redirect()->back()->with('success_message', 'Contact enquiry deleted successfully.');
    }

    private function contactIntelligence(int $total, int $followUp, array $statusCounts): array
    {
        $pending = (int) ($statusCounts[LeadStatus::CONTACT_PENDING] ?? 0);
        $converted = collect(LeadStatus::convertedContactStatuses())
            ->sum(fn (string $status) => (int) ($statusCounts[$status] ?? 0));
        $spam = (int) ($statusCounts[LeadStatus::CONTACT_SPAM] ?? 0);

        return [
            [
                'label' => 'Total Enquiries',
                'value' => $total,
                'description' => 'All contact enquiries captured through PSFM public forms.',
                'route' => route('backend_Contact_Index'),
                'tone' => 'bg-primary',
            ],
            [
                'label' => 'Needs Triage',
                'value' => $pending,
                'description' => 'Pending enquiries that should be validated, contacted, and assigned.',
                'route' => route('backend_Contact_Index', ['status' => LeadStatus::CONTACT_PENDING]),
                'tone' => $pending > 0 ? 'bg-warning text-dark' : 'bg-success',
            ],
            [
                'label' => 'Follow-up Queue',
                'value' => $followUp,
                'description' => 'Older pending enquiries that need WhatsApp, call, or quotation follow-up.',
                'route' => route('backend_Contact_Index', ['follow_up' => 1]),
                'tone' => $followUp > 0 ? 'bg-danger' : 'bg-success',
            ],
            [
                'label' => 'Converted Work',
                'value' => $converted,
                'description' => 'Confirmed or completed enquiries that moved into real business outcomes.',
                'route' => route('backend_Contact_Index', ['status' => LeadStatus::CONTACT_CONFIRMED]),
                'tone' => 'bg-success',
            ],
            [
                'label' => 'Spam Review',
                'value' => $spam,
                'description' => 'Spam-marked enquiries kept separate for admin review before removal.',
                'route' => route('backend_Contact_Index', ['status' => LeadStatus::CONTACT_SPAM]),
                'tone' => $spam > 0 ? 'bg-dark' : 'bg-success',
            ],
        ];
    }

    private function contactAutomationOptions(int $followUp, array $statusCounts): array
    {
        $pending = (int) ($statusCounts[LeadStatus::CONTACT_PENDING] ?? 0);
        $quoted = (int) ($statusCounts[LeadStatus::CONTACT_QUOTED] ?? 0);
        $spam = (int) ($statusCounts[LeadStatus::CONTACT_SPAM] ?? 0);

        return [
            [
                'title' => 'Lead qualification discipline',
                'description' => $pending > 0
                    ? 'Open pending enquiries first, validate phone/email, classify service intent, and move genuine opportunities to contacted or quoted.'
                    : 'Pending enquiry queue is clear. Keep every new enquiry moving through the same status discipline.',
            ],
            [
                'title' => 'Follow-up conversion control',
                'description' => $followUp > 0
                    ? 'Prioritize overdue follow-ups with WhatsApp/call outreach and record the next commercial step.'
                    : 'Follow-up queue is clean. Maintain same-day response standards for new Saudi and international enquiries.',
            ],
            [
                'title' => 'Quotation pipeline attention',
                'description' => $quoted > 0
                    ? 'Review quoted enquiries for decision timing, missing information, and handoff to customer conversion.'
                    : 'No open quoted enquiry count is visible. Use quoted status whenever a proposal or price has been shared.',
            ],
            [
                'title' => 'Spam and duplicate safety',
                'description' => $spam > 0
                    ? 'Keep spam enquiries isolated and restore only after manual review; uncertain records should not be permanently deleted.'
                    : 'Spam queue is clean. Continue using honeypot, CAPTCHA, duplicate, and suspicious-link checks before action.',
            ],
        ];
    }
}
