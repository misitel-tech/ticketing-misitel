# PowerShell Script to Optimize PHP.ini for Laravel Herd
# Run this script as Administrator

$phpIniPath = "C:\Users\gener\.config\herd\bin\php84\php.ini"
$opcachePath = "C:\Users\gener\.config\herd\opcache"

Write-Host "=====================================" -ForegroundColor Cyan
Write-Host "PHP.ini Optimization Script" -ForegroundColor Cyan
Write-Host "=====================================" -ForegroundColor Cyan
Write-Host ""

# Check if php.ini exists
if (-Not (Test-Path $phpIniPath)) {
    Write-Host "❌ ERROR: php.ini not found at $phpIniPath" -ForegroundColor Red
    exit 1
}

Write-Host "✅ Found php.ini at: $phpIniPath" -ForegroundColor Green

# Backup original php.ini
$backupPath = "$phpIniPath.backup." + (Get-Date -Format "yyyyMMdd-HHmmss")
Write-Host "📁 Creating backup: $backupPath" -ForegroundColor Yellow
Copy-Item $phpIniPath $backupPath
Write-Host "✅ Backup created!" -ForegroundColor Green
Write-Host ""

# Create opcache directory
Write-Host "📁 Creating OPcache directory..." -ForegroundColor Yellow
if (-Not (Test-Path $opcachePath)) {
    New-Item -ItemType Directory -Path $opcachePath -Force | Out-Null
    Write-Host "✅ Created: $opcachePath" -ForegroundColor Green
} else {
    Write-Host "✅ Directory already exists: $opcachePath" -ForegroundColor Green
}
Write-Host ""

# Read current php.ini
$content = Get-Content $phpIniPath -Raw

# Optimization settings to add/update
$optimizations = @"

; ========================================
; PERFORMANCE OPTIMIZATIONS (Added by optimize script)
; ========================================

[opcache]
; Critical: Enable OPcache for CLI
opcache.enable=1
opcache.enable_cli=1

; Memory settings
opcache.memory_consumption=256
opcache.interned_strings_buffer=16
opcache.max_accelerated_files=20000

; Validation
opcache.revalidate_freq=0
opcache.validate_timestamps=1
opcache.fast_shutdown=1

; File cache
opcache.file_cache=$opcachePath
opcache.file_cache_consistency_checks=1

; JIT Compilation (PHP 8.4)
opcache.jit_buffer_size=128M
opcache.jit=tracing

; Realpath cache (important for Windows)
realpath_cache_size=4096K
realpath_cache_ttl=600

; ========================================
"@

# Check if already optimized
if ($content -match "Added by optimize script") {
    Write-Host "⚠️  php.ini already contains optimization settings" -ForegroundColor Yellow
    Write-Host "   The existing settings will be replaced." -ForegroundColor Yellow
    Write-Host ""
    
    # Remove old optimization section
    $content = $content -replace "(?s); ========================================\s+; PERFORMANCE OPTIMIZATIONS.*?; ========================================", ""
}

# Append new optimizations
$newContent = $content + $optimizations

# Write back to php.ini
Set-Content -Path $phpIniPath -Value $newContent -NoNewline

Write-Host "✅ php.ini updated successfully!" -ForegroundColor Green
Write-Host ""

Write-Host "=====================================" -ForegroundColor Cyan
Write-Host "NEXT STEPS:" -ForegroundColor Cyan
Write-Host "=====================================" -ForegroundColor Cyan
Write-Host ""
Write-Host "1. Restart Laravel Herd:" -ForegroundColor Yellow
Write-Host "   - Click Herd icon in system tray" -ForegroundColor White
Write-Host "   - Stop all services" -ForegroundColor White
Write-Host "   - Start all services" -ForegroundColor White
Write-Host ""
Write-Host "   OR run: herd restart" -ForegroundColor White
Write-Host ""
Write-Host "2. Verify changes:" -ForegroundColor Yellow
Write-Host "   php -r `"echo opcache_get_status()['opcache_enabled'] ? 'ENABLED' : 'DISABLED';`"" -ForegroundColor White
Write-Host ""
Write-Host "3. Test performance:" -ForegroundColor Yellow
Write-Host "   php tests/test-request-profiling.php" -ForegroundColor White
Write-Host ""
Write-Host "✅ Optimization script completed!" -ForegroundColor Green
Write-Host ""
Write-Host "📄 Backup saved to: $backupPath" -ForegroundColor Gray
