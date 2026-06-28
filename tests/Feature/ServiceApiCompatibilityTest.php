<?php

namespace Tests\Feature;

use App\Models\Service;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class ServiceApiCompatibilityTest extends TestCase
{
    use DatabaseTransactions;

    public function test_corrected_service_data_api_path_matches_legacy_service_deta_path(): void
    {
        $service = Service::updateOrCreate(
            ['slug' => 'facilities-management'],
            [
                'title' => 'QA TEST - DO NOT PUBLISH Service API',
                'sort_description' => 'Compatibility route test.',
                'description' => '<p>Compatibility route test.</p>',
                'categories' => 'Facility Management',
                'image' => 'qa-service-api.jpg',
                'status' => 1,
            ]
        );

        $legacyResponse = $this->getJson('/api/service-deta/token=4325634634/facilities-management');
        $correctedResponse = $this->getJson('/api/service-data/token=4325634634/facilities-management');

        $legacyResponse
            ->assertOk()
            ->assertJsonPath('id', $service->id)
            ->assertJsonPath('slug', 'facilities-management');

        $correctedResponse
            ->assertOk()
            ->assertJsonPath('id', $legacyResponse->json('id'))
            ->assertJsonPath('slug', $legacyResponse->json('slug'))
            ->assertJsonPath('title', $legacyResponse->json('title'));

        $this->assertSame($legacyResponse->json(), $correctedResponse->json());
    }
}
