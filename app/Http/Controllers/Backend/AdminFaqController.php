<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Faq;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class AdminFaqController extends Controller
{
    public function backend_Faq_Index()
    {
        $faqs = Faq::query()
            ->when(request()->boolean('generated_drafts') && Schema::hasColumn('faqs', 'is_generated_draft'), function ($query) {
                $query->where('is_generated_draft', true)->whereIn('status', [0, 2]);
            })
            ->latest('id')
            ->paginate(10)
            ->appends(request()->query());

        return view('backend.faqs.index', array_merge(compact('faqs'), $this->faqCounts()));
    }

    public function backend_Faq_Active()
    {
        $faqs = Faq::where('status', 1)->latest('id')->paginate(10);

        return view('backend.faqs.index', array_merge(compact('faqs'), $this->faqCounts()));
    }

    public function backend_Faq_Pending()
    {
        $faqs = Faq::where('status', 2)->latest('id')->paginate(10);

        return view('backend.faqs.index', array_merge(compact('faqs'), $this->faqCounts()));
    }

    public function backend_Faq_Drafts()
    {
        $faqs = Faq::where('status', 0)->latest('id')->paginate(10);

        return view('backend.faqs.index', array_merge(compact('faqs'), $this->faqCounts()));
    }

    public function backend_Faq_Search(Request $request)
    {
        $request->validate([
            'search' => 'required|string',
        ]);

        $query = $request->input('search');
        $faqs = Faq::where('id', 'like', '%' . $query . '%')
            ->orWhere('title', 'like', '%' . $query . '%')
            ->when(Schema::hasColumn('faqs', 'title_ar'), function ($builder) use ($query) {
                $builder->orWhere('title_ar', 'like', '%' . $query . '%');
            })
            ->paginate(10);

        return view('backend.faqs.index', array_merge(compact('faqs'), $this->faqCounts()));
    }

    public function backend_Faq_Create()
    {
        return view('backend.faqs.create');
    }

    public function backend_Faq_Store(Request $request)
    {
        $request->validate([
            'image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif,webp', 'max:20480'],
            'title' => ['required', 'min:1', 'max:255'],
            'description' => ['required', 'min:1', 'max:20000'],
            'title_ar' => ['nullable', 'max:255'],
            'description_ar' => ['nullable', 'max:20000'],
        ]);

        Faq::create($this->filterFaqData([
            'title' => $request->title,
            'slug' => $this->uniqueSlug($request->title),
            'title_ar' => $request->title_ar,
            'description' => $request->description,
            'description_ar' => $request->description_ar,
            'status' => $request->status ?? 1,
            'meta_title' => $request->meta_title ?: $request->title,
            'meta_title_ar' => $request->meta_title_ar ?: $request->title_ar,
            'meta_keywords' => $request->meta_keywords,
            'meta_keywords_ar' => $request->meta_keywords_ar,
            'meta_description' => $request->meta_description,
            'meta_description_ar' => $request->meta_description_ar,
            'review_notes' => $request->review_notes,
        ]));

        return redirect()->back()->with('success_message', 'FAQ added successfully.');
    }

    public function backend_Faq_Edit($id)
    {
        $faq = Faq::find($id);

        if (!$faq) {
            abort(404);
        }

        return view('backend.faqs.edit', compact('faq'));
    }

    public function backend_Faq_Update(Request $request, Faq $faq)
    {
        try {
            $request->validate([
                'title' => ['required', 'min:1', 'max:255'],
                'description' => ['required', 'min:1', 'max:20000'],
                'title_ar' => ['nullable', 'max:255'],
                'description_ar' => ['nullable', 'max:20000'],
            ]);

            $faq->update($this->filterFaqData([
                'title' => $request->title,
                'slug' => $this->uniqueSlug($request->title, $faq->id),
                'title_ar' => $request->title_ar,
                'description' => $request->description,
                'description_ar' => $request->description_ar,
                'status' => $request->status ?? 1,
                'meta_title' => $request->meta_title ?: $request->title,
                'meta_title_ar' => $request->meta_title_ar ?: $request->title_ar,
                'meta_keywords' => $request->meta_keywords,
                'meta_keywords_ar' => $request->meta_keywords_ar,
                'meta_description' => $request->meta_description,
                'meta_description_ar' => $request->meta_description_ar,
                'review_notes' => $request->review_notes,
            ]));

            return redirect()->back()->with('success_message', 'FAQ updated successfully.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error_message', 'An error occurred: ' . $e->getMessage());
        }
    }

    public function backend_Faq_Status(Request $request, $id)
    {
        Faq::where('id', $id)->update([
            'status' => $request->input('status'),
        ]);

        return redirect()->back()->with('success_message', 'FAQ status changed successfully.');
    }

    public function backend_Faq_Destory($id)
    {
        $faq = Faq::find($id);

        if ($faq) {
            $faq->delete();
        }

        return redirect()->back()->with('success_message', 'FAQ permanently deleted successfully.');
    }

    private function faqCounts(): array
    {
        $total = Faq::count();
        $active = Faq::where('status', 1)->count();
        $pending = Faq::where('status', 2)->count();
        $draft = Faq::where('status', 0)->count();
        $generatedDrafts = Schema::hasColumn('faqs', 'is_generated_draft')
            ? Faq::where('is_generated_draft', true)->whereIn('status', [0, 2])->count()
            : 0;

        return [
            'faq' => $total,
            'active_faqs' => $active,
            'pending_faqs' => $pending,
            'draft_faqs' => $draft,
            'generated_faq_drafts' => $generatedDrafts,
            'faqContentIntelligence' => $this->faqContentIntelligence($total, $active, $pending, $draft, $generatedDrafts),
            'faqContentOptions' => $this->faqContentOptions($pending, $draft, $generatedDrafts),
        ];
    }

    private function faqContentIntelligence(int $total, int $active, int $pending, int $draft, int $generatedDrafts): array
    {
        return [
            [
                'label' => 'FAQ Library',
                'value' => $total,
                'description' => 'All FAQ records supporting customer clarity, SEO, and service objections.',
                'route' => route('backend_Faq_Index'),
                'tone' => 'bg-primary',
            ],
            [
                'label' => 'Published FAQs',
                'value' => $active,
                'description' => 'Active FAQ content available to support public service pages.',
                'route' => route('backend_Faq_Active'),
                'tone' => 'bg-success',
            ],
            [
                'label' => 'Review Queue',
                'value' => $pending,
                'description' => 'Pending FAQ entries requiring factual, service, or Arabic review.',
                'route' => route('backend_Faq_Pending'),
                'tone' => $pending > 0 ? 'bg-warning text-dark' : 'bg-success',
            ],
            [
                'label' => 'Draft FAQs',
                'value' => $draft,
                'description' => 'Draft entries kept unpublished until approved by the admin team.',
                'route' => route('backend_Faq_Drafts'),
                'tone' => $draft > 0 ? 'bg-danger' : 'bg-success',
            ],
            [
                'label' => 'Generated Review',
                'value' => $generatedDrafts,
                'description' => 'AI-generated FAQ drafts waiting for human review and safe approval.',
                'route' => route('backend_Faq_Index', ['generated_drafts' => 1]),
                'tone' => $generatedDrafts > 0 ? 'bg-dark' : 'bg-success',
            ],
        ];
    }

    private function faqContentOptions(int $pending, int $draft, int $generatedDrafts): array
    {
        return [
            [
                'title' => 'FAQ schema safety',
                'description' => 'Only publish FAQ content that is visible, accurate, and safe for structured-data use on public pages.',
            ],
            [
                'title' => 'Generated FAQ approval',
                'description' => $generatedDrafts > 0
                    ? 'Review generated FAQ drafts for factual accuracy, Saudi service relevance, and Arabic wording before activation.'
                    : 'No generated FAQ draft backlog. Keep AI output review-first and unpublished until approved.',
            ],
            [
                'title' => 'Customer objection coverage',
                'description' => ($pending + $draft) > 0
                    ? 'Use pending and draft FAQs to answer price, scope, availability, manpower, and maintenance coordination questions.'
                    : 'FAQ queue is clean. Add new questions from real customer enquiries and sales objections.',
            ],
        ];
    }

    private function filterFaqData(array $data): array
    {
        return collect($data)
            ->filter(fn ($value, string $column) => Schema::hasColumn('faqs', $column))
            ->all();
    }

    private function uniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $base = Str::slug($title) ?: 'faq';
        $slug = $base;
        $counter = 2;

        while (Faq::where('slug', $slug)->when($ignoreId, fn ($query) => $query->where('id', '<>', $ignoreId))->exists()) {
            $slug = "{$base}-{$counter}";
            $counter++;
        }

        return $slug;
    }
}
