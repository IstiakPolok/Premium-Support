<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class ProgrammaticSeoRouteTest extends TestCase
{
    use DatabaseTransactions;

    public function test_legacy_city_service_facility_management_slug_redirects_to_city_page(): void
    {
        $this->get('/locations/jeddah/facility-management')
            ->assertStatus(301)
            ->assertRedirect('/locations/jeddah');
    }
}
