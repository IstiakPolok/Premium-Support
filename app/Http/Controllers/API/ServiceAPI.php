<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Service;
use App\Support\PublicMedia;
use Illuminate\Http\Request;

class ServiceAPI extends Controller
{
    function serviceAPI(Request $request, $slug = null)
    {
        if ($slug) {
            // If slug is provided, retrieve the specific service
            $service = Service::visibleSlug($slug)->first();
            if (!$service) {
                return response()->json(['error' => 'Service not found'], 404);
            }

            return response()->json($this->normalizePublicService($service));
        } else {
            // If no slug is provided, return all services
            $services = Service::publiclyVisible()->orderBy('title')->get()->map(function ($service) {
                return $this->normalizePublicService($service);
            });

            return response()->json($services);
        }
    }

    private function normalizePublicService(Service $service): Service
    {
        $service->image = asset('media/service/' . PublicMedia::safeFilename($service->image));

        $contact = config('psfm.contact');
        $legacyDomain = 'premium-sa.com';
        $legacyInfoAlias = 'info.psfm.sa';
        $legacyPublicAlias = 'psfm.sa';
        $legacyValues = [
            'info@' . $legacyDomain,
            $legacyInfoAlias . '@gmail.com',
            $legacyPublicAlias . '@gmail.com',
            $legacyDomain . '@gmail.com',
        ];

        foreach (['title', 'sort_description', 'description', 'meta_title', 'meta_description', 'meta_keywords', 'categories'] as $field) {
            if (is_string($service->{$field} ?? null)) {
                $service->{$field} = str_ireplace($legacyValues, $contact['email'], $service->{$field});
                $service->{$field} = strtr($service->{$field}, config('psfm.services.public_text_replacements', []));
            }
        }

        $publicTitle = data_get(trans('site.service_names'), $service->slug);
        if (is_string($publicTitle) && !str_starts_with($publicTitle, 'site.')) {
            $service->title = $publicTitle;
        }

        $publicSummary = data_get(trans('site.service_summaries'), $service->slug);
        if (is_string($publicSummary) && !str_starts_with($publicSummary, 'site.')) {
            $service->sort_description = $publicSummary;
        }

        return $service;
    }
}
