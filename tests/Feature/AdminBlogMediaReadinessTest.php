<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\Blog;
use App\Support\AdminImageUpload;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Tests\TestCase;

class AdminBlogMediaReadinessTest extends TestCase
{
    use RefreshDatabase;

    public function test_blog_index_surfaces_missing_draft_media_with_suggested_psfm_image(): void
    {
        Blog::create([
            'title' => 'QA TEST - DO NOT PUBLISH Protected Draft',
            'slug' => 'qa-protected-draft',
            'status' => 0,
            'is_generated_draft' => true,
            'meta_robots' => 'noindex,follow',
        ]);

        $this
            ->actingAs($this->admin(['blogs.view']), 'admin')
            ->get(route('backend_Blogs_Index'))
            ->assertOk()
            ->assertSee('Draft Blog Media Readiness')
            ->assertSee('QA TEST - DO NOT PUBLISH Protected Draft')
            ->assertSee('Missing image')
            ->assertSee('Missing image alt text')
            ->assertSee('psfm-facility-management-team-saudi-arabia-202606.webp');
    }

    public function test_blog_index_suggests_unused_relevant_image_when_primary_candidate_is_assigned(): void
    {
        $assignedImage = 'psfm-cleaning-commercial-site.webp';
        $unusedSuggestion = 'psfm-commercial-office-cleaning.webp';

        $this->assertFileExists(base_path('media/blog/' . $assignedImage));
        $this->assertFileExists(base_path('media/blog/' . $unusedSuggestion));

        Blog::create([
            'title' => 'QA TEST - DO NOT PUBLISH Existing Cleaning Media Owner',
            'slug' => 'qa-existing-cleaning-media-owner',
            'status' => 1,
            'image' => $assignedImage,
            'image_alt' => 'PSFM commercial cleaning team supporting a Saudi facility',
        ]);

        Blog::create([
            'title' => 'QA TEST - DO NOT PUBLISH Cleaning Draft Needs Media',
            'slug' => 'qa-cleaning-draft-needs-media',
            'status' => 0,
            'categories' => 'commercial cleaning',
            'focus_keyword' => 'commercial cleaning services Saudi Arabia',
            'is_generated_draft' => true,
            'meta_robots' => 'noindex,follow',
        ]);

        $this
            ->actingAs($this->admin(['blogs.view']), 'admin')
            ->get(route('backend_Blogs_Index'))
            ->assertOk()
            ->assertSee('QA TEST - DO NOT PUBLISH Cleaning Draft Needs Media')
            ->assertSee('<code>' . $unusedSuggestion . '</code>', false)
            ->assertDontSee('<code>' . $assignedImage . '</code>', false);
    }

    public function test_admin_status_shortcut_blocks_active_publish_when_blog_media_is_incomplete(): void
    {
        $blog = Blog::create([
            'title' => 'QA TEST - DO NOT PUBLISH Missing Media Draft',
            'slug' => 'qa-missing-media-draft',
            'status' => 0,
            'is_generated_draft' => true,
            'meta_robots' => 'noindex,follow',
        ]);

        $this
            ->actingAs($this->admin(['blogs.publish']), 'admin')
            ->from(route('backend_Blogs_Drafts'))
            ->get(route('backend_Blogs_Status', ['blog' => $blog->id, 'status' => 1]))
            ->assertRedirect(route('backend_Blogs_Drafts'))
            ->assertSessionHas('error_message');

        $blog->refresh();

        $this->assertSame('0', (string) $blog->status);
        $this->assertSame('noindex,follow', $blog->meta_robots);
    }

    public function test_admin_status_shortcut_blocks_active_publish_when_blog_image_is_reused(): void
    {
        $image = 'psfm-facility-management-team-saudi-arabia-202606.webp';
        $this->assertFileExists(base_path('media/blog/' . $image));

        Blog::create([
            'title' => 'QA TEST - DO NOT PUBLISH Existing Media Owner',
            'slug' => 'qa-existing-media-owner',
            'status' => 1,
            'image' => $image,
            'image_alt' => 'PSFM facility management team supporting a Saudi corporate site',
        ]);

        $blog = Blog::create([
            'title' => 'QA TEST - DO NOT PUBLISH Duplicate Media Draft',
            'slug' => 'qa-duplicate-media-draft',
            'status' => 0,
            'image' => $image,
            'image_alt' => 'PSFM facility management team supporting a Saudi corporate site',
            'is_generated_draft' => true,
            'meta_robots' => 'noindex,follow',
        ]);

        $response = $this
            ->actingAs($this->admin(['blogs.publish']), 'admin')
            ->from(route('backend_Blogs_Drafts'))
            ->get(route('backend_Blogs_Status', ['blog' => $blog->id, 'status' => 1]))
            ->assertRedirect(route('backend_Blogs_Drafts'))
            ->assertSessionHas('error_message');

        $this->assertStringContainsString(
            'Duplicate blog image already used',
            (string) $response->baseResponse->getSession()->get('error_message')
        );

        $blog->refresh();

        $this->assertSame('0', (string) $blog->status);
        $this->assertSame('noindex,follow', $blog->meta_robots);
    }

    public function test_admin_status_shortcut_blocks_active_publish_when_blog_image_does_not_match_topic(): void
    {
        $mismatchedImage = 'psfm-manpower-supply-warehouse-team.webp';
        $suggestedImage = 'psfm-cleaning-commercial-site.webp';

        $this->assertFileExists(base_path('media/blog/' . $mismatchedImage));
        $this->assertFileExists(base_path('media/blog/' . $suggestedImage));

        $blog = Blog::create([
            'title' => 'QA TEST - DO NOT PUBLISH Cleaning Draft With Manpower Image',
            'slug' => 'qa-cleaning-draft-with-manpower-image',
            'status' => 0,
            'categories' => 'commercial cleaning',
            'focus_keyword' => 'office cleaning services Saudi Arabia',
            'image' => $mismatchedImage,
            'image_alt' => 'PSFM manpower supply warehouse team supporting Saudi operations',
            'is_generated_draft' => true,
            'meta_robots' => 'noindex,follow',
        ]);

        $this
            ->actingAs($this->admin(['blogs.view']), 'admin')
            ->get(route('backend_Blogs_Index'))
            ->assertOk()
            ->assertSee('QA TEST - DO NOT PUBLISH Cleaning Draft With Manpower Image')
            ->assertSee('Review topic-image relevance')
            ->assertSee('<code>' . $suggestedImage . '</code>', false);

        $response = $this
            ->actingAs($this->admin(['blogs.publish']), 'admin')
            ->from(route('backend_Blogs_Drafts'))
            ->get(route('backend_Blogs_Status', ['blog' => $blog->id, 'status' => 1]))
            ->assertRedirect(route('backend_Blogs_Drafts'))
            ->assertSessionHas('error_message');

        $this->assertStringContainsString(
            'Review topic-image relevance',
            (string) $response->baseResponse->getSession()->get('error_message')
        );

        $blog->refresh();

        $this->assertSame('0', (string) $blog->status);
        $this->assertSame('noindex,follow', $blog->meta_robots);
    }

    public function test_admin_status_shortcut_allows_active_publish_when_blog_media_is_ready(): void
    {
        $image = 'psfm-facility-management-team-saudi-arabia-202606.webp';
        $this->assertFileExists(base_path('media/blog/' . $image));

        $blog = Blog::create([
            'title' => 'QA TEST - DO NOT PUBLISH Facility Management Media Ready',
            'slug' => 'qa-facility-management-media-ready',
            'status' => 0,
            'image' => $image,
            'image_alt' => 'PSFM facility management team supporting Saudi corporate operations',
            'is_generated_draft' => true,
        ]);

        $this
            ->actingAs($this->admin(['blogs.publish']), 'admin')
            ->from(route('backend_Blogs_Drafts'))
            ->get(route('backend_Blogs_Status', ['blog' => $blog->id, 'status' => 1]))
            ->assertRedirect(route('backend_Blogs_Drafts'))
            ->assertSessionHas('success_message');

        $blog->refresh();

        $this->assertSame('1', (string) $blog->status);
        $this->assertSame('index,follow', $blog->meta_robots);
    }

    public function test_admin_blog_upload_is_mirrored_to_public_media_for_frontend_rendering(): void
    {
        $source = tempnam(sys_get_temp_dir(), 'psfm-blog-upload-');
        File::put($source, str_repeat('PSFM blog media mirror test', 100));

        $upload = new UploadedFile($source, 'psfm-blog-media-mirror-test.bin', 'application/octet-stream', null, true);
        $stored = AdminImageUpload::store($upload, 'media/blog', 'qa-test-do-not-publish-blog-media-mirror');

        try {
            $this->assertFileExists(base_path('media/blog/' . $stored));
            $this->assertFileExists(public_path('media/blog/' . $stored));
            $this->assertSame(
                File::get(base_path('media/blog/' . $stored)),
                File::get(public_path('media/blog/' . $stored))
            );
        } finally {
            AdminImageUpload::delete($stored, 'media/blog');
        }

        $this->assertFileDoesNotExist(base_path('media/blog/' . $stored));
        $this->assertFileDoesNotExist(public_path('media/blog/' . $stored));
    }

    public function test_legacy_root_blog_media_is_served_from_existing_media_url(): void
    {
        $filename = 'qa-test-do-not-publish-legacy-blog-media.webp';
        $rootPath = base_path('media/blog/' . $filename);
        $publicPath = public_path('media/blog/' . $filename);

        File::ensureDirectoryExists(dirname($rootPath));
        File::delete($publicPath);
        File::put($rootPath, str_repeat('PSFM legacy blog media fallback', 100));

        try {
            $this
                ->get('/media/blog/' . $filename)
                ->assertOk();
        } finally {
            File::delete($rootPath);
            File::delete($publicPath);
        }
    }

    private function admin(array $permissions): Admin
    {
        return new Admin([
            'id' => 2606,
            'type' => 'admin',
            'status' => 1,
            'permissions' => $permissions,
        ]);
    }
}
