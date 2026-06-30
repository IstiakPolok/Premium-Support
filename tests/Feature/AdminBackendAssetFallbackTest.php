<?php

namespace Tests\Feature;

use Tests\TestCase;

class AdminBackendAssetFallbackTest extends TestCase
{
    public function test_backend_theme_asset_fallback_serves_existing_admin_css(): void
    {
        $response = $this
            ->get('/backend/assets/css/theme.min.css')
            ->assertOk();

        $cacheControl = (string) $response->headers->get('cache-control');

        $this->assertStringContainsString('public', $cacheControl);
        $this->assertStringContainsString('max-age=31536000', $cacheControl);
        $this->assertStringContainsString('immutable', $cacheControl);
    }

    public function test_backend_asset_fallback_blocks_path_traversal(): void
    {
        $this
            ->get('/backend/assets/%2e%2e/.env')
            ->assertNotFound();
    }
}
