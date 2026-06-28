<?php

namespace Tests\Feature;

use Tests\TestCase;

class BilingualUrlCompatibilityTest extends TestCase
{
    public function test_en_path_redirects_to_existing_query_based_english_structure(): void
    {
        $this->get('/en')
            ->assertStatus(301)
            ->assertRedirect('/?lang=en');
    }

    public function test_ar_path_redirects_to_existing_query_based_arabic_structure(): void
    {
        $this->get('/ar')
            ->assertStatus(301)
            ->assertRedirect('/?lang=ar');
    }

    public function test_singular_terms_condition_redirects_to_canonical_policy_page(): void
    {
        $this->get('/terms-condition')
            ->assertStatus(301)
            ->assertRedirect('/terms-and-conditions');
    }
}
