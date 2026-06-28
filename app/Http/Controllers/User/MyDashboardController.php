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
}
