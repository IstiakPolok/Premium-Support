<?php

use App\Http\Controllers\API\ServiceAPI;
use App\Http\Controllers\Frontend\LeadCaptureController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


Route::get('/service-deta/token=4325634634/{slug?}', [ServiceAPI::class, 'serviceAPI'])->name('serviceAPI');
Route::get('/service-data/token=4325634634/{slug?}', [ServiceAPI::class, 'serviceAPI'])->name('serviceAPI.compat');
Route::post('/lead-ingest', [LeadCaptureController::class, 'apiIngest'])->name('api_Lead_Ingest');
