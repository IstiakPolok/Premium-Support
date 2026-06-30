<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Currency; 
use App\Models\PortalRequest;
use App\Models\ProductOrder;
use App\Models\ProductOrderItem;
use App\Models\ProductWishlist;
use App\Support\PortalProfileSummary;
use Illuminate\Http\Request;
use Mpdf\Mpdf;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Schema;

class MyDashboardController extends Controller
{

    public function user_My_Dashboard(Request $request, PortalProfileSummary $portalProfileSummary)
    {
        # currency
        $currency = Currency::first();

        $authUser = Auth::user()?->loadMissing(['psfmEmployee', 'psfmClient', 'psfmVendor']);
        $portalProfile = $authUser ? $portalProfileSummary->forUser($authUser) : [];
        $portalRequests = ($authUser && Schema::hasTable('portal_requests'))
            ? PortalRequest::where('user_id', $authUser->id)->latest('id')->take(8)->get()
            : collect();

        // dd($orderPriceCount);

        return view('frontend.user.my-dashboard', compact(
            'currency',
            'authUser',
            'portalProfile',
            'portalRequests',
        ));
    }

    public function employeePortal(Request $request, PortalProfileSummary $portalProfileSummary)
    {
        if (($request->user()?->portal_type ?: 'customer') !== 'employee') {
            return redirect()
                ->route('dashboard')
                ->with('error_message', 'This account is not approved for the employee portal.');
        }

        return $this->user_My_Dashboard($request, $portalProfileSummary);
    }

    public function supplierPortal(Request $request, PortalProfileSummary $portalProfileSummary)
    {
        if (($request->user()?->portal_type ?: 'customer') !== 'vendor') {
            return redirect()
                ->route('dashboard')
                ->with('error_message', 'This account is not approved for the supplier portal.');
        }

        return $this->user_My_Dashboard($request, $portalProfileSummary);
    }

    public function user_My_Invoice(string $id)
    {
        $customInvoice = $this->authorizedPortalInvoiceUser($id);

        return view('frontend.user.user-account-info-invoice', compact('customInvoice'));
    }

    public function user_My_Invoice_Download(string $id)
    {
        $customInvoice = $this->authorizedPortalInvoiceUser($id);
        $html = view('frontend.user.user-account-info-invoice', compact('customInvoice'))->render();

        File::ensureDirectoryExists(storage_path('app/mpdf'));

        $mpdf = new Mpdf([
            'tempDir' => storage_path('app/mpdf'),
        ]);
        $mpdf->WriteHTML($html);

        return response($mpdf->Output('psfm-account-overview.pdf', 'S'), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="psfm-account-overview.pdf"',
        ]);
    }

    private function authorizedPortalInvoiceUser(string $id)
    {
        $authUser = Auth::user();

        abort_unless($authUser && (string) $authUser->id === (string) $id, 403);

        return $authUser;
    }
}
