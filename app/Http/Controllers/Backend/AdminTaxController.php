<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller; 
use App\Models\Tax;
use Intervention\Image\Facades\Image;
use Illuminate\Support\Facades\File;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AdminTaxController extends Controller
{
    public function backend_Tax_Index()
    {
        $tax = Tax::first();

        return view('backend.taxes.index', compact(
            'tax',
        ));
    }

    public function backend_Tax_Update(Request $request)
    {
        try {

            $tax = Tax::first();

            $request->validate([
                'title' => ['required', 'min:1', 'max:100'],
                'percentage' => ['required', 'min:1', 'max:100'],
                'status' => ['required', 'min:1', 'max:100'],
            ]);

            $dataToUpdate = [
                'title' => $request->title ?? null,
                'percentage' => $request->percentage ?? null,
                'status' => $request->status ?? null,
            ];

            $value = $tax->update($dataToUpdate);
            if (!$tax) {
                abort(404);
            }
            return redirect()->back()->with('success_message', 'Tax Updated!');
        } catch (\Exception $e) {
            return redirect()->back()->with('success_message', 'An error occurred: ' . $e->getMessage());
        }
    }
}
