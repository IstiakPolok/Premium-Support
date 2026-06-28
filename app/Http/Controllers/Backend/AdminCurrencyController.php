<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Currency;
use Intervention\Image\Facades\Image;
use Illuminate\Support\Facades\File;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AdminCurrencyController extends Controller
{
    public function backend_Currency_Index()
    {
        $currency = Currency::first();

        return view('backend.currency.index', compact(
            'currency',
        ));
    }

    public function backend_Currency_Update(Request $request)
    {
        try {

            $currency = Currency::first();

            $request->validate([
                'currency_name' => ['required', 'min:1', 'max:100'],
                'currency_icon' => ['required', 'min:1', 'max:100'],
                'currency_position' => ['required', 'min:1', 'max:100'],
                'currency_status' => ['required', 'min:1', 'max:100'],
            ]);

            $dataToUpdate = [
                'currency_name' => $request->currency_name ?? null,
                'currency_icon' => $request->currency_icon ?? null,
                'currency_position' => $request->currency_position ?? null,
                'currency_status' => $request->currency_status ?? null,
            ];

            $value = $currency->update($dataToUpdate);
            if (!$currency) {
                abort(404);
            }
            return redirect()->back()->with('success_message', 'Currency Updated!');
        } catch (\Exception $e) {
            return redirect()->back()->with('success_message', 'An error occurred: ' . $e->getMessage());
        }
    }
}
