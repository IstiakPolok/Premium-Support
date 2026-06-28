param(
    [string]$OutName = "live-uiux-chrome-preview-20260625"
)

$ErrorActionPreference = "Stop"

$Root = (Get-Location).Path
$OutDir = Join-Path $Root ("outputs\" + $OutName)
New-Item -ItemType Directory -Force -Path $OutDir | Out-Null

$ChromeCandidates = @(
    "$env:LOCALAPPDATA\ms-playwright\chromium-1223\chrome-win64\chrome.exe",
    "$env:LOCALAPPDATA\ms-playwright\chromium-1200\chrome-win64\chrome.exe",
    "$env:LOCALAPPDATA\ms-playwright\chromium-1181\chrome-win\chrome.exe",
    "$env:ProgramFiles\Google\Chrome\Application\chrome.exe",
    "${env:ProgramFiles(x86)}\Google\Chrome\Application\chrome.exe"
)
$Chrome = $ChromeCandidates | Where-Object { $_ -and (Test-Path -LiteralPath $_) } | Select-Object -First 1
if (-not $Chrome) {
    throw "No Chrome executable found."
}

$Base = "https://www.premium-sa.com"
$Pages = @(
    @{ Name = "home"; Route = "/" },
    @{ Name = "home-ar"; Route = "/?lang=ar" },
    @{ Name = "about"; Route = "/about" },
    @{ Name = "about-ar"; Route = "/about?lang=ar" },
    @{ Name = "services"; Route = "/service" },
    @{ Name = "services-ar"; Route = "/service?lang=ar" },
    @{ Name = "contact"; Route = "/contact" },
    @{ Name = "contact-ar"; Route = "/contact?lang=ar" },
    @{ Name = "rfq"; Route = "/rfq" },
    @{ Name = "rfq-ar"; Route = "/rfq?lang=ar" },
    @{ Name = "vendors"; Route = "/vendors-registration" },
    @{ Name = "vendors-ar"; Route = "/vendors-registration?lang=ar" },
    @{ Name = "blog"; Route = "/blog" },
    @{ Name = "blog-ar"; Route = "/blog?lang=ar" },
    @{ Name = "projects"; Route = "/project" },
    @{ Name = "projects-ar"; Route = "/project?lang=ar" },
    @{ Name = "careers"; Route = "/careers" },
    @{ Name = "careers-ar"; Route = "/careers?lang=ar" },
    @{ Name = "locations"; Route = "/locations" },
    @{ Name = "locations-ar"; Route = "/locations?lang=ar" },
    @{ Name = "privacy"; Route = "/privacy-policy" },
    @{ Name = "terms"; Route = "/terms-and-conditions" },
    @{ Name = "payment"; Route = "/payment-policy" }
)
$Devices = @(
    @{ Name = "desktop"; Width = 1440; Height = 900 },
    @{ Name = "tablet"; Width = 820; Height = 1180 },
    @{ Name = "mobile"; Width = 390; Height = 844 }
)

function Get-PageStatus {
    param([string]$Url)
    try {
        $response = Invoke-WebRequest -Uri $Url -UseBasicParsing -TimeoutSec 20 -MaximumRedirection 5
        return @{
            status = [int]$response.StatusCode
            finalUrl = $response.BaseResponse.ResponseUri.AbsoluteUri
            title = ([regex]::Match($response.Content, "<title[^>]*>(.*?)</title>", "Singleline,IgnoreCase").Groups[1].Value -replace "\s+", " ").Trim()
            h1 = ([regex]::Matches($response.Content, "<h1[^>]*>(.*?)</h1>", "Singleline,IgnoreCase") | ForEach-Object { ($_.Groups[1].Value -replace "<[^>]+>", "" -replace "\s+", " ").Trim() }) -join " | "
            length = $response.RawContentLength
        }
    } catch {
        return @{
            status = $null
            error = $_.Exception.Message
        }
    }
}

$Records = New-Object System.Collections.Generic.List[object]
$StartedAt = (Get-Date).ToString("o")

foreach ($device in $Devices) {
    foreach ($page in $Pages) {
        $url = $Base + $page.Route
        $screenshot = "{0}-{1}.png" -f $device.Name, $page.Name
        $screenshotPath = Join-Path $OutDir $screenshot
        $userDataDir = Join-Path $OutDir ("chrome-profile-" + [guid]::NewGuid().ToString("N"))
        New-Item -ItemType Directory -Force -Path $userDataDir | Out-Null
        $args = @(
            "--headless=new",
            "--disable-gpu",
            "--disable-dev-shm-usage",
            "--no-first-run",
            "--no-default-browser-check",
            "--hide-scrollbars",
            "--user-data-dir=$userDataDir",
            "--window-size=$($device.Width),$($device.Height)",
            "--virtual-time-budget=5000",
            "--screenshot=$screenshotPath",
            $url
        )
        $chromeOutput = ""
        $exitCode = $null
        try {
            $process = Start-Process -FilePath $Chrome -ArgumentList $args -Wait -PassThru -WindowStyle Hidden
            $exitCode = $process.ExitCode
        } catch {
            $chromeOutput = $_.Exception.Message
        }
        $status = Get-PageStatus -Url $url
        $Records.Add([pscustomobject]@{
            device = $device.Name
            width = $device.Width
            height = $device.Height
            page = $page.Name
            route = $page.Route
            url = $url
            screenshot = $screenshot
            screenshotExists = (Test-Path -LiteralPath $screenshotPath)
            screenshotBytes = if (Test-Path -LiteralPath $screenshotPath) { (Get-Item -LiteralPath $screenshotPath).Length } else { 0 }
            chromeExitCode = $exitCode
            chromeOutput = $chromeOutput
            status = $status
        }) | Out-Null
        Remove-Item -LiteralPath $userDataDir -Recurse -Force -ErrorAction SilentlyContinue
    }
}

$Report = [pscustomobject]@{
    auditedAt = $StartedAt
    chrome = $Chrome
    base = $Base
    output = $OutDir
    records = $Records
}
$Report | ConvertTo-Json -Depth 8 | Set-Content -Path (Join-Path $OutDir "audit-results.json") -Encoding UTF8

$Issues = New-Object System.Collections.Generic.List[object]
foreach ($record in $Records) {
    if (-not $record.screenshotExists -or $record.screenshotBytes -lt 10000 -or $record.chromeExitCode -ne 0) {
        $Issues.Add([pscustomobject]@{
            severity = "P1"
            context = "$($record.device) $($record.page)"
            issue = "Screenshot capture failed or produced very small image"
            screenshot = $record.screenshot
        }) | Out-Null
    }
    if (-not $record.status.status -or $record.status.status -ge 400) {
        $Issues.Add([pscustomobject]@{
            severity = "P1"
            context = "$($record.device) $($record.page)"
            issue = "HTTP status problem: $($record.status.status) $($record.status.error)"
            screenshot = $record.screenshot
        }) | Out-Null
    }
}
$Issues | ConvertTo-Json -Depth 8 | Set-Content -Path (Join-Path $OutDir "issues.json") -Encoding UTF8

$cards = foreach ($record in $Records) {
    "<article><h3>$($record.device) / $($record.page)</h3><p><a href='$($record.url)'>$($record.route)</a> | HTTP $($record.status.status) | $($record.width)x$($record.height)</p><a href='$($record.screenshot)'><img src='$($record.screenshot)' alt='$($record.device) $($record.page) screenshot'></a></article>"
}
$html = @"
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>PSFM Live UI/UX Visual Audit</title>
<style>
body{font-family:Arial,sans-serif;margin:24px;background:#f6f8fb;color:#102033}
h1{margin:0 0 8px}.meta{color:#52657a;margin-bottom:20px}
.grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(280px,1fr));gap:18px}
article{background:#fff;border:1px solid #dce4ef;border-radius:8px;padding:12px}
h3{margin:0 0 6px;font-size:16px}p{font-size:13px;color:#5d6f83}
img{width:100%;height:360px;object-fit:cover;object-position:top;border:1px solid #d9e1eb;border-radius:4px;background:#fff}
</style>
</head>
<body>
<h1>PSFM Live UI/UX Visual Audit</h1>
<div class="meta">$StartedAt | $($Records.Count) screenshots | $($Issues.Count) issue signals</div>
<div class="grid">
$($cards -join "`n")
</div>
</body>
</html>
"@
$html | Set-Content -Path (Join-Path $OutDir "preview-gallery.html") -Encoding UTF8

$md = @(
    "# PSFM Live UI/UX Visual Audit",
    "",
    "- Audited at: $StartedAt",
    "- Base: $Base",
    "- Screenshots: $($Records.Count)",
    "- Issue signals: $($Issues.Count)",
    "",
    "## Issue Signals",
    ""
)
$i = 1
foreach ($issue in $Issues) {
    $md += "$i. **$($issue.severity)** $($issue.context): $($issue.issue) ($($issue.screenshot))"
    $i++
}
$md += ""
$md += "## Screenshots"
foreach ($record in $Records) {
    $md += "- $($record.device) $($record.page): $($record.screenshot)"
}
$md | Set-Content -Path (Join-Path $OutDir "audit-report.md") -Encoding UTF8

[pscustomobject]@{
    outDir = $OutDir
    screenshots = $Records.Count
    issues = $Issues.Count
} | ConvertTo-Json
