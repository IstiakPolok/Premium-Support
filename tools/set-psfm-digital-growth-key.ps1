param(
    [string]$HostAlias = "psfm-premium-domain",
    [string]$RemoteRoot = "/home/dh_8hnbj2/premium-sa.com",
    [string]$SshConfig = "$HOME\.ssh\config"
)

$ErrorActionPreference = "Stop"

Write-Host "PSFM Digital Growth Agent access token setup" -ForegroundColor Cyan
Write-Host "Paste the new ChatGPT Workspace Agent access token below. It will not be printed in this window."
Write-Host "Target: $RemoteRoot/.env"
Write-Host ""

$secure = Read-Host "Paste PSFM_DIGITAL_GROWTH_AGENT_ACCESS_TOKEN" -AsSecureString
$bstr = [Runtime.InteropServices.Marshal]::SecureStringToBSTR($secure)

try {
    $key = [Runtime.InteropServices.Marshal]::PtrToStringBSTR($bstr)

    if ([string]::IsNullOrWhiteSpace($key)) {
        throw "No key was entered."
    }

    if ($key -match '^sk-') {
        throw "This looks like an OpenAI Platform API key. Create a ChatGPT Workspace Agent access token instead."
    }

    $stamp = Get-Date -Format "yyyyMMdd-HHmmss"
    $remoteBackupDir = "/home/dh_8hnbj2/psfm-deploy-backups/digital-growth-env-access-token-$stamp"
    $tokenB64 = [Convert]::ToBase64String([Text.Encoding]::UTF8.GetBytes($key))

    $remotePhpTemplate = @'
<?php
$token = base64_decode('__TOKEN_B64__', true);
if (!is_string($token) || trim($token) === '') {
    fwrite(STDERR, "No token received.\n");
    exit(2);
}
if (str_starts_with(trim($token), 'sk-')) {
    fwrite(STDERR, "This is an OpenAI Platform API key, not a Workspace Agent access token.\n");
    exit(3);
}

$envPath = '.env';
$text = file_get_contents($envPath);
if ($text === false) {
    fwrite(STDERR, "Cannot read .env.\n");
    exit(4);
}

$line = 'PSFM_DIGITAL_GROWTH_AGENT_ACCESS_TOKEN=' . trim($token);
if (preg_match('/^PSFM_DIGITAL_GROWTH_AGENT_ACCESS_TOKEN=.*$/m', $text)) {
    $text = preg_replace('/^PSFM_DIGITAL_GROWTH_AGENT_ACCESS_TOKEN=.*$/m', $line, $text);
} else {
    $text = rtrim($text) . "\n" . $line . "\n";
}

file_put_contents($envPath, $text);
echo "updated_env=PSFM_DIGITAL_GROWTH_AGENT_ACCESS_TOKEN\n";
'@
    $remotePhp = $remotePhpTemplate.Replace('__TOKEN_B64__', $tokenB64)

    Write-Host "Creating DreamHost .env backup..." -ForegroundColor Yellow
    & ssh -F $SshConfig -o BatchMode=yes $HostAlias "mkdir -p '$remoteBackupDir' && cp '$RemoteRoot/.env' '$remoteBackupDir/.env'"
    if ($LASTEXITCODE -ne 0) {
        throw "Failed to create DreamHost .env backup."
    }

    Write-Host "Updating DreamHost .env..." -ForegroundColor Yellow
    $remotePhp | & ssh -F $SshConfig -o BatchMode=yes $HostAlias "cd '$RemoteRoot' && php"
    if ($LASTEXITCODE -ne 0) {
        throw "Failed to update DreamHost .env."
    }

    Write-Host "Clearing Laravel config/cache..." -ForegroundColor Yellow
    & ssh -F $SshConfig -o BatchMode=yes $HostAlias "cd '$RemoteRoot' && php artisan config:clear && php artisan cache:clear"
    if ($LASTEXITCODE -ne 0) {
        throw "Failed to clear Laravel cache."
    }

    Write-Host ""
    Write-Host "Done. DreamHost .env updated." -ForegroundColor Green
    Write-Host "Backup: $remoteBackupDir/.env"
    Write-Host "Tell Codex: key pasted"
} finally {
    if ($bstr -ne [IntPtr]::Zero) {
        [Runtime.InteropServices.Marshal]::ZeroFreeBSTR($bstr)
    }
    $key = $null
}

Write-Host ""
Read-Host "Press Enter to close"
