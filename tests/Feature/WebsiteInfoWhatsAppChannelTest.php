<?php

namespace Tests\Feature;

use App\Models\WebsiteInfo;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class WebsiteInfoWhatsAppChannelTest extends TestCase
{
    private ?WebsiteInfo $websiteInfo = null;
    private array $originalAttributes = [];

    protected function tearDown(): void
    {
        if ($this->websiteInfo && $this->websiteInfo->exists && $this->originalAttributes !== []) {
            $this->websiteInfo->forceFill($this->originalAttributes)->save();
        }

        parent::tearDown();
    }

    public function test_website_info_accepts_valid_whatsapp_channel_url(): void
    {
        if (!Schema::hasColumn('website_infos', 'whatsapp_channel')) {
            $this->markTestSkipped('website_infos.whatsapp_channel has not been migrated.');
        }

        $websiteInfo = $this->websiteInfo();

        $this
            ->withoutMiddleware()
            ->from(route('backend_Website_Info_Index'))
            ->post(route('backend_Website_Info_Update'), [
                'website_name' => $websiteInfo->website_name ?: 'Premium Support Facility Management Ltd',
                'welcome_message' => $websiteInfo->welcome_message ?: 'Welcome to Premium Support Facility Management Ltd',
                'email' => $websiteInfo->email ?: 'info@premium-sa.com',
                'number' => $websiteInfo->number ?: '+966126969308',
                'wattsup_number' => $websiteInfo->wattsup_number ?: '+966510502530',
                'whatsapp_channel' => 'https://www.whatsapp.com/channel/0029Vatgm4G96H4Ybl9BEW2w',
            ])
            ->assertSessionHasNoErrors()
            ->assertRedirect();

        $this->assertSame(
            'https://www.whatsapp.com/channel/0029Vatgm4G96H4Ybl9BEW2w',
            $websiteInfo->fresh()->whatsapp_channel
        );
    }

    public function test_website_info_rejects_non_whatsapp_channel_url(): void
    {
        if (!Schema::hasColumn('website_infos', 'whatsapp_channel')) {
            $this->markTestSkipped('website_infos.whatsapp_channel has not been migrated.');
        }

        $websiteInfo = $this->websiteInfo();
        $before = $websiteInfo->whatsapp_channel;

        $this
            ->withoutMiddleware()
            ->from(route('backend_Website_Info_Index'))
            ->post(route('backend_Website_Info_Update'), [
                'website_name' => $websiteInfo->website_name ?: 'Premium Support Facility Management Ltd',
                'welcome_message' => $websiteInfo->welcome_message ?: 'Welcome to Premium Support Facility Management Ltd',
                'email' => $websiteInfo->email ?: 'info@premium-sa.com',
                'number' => $websiteInfo->number ?: '+966126969308',
                'wattsup_number' => $websiteInfo->wattsup_number ?: '+966510502530',
                'whatsapp_channel' => 'https://example.com/channel/0029Vatgm4G96H4Ybl9BEW2w',
            ])
            ->assertSessionHasErrors('whatsapp_channel');

        $this->assertSame($before, $websiteInfo->fresh()->whatsapp_channel);
    }

    private function websiteInfo(): WebsiteInfo
    {
        if ($this->websiteInfo) {
            return $this->websiteInfo;
        }

        $this->websiteInfo = WebsiteInfo::firstOrCreate(
            ['id' => 1],
            [
                'website_name' => 'Premium Support Facility Management Ltd',
                'welcome_message' => 'Welcome to Premium Support Facility Management Ltd',
                'email' => 'info@premium-sa.com',
                'number' => '+966126969308',
                'wattsup_number' => '+966510502530',
                'image' => 'default.png',
            ]
        );

        $this->originalAttributes = $this->websiteInfo->getAttributes();

        return $this->websiteInfo;
    }
}
