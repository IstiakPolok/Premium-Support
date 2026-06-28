<?php

namespace App\Support;

use App\Models\Blog;
use App\Models\EmailNotificationFailure;
use App\Models\Faq;
use App\Models\ManagedSite;
use App\Models\PsfmMediaAuditIssue;
use App\Models\PsfmMediaAuditRun;
use App\Models\SeoAutomationSetting;
use App\Models\SeoTopicQueue;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Schema;

class AdminDashboardSnapshot
{
    public static function make(): array
    {
        $settings = Schema::hasTable('seo_automation_settings') ? SeoAutomationSetting::current() : null;
        $englishIssues = (array) data_get($settings?->english_seo_health, 'counts', []);
        $arabicIssues = (array) data_get($settings?->arabic_seo_health, 'counts', []);
        $faqGeneratedColumn = Schema::hasTable('faqs') && Schema::hasColumn('faqs', 'is_generated_draft');

        return [
            'faq_review' => [
                'label' => 'FAQ Drafts',
                'value' => Schema::hasTable('faqs') ? Faq::where('status', 0)->count() : 0,
                'detail' => $faqGeneratedColumn
                    ? Faq::where('is_generated_draft', true)->whereIn('status', [0, 2])->count() . ' generated waiting for review'
                    : 'Generated FAQ support not migrated yet',
                'route' => route('backend_Faq_Drafts'),
                'tone' => 'warning',
            ],
            'seo_queue' => [
                'label' => 'SEO Queue',
                'value' => Schema::hasTable('seo_topic_queues') ? SeoTopicQueue::where('status', 'queued')->whereNull('generated_blog_id')->count() : 0,
                'detail' => 'Queued topics ready for draft generation',
                'route' => route('backend_Seo_Automation_Index'),
                'tone' => 'primary',
            ],
            'generated_drafts' => [
                'label' => 'Blog Drafts',
                'value' => Schema::hasTable('blogs') && Schema::hasColumn('blogs', 'is_generated_draft')
                    ? Blog::where('is_generated_draft', true)->where('status', 0)->count()
                    : 0,
                'detail' => 'Generated SEO drafts pending approval',
                'route' => route('backend_Blogs_Drafts'),
                'tone' => 'info',
            ],
            'seo_issues' => [
                'label' => 'SEO Signals',
                'value' => (int) ($englishIssues['total_issues'] ?? 0) + (int) ($arabicIssues['total_issues'] ?? 0),
                'detail' => 'English + Arabic audit signals for review',
                'route' => route('backend_Seo_Automation_Index'),
                'tone' => 'danger',
            ],
            'sitemap' => [
                'label' => 'Sitemap / Robots',
                'value' => (File::exists(base_path('sitemap.xml')) ? 1 : 0) + ((File::exists(base_path('robots.txt')) || File::exists(public_path('robots.txt'))) ? 1 : 0),
                'detail' => '2 means sitemap and robots are available',
                'route' => route('backend_Seo_Automation_Index'),
                'tone' => 'success',
            ],
            'email_failures' => [
                'label' => 'Email Failures',
                'value' => Schema::hasTable('email_notification_failures') ? EmailNotificationFailure::whereNull('resolved_at')->count() : 0,
                'detail' => 'Unresolved delivery warnings',
                'route' => route('backend_Email_Failures_Index'),
                'tone' => 'secondary',
            ],
            'managed_sites' => [
                'label' => 'Managed Sites',
                'value' => Schema::hasTable('managed_sites') ? ManagedSite::where('status', 'active')->count() : 0,
                'detail' => Schema::hasTable('managed_sites')
                    ? ManagedSite::whereHas('latestCheck', fn ($query) => $query->where('homepage_ok', false))->count() . ' site(s) need review'
                    : 'Multi-site monitor not migrated yet',
                'route' => route('backend_Multi_Site_Index'),
                'tone' => 'primary',
            ],
            'media_speed' => [
                'label' => 'Media & Speed',
                'value' => Schema::hasTable('psfm_media_audit_issues') ? PsfmMediaAuditIssue::whereNotIn('status', ['Fixed', 'Rejected', 'Rechecked'])->count() : 0,
                'detail' => Schema::hasTable('psfm_media_audit_runs')
                    ? 'Latest scan: ' . (PsfmMediaAuditRun::latest()->value('finished_at') ?: 'waiting for first run')
                    : 'Media health monitor not migrated yet',
                'route' => route('backend_Media_Speed_Health_Index'),
                'tone' => 'warning',
            ],
        ];
    }
}
