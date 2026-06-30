<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Visitor;
use Illuminate\Http\Request;

class AdminVisitorViewController extends Controller
{
    public function backend_Website_Visitor(Request $request)
    {
        $visitorSearch = trim((string) $request->query('search', ''));

        $visitorQuery = Visitor::query();

        if ($visitorSearch !== '') {
            $visitorQuery->where(function ($query) use ($visitorSearch) {
                if (ctype_digit($visitorSearch)) {
                    $query->orWhere('id', (int) $visitorSearch);
                }

                $query
                    ->orWhere('ip_address', 'like', "%{$visitorSearch}%")
                    ->orWhere('device', 'like', "%{$visitorSearch}%")
                    ->orWhere('browser', 'like', "%{$visitorSearch}%")
                    ->orWhere('country', 'like', "%{$visitorSearch}%")
                    ->orWhere('status', 'like', "%{$visitorSearch}%");
            });
        }

        $visitors = $visitorQuery->latest('id')->paginate(100)->withQueryString();
        $visitorCount = Visitor::count();
        $filteredVisitorCount = $visitors->total();

        return view('backend.visitor.index', compact(
            'visitors',
            'visitorCount',
            'visitorSearch',
            'filteredVisitorCount',
        ));
    }
}
