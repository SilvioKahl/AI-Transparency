# Build moodle.org-ready ZIP for local_zsk_ai_generated (single plugin package).
# Output: dist/local_zsk_ai_generated.zip (contains folder zsk_ai_generated/)
# Also syncs mod/assign/submission/zskassign -> bridge/zskassign for bundling.

$ErrorActionPreference = 'Stop'

$pluginRoot = Split-Path -Parent $PSScriptRoot
$repoRoot = Split-Path -Parent (Split-Path -Parent $pluginRoot)
$pluginName = Split-Path -Leaf $pluginRoot
$distDir = Join-Path $pluginRoot 'dist'
$zipPath = Join-Path $distDir 'local_zsk_ai_generated.zip'
$stagingDir = Join-Path $distDir 'staging'
$stagingPlugin = Join-Path $stagingDir $pluginName
$bridgeSrc = Join-Path $repoRoot 'mod\assign\submission\zskassign'
$bridgeDest = Join-Path $pluginRoot 'bridge\zskassign'

if ($pluginName -ne 'zsk_ai_generated') {
    Write-Error "Expected plugin folder name 'zsk_ai_generated', got '$pluginName'."
}

if (-not (Test-Path (Join-Path $bridgeSrc 'version.php'))) {
    Write-Error "Missing assign bridge at mod/assign/submission/zskassign/"
}

if (Test-Path $bridgeDest) {
    Remove-Item -Recurse -Force $bridgeDest
}
New-Item -ItemType Directory -Path (Split-Path $bridgeDest) -Force | Out-Null
Copy-Item -Path $bridgeSrc -Destination $bridgeDest -Recurse -Force

if (Test-Path $stagingDir) {
    Remove-Item -Recurse -Force $stagingDir
}
New-Item -ItemType Directory -Path $stagingPlugin -Force | Out-Null

Get-ChildItem -Path $pluginRoot -Force | Where-Object {
    $_.Name -notin @('dist', 'tools', '.git')
} | ForEach-Object {
    Copy-Item -Path $_.FullName -Destination $stagingPlugin -Recurse -Force
}

if (Test-Path $zipPath) {
    Remove-Item -Force $zipPath
}
New-Item -ItemType Directory -Path $distDir -Force | Out-Null

Compress-Archive -Path $stagingPlugin -DestinationPath $zipPath -Force
Remove-Item -Recurse -Force $stagingDir

Write-Host "Created: $zipPath"
Write-Host "Deploy to server:"
Write-Host "  1) local/zsk_ai_generated -> moodle/local/zsk_ai_generated"
Write-Host "  2) mod/assign/submission/zskassign -> moodle/mod/assign/submission/zskassign"
