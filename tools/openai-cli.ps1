$ErrorActionPreference = 'Stop'

$WorkspaceRoot = Split-Path -Parent (Split-Path -Parent $MyInvocation.MyCommand.Path)
$BundledPython = 'C:\Users\alaud\.cache\codex-runtimes\codex-primary-runtime\dependencies\python\python.exe'
$ScriptPath = Join-Path $WorkspaceRoot 'tools\openai_cli.py'

if (Test-Path -LiteralPath $BundledPython) {
    $Python = $BundledPython
} else {
    $PythonCommand = Get-Command python -ErrorAction SilentlyContinue
    if (-not $PythonCommand) {
        throw 'Python is not available. Install Python or run inside Codex with the bundled runtime.'
    }
    $Python = $PythonCommand.Source
}

& $Python $ScriptPath @args
exit $LASTEXITCODE
