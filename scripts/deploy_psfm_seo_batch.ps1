param(
    [string]$PackageDir = "deployment-packages\psfm-seo-draft-batch-20260509-233201",
    [string]$RemoteRoot = "/home/dh_8hnbj2/premium-sa.com",
    [string]$SshConfig = "$HOME\.ssh\config"
)

$ErrorActionPreference = "Stop"

$expectedHash = "F84CDEB8949F076B6402058605AB55B5126063C8FB2AD7B1768D6A8C1593C80E"
$packageZip = "$PackageDir.zip"
$resolvedPackage = Resolve-Path $PackageDir
$resolvedZip = Resolve-Path $packageZip

$actualHash = (Get-FileHash $resolvedZip -Algorithm SHA256).Hash
if ($actualHash -ne $expectedHash) {
    throw "Package hash mismatch. Expected $expectedHash, got $actualHash."
}

$candidates = @(
    "psfm-premium-domain",
    "psfm-premium-domain-rsa",
    "psfm-premium-dreamhost",
    "psfm-premium-dreamhost-rsa",
    "psfm-premium-dreamhost-shared"
)

$files = @(
    "app/Http/Controllers/Backend/AdminBlogsController.php",
    "config/psfm_seo_priority.php",
    "database/seeders/PsfmThirtyDaySeoBlogDraftSeeder.php",
    "database/seeders/PsfmThirtyDaySeoBlogPublishSeeder.php",
    "docs/psfm-30-day-seo-publishing-priority.md",
    "docs/psfm-first-seo-blog-draft-batch-2026-05-09.md",
    "resources/views/backend/blogs/edit.blade.php"
)

function Invoke-Ssh {
    param(
        [Parameter(Mandatory = $true)][string]$HostAlias,
        [Parameter(Mandatory = $true)][string]$Command
    )

    & ssh -F $SshConfig -o BatchMode=yes -o ConnectTimeout=15 $HostAlias $Command
    if ($LASTEXITCODE -ne 0) {
        throw "SSH command failed on ${HostAlias}: $Command"
    }
}

function Test-RemoteCandidate {
    param([string]$HostAlias)

    $check = "cd $RemoteRoot && test -f artisan && test -f .env && test -d app && test -d config && test -d resources/views && pwd"
    & ssh -F $SshConfig -o BatchMode=yes -o ConnectTimeout=15 $HostAlias $check
    return $LASTEXITCODE -eq 0
}

$hostAlias = $null
foreach ($candidate in $candidates) {
    Write-Host "Checking SSH candidate: $candidate"
    if (Test-RemoteCandidate $candidate) {
        $hostAlias = $candidate
        break
    }
}

if (-not $hostAlias) {
    throw "No SSH candidate accepted the configured keys. Add the ED25519 or RSA public key to DreamHost user dh_8hnbj2, then rerun this script."
}

Write-Host "Using SSH host alias: $hostAlias"

$backupOutput = & ssh -F $SshConfig -o BatchMode=yes $hostAlias "cd $RemoteRoot && php artisan psfm:backup-local" 2>&1
$backupText = $backupOutput -join "`n"
if ($LASTEXITCODE -ne 0 -or ($backupText -notmatch "database backup created")) {
    $backupOutput | ForEach-Object { Write-Host $_ }
    throw "Backup gate failed. Deployment stopped before upload."
}
$backupOutput | ForEach-Object { Write-Host $_ }

$stamp = Get-Date -Format "yyyyMMdd-HHmmss"
$remoteBackupDir = "/home/dh_8hnbj2/psfm-deploy-backups/seo-draft-batch-$stamp"

Invoke-Ssh $hostAlias "mkdir -p '$remoteBackupDir/app/Http/Controllers/Backend' '$remoteBackupDir/config' '$remoteBackupDir/database/seeders' '$remoteBackupDir/docs' '$remoteBackupDir/resources/views/backend/blogs'"

foreach ($file in $files) {
    $remoteFile = "$RemoteRoot/$file"
    $remoteDir = [System.IO.Path]::GetDirectoryName($file).Replace("\", "/")
    Invoke-Ssh $hostAlias "mkdir -p '$RemoteRoot/$remoteDir'"
    Invoke-Ssh $hostAlias "if [ -f '$remoteFile' ]; then cp '$remoteFile' '$remoteBackupDir/$file'; fi"

    $localFile = Join-Path $resolvedPackage $file.Replace("/", "\")
    if (-not (Test-Path $localFile)) {
        throw "Missing local package file: $localFile"
    }

    & scp -F $SshConfig -o BatchMode=yes $localFile "${hostAlias}:$remoteFile"
    if ($LASTEXITCODE -ne 0) {
        throw "Upload failed for $file"
    }
}

Invoke-Ssh $hostAlias "cd $RemoteRoot && php artisan db:seed --class=PsfmThirtyDaySeoBlogDraftSeeder --force"
Invoke-Ssh $hostAlias "cd $RemoteRoot && php artisan db:seed --class=PsfmThirtyDaySeoBlogPublishSeeder --force"
Invoke-Ssh $hostAlias "cd $RemoteRoot && php artisan psfm:sitemap-generate"
Invoke-Ssh $hostAlias "cd $RemoteRoot && php artisan route:clear && php artisan view:clear && php artisan config:clear && php artisan cache:clear"

$verifyScript = @'
<?php

require __DIR__ . '/vendor/autoload.php';

$app = require __DIR__ . '/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$slugs = array_column(config('psfm_seo_priority.blog_first_publish_ready_batch_2026_05_09'), 'slug');
$rows = App\Models\Blog::whereIn('slug', $slugs)->get();
$housekeeping = $rows->firstWhere('slug', 'housekeeping-services-hotels-compounds-saudi-arabia');

echo json_encode([
    'expected' => count($slugs),
    'found' => $rows->count(),
    'active' => $rows->where('status', 1)->count(),
    'date_counts' => $rows->groupBy(fn ($blog) => $blog->created_at->format('Y-m-d'))->map->count()->all(),
    'housekeeping_safe' => str_contains($housekeeping->description ?? '', '/locations/cleaning-services-makkah')
        && ! str_contains($housekeeping->description ?? '', '/locations/housekeeping-services-makkah')
        && ! str_contains($housekeeping->description ?? '', 'psfm-sa.com'),
], JSON_UNESCAPED_SLASHES) . PHP_EOL;
'@

$localVerifyFile = Join-Path $env:TEMP "psfm-seo-verify-$stamp.php"
$remoteVerifyFile = "$RemoteRoot/psfm-seo-verify-$stamp.php"
Set-Content -LiteralPath $localVerifyFile -Value $verifyScript -Encoding UTF8
& scp -F $SshConfig -o BatchMode=yes $localVerifyFile "${hostAlias}:$remoteVerifyFile"
if ($LASTEXITCODE -ne 0) {
    Remove-Item -LiteralPath $localVerifyFile -ErrorAction SilentlyContinue
    throw "Upload failed for temporary verification script."
}

try {
    Invoke-Ssh $hostAlias "cd $RemoteRoot && php '$remoteVerifyFile' && rm -f '$remoteVerifyFile'"
} finally {
    Remove-Item -LiteralPath $localVerifyFile -ErrorAction SilentlyContinue
}

$expectedPages = @(
    @{ Url = "https://www.premium-sa.com/blog/facility-management-company-selection-saudi-procurement-guide"; Title = "How Saudi Procurement Teams Should Choose a Facility Management Company" },
    @{ Url = "https://www.premium-sa.com/blog/facility-management-rfq-checklist-saudi-companies"; Title = "Facility Management RFQ Checklist for Saudi Companies" },
    @{ Url = "https://www.premium-sa.com/blog/monthly-facility-management-contract-saudi-arabia"; Title = "What Is Included in a Monthly Facility Management Contract in Saudi Arabia?" },
    @{ Url = "https://www.premium-sa.com/blog/manpower-supply-checklist-saudi-commercial-industrial-sites"; Title = "Manpower Supply Checklist for Saudi Commercial and Industrial Sites" },
    @{ Url = "https://www.premium-sa.com/blog/request-manpower-supply-services-jeddah-buyer-guide"; Title = "How to Request Manpower Supply Services in Jeddah" },
    @{ Url = "https://www.premium-sa.com/blog/cleaning-services-contract-checklist-offices-malls-saudi-arabia"; Title = "Cleaning Services Contract Checklist for Offices and Malls" },
    @{ Url = "https://www.premium-sa.com/blog/daily-cleaning-vs-deep-cleaning-saudi-facilities"; Title = "Daily Cleaning vs Deep Cleaning for Saudi Facilities" },
    @{ Url = "https://www.premium-sa.com/blog/housekeeping-services-hotels-compounds-saudi-arabia"; Title = "Housekeeping Services for Hotels and Compounds in Saudi Arabia" },
    @{ Url = "https://www.premium-sa.com/blog/hvac-preventive-maintenance-checklist-commercial-buildings"; Title = "HVAC Preventive Maintenance Checklist for Commercial Buildings" },
    @{ Url = "https://www.premium-sa.com/blog/emergency-ac-maintenance-saudi-facilities-response-planning"; Title = "When Saudi Facilities Need Emergency AC Maintenance" }
)

foreach ($page in $expectedPages) {
    $url = $page.Url
    $response = Invoke-WebRequest -Uri $url -MaximumRedirection 5 -UseBasicParsing -ErrorAction Stop
    if ([int]$response.StatusCode -ne 200) {
        throw "Public URL check failed: $url returned $([int]$response.StatusCode)"
    }

    $finalUri = $null
    if ($response.BaseResponse -and $response.BaseResponse.RequestMessage -and $response.BaseResponse.RequestMessage.RequestUri) {
        $finalUri = $response.BaseResponse.RequestMessage.RequestUri.AbsoluteUri
    } elseif ($response.BaseResponse -and $response.BaseResponse.ResponseUri) {
        $finalUri = $response.BaseResponse.ResponseUri.AbsoluteUri
    }

    if ($finalUri -and $finalUri.TrimEnd("/") -ne $url.TrimEnd("/")) {
        throw "Public URL check followed a redirect instead of the article: $url ended at $finalUri"
    }

    $canonical = '<link rel="canonical" href="' + $url + '"'
    if (-not $response.Content.Contains($canonical)) {
        throw "Public URL check failed: $url did not render its own canonical tag."
    }

    if (-not $response.Content.Contains($page.Title)) {
        throw "Public URL check failed: $url did not render the expected article title."
    }
}

$sitemap = Invoke-WebRequest -Uri "https://www.premium-sa.com/sitemap.xml" -MaximumRedirection 5 -UseBasicParsing
foreach ($page in $expectedPages) {
    $url = $page.Url
    if (-not $sitemap.Content.Contains($url)) {
        throw "Sitemap missing published URL: $url"
    }
}

if (-not $sitemap.Content.Contains("https://www.premium-sa.com/locations/cleaning-services-makkah")) {
    throw "Sitemap missing approved Makkah cleaning page."
}

if ($sitemap.Content.Contains("https://www.premium-sa.com/locations/housekeeping-services-makkah")) {
    throw "Deferred Makkah housekeeping URL appeared in sitemap."
}

Write-Host "PSFM SEO blog batch deployed and verified successfully."
