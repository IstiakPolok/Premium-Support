param(
    [Parameter(Mandatory = $true)]
    [string]$EncodedConfig,

    [string]$RemoteRoot = "/home/dh_8hnbj2/premium-sa.com",
    [string]$PublicBaseUrl = "https://www.premium-sa.com",
    [string]$ReportDir = "deployment-packages"
)

$ErrorActionPreference = "Stop"

$api = "https://us-west-files.dreamhost.com/application/api/api.php"
$decoded = [Text.Encoding]::UTF8.GetString([Convert]::FromBase64String($EncodedConfig)) | ConvertFrom-Json
$stamp = Get-Date -Format "yyyyMMdd-HHmmss"
$tokenBytes = New-Object byte[] 32
$rng = [System.Security.Cryptography.RandomNumberGenerator]::Create()
try {
    $rng.GetBytes($tokenBytes)
} finally {
    $rng.Dispose()
}
$token = (($tokenBytes | ForEach-Object { $_.ToString("x2") }) -join "")
$runnerName = "codex-daily-draft-activation-$stamp.php"
$remoteRunner = $RemoteRoot.TrimEnd("/") + "/" + $runnerName
$runnerUrl = $PublicBaseUrl.TrimEnd("/") + "/" + $runnerName + "?token=" + $token

$script:cfg = @{
    host = "205.196.217.83"
    port = 22
    remoteUsername = "dh_8hnbj2"
    initialDirectory = "/"
    authenticationModeName = $decoded.c.m
    password = $decoded.c.p
}

function Invoke-Monsta {
    param([string]$Action, [hashtable]$Context)

    $request = @{
        connectionType = "sftp"
        configuration = $script:cfg
        actionName = $Action
        context = $Context
    } | ConvertTo-Json -Depth 20 -Compress

    Invoke-RestMethod -Uri $api -Method Post -ContentType "application/x-www-form-urlencoded" -Body @{ request = $request } -TimeoutSec 120
}

$runner = @"
<?php
declare(strict_types=1);
`$expectedToken = '$token';
if (!isset(`$_GET['token']) || !hash_equals(`$expectedToken, (string) `$_GET['token'])) {
    http_response_code(403);
    echo json_encode(['ok' => false, 'error' => 'Forbidden']);
    exit;
}

header('Content-Type: application/json; charset=utf-8');
set_time_limit(300);
ini_set('display_errors', '0');

try {
    require __DIR__ . '/vendor/autoload.php';
    `$app = require __DIR__ . '/bootstrap/app.php';
    `$kernel = `$app->make(Illuminate\Contracts\Console\Kernel::class);
    `$kernel->bootstrap();

    `$result = ['ok' => true, 'stamp' => '$stamp'];
    `$backupExit = `$kernel->call('psfm:backup-local');
    `$result['backup'] = [
        'exit_code' => `$backupExit,
        'output' => substr(`$kernel->output(), 0, 2000),
    ];

    if (`$backupExit !== 0) {
        throw new RuntimeException('Database backup command failed before activation.');
    }

    if (!Illuminate\Support\Facades\Schema::hasTable('seo_automation_settings')
        || !Illuminate\Support\Facades\Schema::hasTable('seo_topic_queues')
        || !Illuminate\Support\Facades\Schema::hasTable('blogs')) {
        throw new RuntimeException('Required SEO automation tables are missing.');
    }

    `$settings = App\Models\SeoAutomationSetting::current();
    `$result['before'] = [
        'daily_generation_enabled' => (bool) `$settings->daily_generation_enabled,
        'auto_publish_enabled' => (bool) `$settings->auto_publish_enabled,
        'default_generation_time' => `$settings->default_generation_time ?: '09:00',
        'queued_topics' => App\Models\SeoTopicQueue::where('status', 'queued')->whereNull('generated_blog_id')->count(),
        'review_drafts' => App\Models\Blog::where('is_generated_draft', true)->where('status', 0)->count(),
    ];

    `$seedExit = `$kernel->call('db:seed', ['--class' => 'PsfmSeoAutomationSeeder', '--force' => true]);
    `$result['seed'] = [
        'exit_code' => `$seedExit,
        'output' => substr(`$kernel->output(), 0, 2000),
    ];

    if (`$seedExit !== 0) {
        throw new RuntimeException('Approved SEO topic queue seed failed.');
    }

    `$settings->update([
        'daily_generation_enabled' => true,
        'auto_publish_enabled' => false,
        'default_generation_time' => `$settings->default_generation_time ?: '09:00',
    ]);

    `$generateExit = `$kernel->call('seo:generate-daily-blog', ['--force' => true]);
    `$generateOutput = `$kernel->output();
    `$settings = App\Models\SeoAutomationSetting::current()->fresh();
    `$latestDraft = App\Models\Blog::where('is_generated_draft', true)->latest('id')->first();
    `$latestLog = App\Models\SeoGenerationLog::latest('id')->first();

    App\Models\SeoGenerationLog::create([
        'action' => 'daily_draft_live_activation',
        'status' => 'completed',
        'message' => 'Review-first daily SEO draft generation enabled live. Auto-publish kept off. Approved queue refreshed and one proof run attempted.',
        'context' => [
            'seed_exit_code' => `$seedExit,
            'generate_exit_code' => `$generateExit,
            'generate_output' => substr(`$generateOutput, 0, 1000),
            'guardrail' => 'Generated drafts remain unpublished/noindex. No sitemap, route, slug, canonical, redirect, backlink, Google, DNS, or public page publish action was performed.',
        ],
    ]);

    `$result['after'] = [
        'daily_generation_enabled' => (bool) `$settings->daily_generation_enabled,
        'auto_publish_enabled' => (bool) `$settings->auto_publish_enabled,
        'default_generation_time' => `$settings->default_generation_time ?: '09:00',
        'queued_topics' => App\Models\SeoTopicQueue::where('status', 'queued')->whereNull('generated_blog_id')->count(),
        'review_drafts' => App\Models\Blog::where('is_generated_draft', true)->where('status', 0)->count(),
    ];
    `$result['generate'] = [
        'exit_code' => `$generateExit,
        'output' => substr(`$generateOutput, 0, 2000),
    ];
    `$result['latest_draft'] = `$latestDraft ? [
        'id' => `$latestDraft->id,
        'title' => `$latestDraft->title,
        'slug' => `$latestDraft->slug,
        'status' => (int) `$latestDraft->status,
        'meta_robots' => `$latestDraft->meta_robots,
        'is_generated_draft' => (bool) `$latestDraft->is_generated_draft,
    ] : null;
    `$result['latest_log'] = `$latestLog ? [
        'action' => `$latestLog->action,
        'status' => `$latestLog->status,
        'message' => `$latestLog->message,
    ] : null;

    echo json_encode(`$result, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
} catch (Throwable `$e) {
    http_response_code(500);
    echo json_encode(['ok' => false, 'error' => `$e->getMessage()], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
}
"@

$temp = $null
try {
    $temp = New-TemporaryFile
    Set-Content -Path $temp -Value $runner -Encoding UTF8

    $upload = Invoke-Monsta "putFileContents" @{
        remotePath = $remoteRunner
        fileContents = [Convert]::ToBase64String([IO.File]::ReadAllBytes($temp))
        originalFileContents = $null
        confirmOverwrite = $true
    }

    if (-not $upload.success) {
        throw "Unable to upload activation runner."
    }

    $response = Invoke-WebRequest -Uri $runnerUrl -TimeoutSec 180 -UseBasicParsing
    New-Item -ItemType Directory -Force -Path $ReportDir | Out-Null
    $reportPath = Join-Path $ReportDir "daily-draft-live-activation-$stamp.json"
    Set-Content -Path $reportPath -Value $response.Content -Encoding UTF8
    Write-Output $response.Content
    Write-Output "REPORT=$reportPath"
} finally {
    if ($temp -and (Test-Path $temp)) {
        Remove-Item $temp -Force
    }

    try {
        Invoke-Monsta "deleteFile" @{ remotePath = $remoteRunner } | Out-Null
    } catch {
    }
}
