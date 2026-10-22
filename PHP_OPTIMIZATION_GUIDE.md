# 🚀 PHP Configuration Optimization for Laravel Herd

## 🔴 MASALAH CRITICAL YANG DITEMUKAN

Dari profiling, ditemukan masalah performance UTAMA:

1. **OPcache disabled untuk CLI** ← Kenapa command `php` lambat
2. **JIT disabled** ← PHP 8.4 JIT tidak aktif
3. **Bootstrap time: 472ms** ← Terlalu lambat!

---

## ⚙️ SOLUSI: Optimize PHP.ini

### **Lokasi File:**
```
C:\Users\gener\.config\herd\bin\php84\php.ini
```

### **Edit File php.ini:**

Buka file tersebut dengan text editor (VS Code, Notepad++, dll), kemudian tambahkan/ubah konfigurasi berikut:

```ini
; ========================================
; OPCACHE OPTIMIZATION (CRITICAL!)
; ========================================
[opcache]
; Enable OPcache
opcache.enable=1
opcache.enable_cli=1  ; ← PENTING! Enable untuk CLI juga

; Memory settings
opcache.memory_consumption=256
opcache.interned_strings_buffer=16
opcache.max_accelerated_files=20000

; Validation settings
opcache.revalidate_freq=0
opcache.validate_timestamps=1  ; Set 0 di production
opcache.fast_shutdown=1

; File cache (persistent across restarts)
opcache.file_cache=C:\Users\gener\.config\herd\opcache
opcache.file_cache_consistency_checks=1

; ========================================
; JIT COMPILATION (PHP 8.4)
; ========================================
; Enable JIT with tracing mode (best for Laravel)
opcache.jit_buffer_size=128M
opcache.jit=tracing  ; atau gunakan 1255

; ========================================
; REALPATH CACHE (Important for Windows)
; ========================================
realpath_cache_size=4096K
realpath_cache_ttl=600

; ========================================
; GENERAL PERFORMANCE
; ========================================
max_execution_time=60
memory_limit=512M
post_max_size=100M
upload_max_filesize=100M

; Disable unused extensions for faster startup
; (uncomment yang tidak dipakai)
; extension=bz2
; extension=calendar
; extension=ftp
```

---

## 📁 Buat Folder OPcache File Cache

```powershell
# Buat folder untuk file cache
New-Item -ItemType Directory -Path "C:\Users\gener\.config\herd\opcache" -Force
```

---

## 🔄 Restart Herd Service

Setelah edit php.ini, **WAJIB restart Herd**:

1. **Via Herd GUI:**
   - Klik icon Herd di system tray
   - Stop all services
   - Start all services

2. **Via Command:**
   ```powershell
   # Stop Herd
   herd stop
   
   # Start Herd
   herd start
   ```

---

## ✅ VERIFIKASI PERUBAHAN

### **1. Cek OPcache Status:**

```powershell
php -r "echo opcache_get_status()['opcache_enabled'] ? 'ENABLED' : 'DISABLED';"
```

Expected: **ENABLED**

### **2. Cek JIT Status:**

```powershell
php -r "echo ini_get('opcache.jit');"
```

Expected: **tracing** atau **1255**

### **3. Test Performance:**

```powershell
php tests/test-request-profiling.php
```

Expected results setelah optimization:
- Bootstrap: < 100ms (dari 472ms)
- OPcache: ENABLED
- JIT: ENABLED
- Total execution: < 500ms (dari 8 seconds!)

---

## 🎯 EXPECTED IMPROVEMENT

| Metric | Before | After | Improvement |
|--------|--------|-------|-------------|
| Bootstrap time | 472ms | <100ms | **5x faster** |
| CLI command | Slow | Fast | **3-5x faster** |
| Page load | 1-2s | <500ms | **2-4x faster** |
| Ticket creation | 2s | <500ms | **4x faster** |

---

## 🔧 ALTERNATIVE: Quick Test Without Restart

Jika tidak bisa restart Herd sekarang, test dengan override:

```powershell
# Test dengan JIT enabled
php -d opcache.enable_cli=1 -d opcache.jit=tracing -d opcache.jit_buffer_size=128M tests/test-request-profiling.php
```

---

## 📊 ADDITIONAL OPTIMIZATIONS

### **1. Clear Laravel Caches (Again after PHP changes):**

```bash
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear
```

### **2. Rebuild Optimized Caches:**

```bash
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

### **3. Optimize Composer Autoloader:**

```bash
composer install --optimize-autoloader --classmap-authoritative --no-dev
```

Flag `--classmap-authoritative` sangat penting! Ini membuat autoloader tidak scan filesystem lagi.

---

## ⚠️ TROUBLESHOOTING

### **Problem: "Failed to write file"**

Jika ada error permission saat buat opcache folder:

```powershell
# Run as Administrator
New-Item -ItemType Directory -Path "C:\Users\gener\.config\herd\opcache" -Force
icacls "C:\Users\gener\.config\herd\opcache" /grant Everyone:(OI)(CI)F /T
```

### **Problem: "OPcache still disabled"**

1. Pastikan edit php.ini yang BENAR (check dengan `php --ini`)
2. Restart Herd sepenuhnya
3. Reboot computer jika masih tidak work

### **Problem: "JIT not working"**

JIT membutuhkan OPcache enabled dulu. Pastikan:
```ini
opcache.enable=1
opcache.enable_cli=1
opcache.jit_buffer_size=128M  ; WAJIB set buffer size
opcache.jit=tracing
```

---

## 🎯 PRODUCTION SETTINGS (Bonus)

Untuk production server, gunakan settings lebih agresif:

```ini
[opcache]
opcache.enable=1
opcache.enable_cli=1
opcache.memory_consumption=512
opcache.interned_strings_buffer=32
opcache.max_accelerated_files=30000
opcache.validate_timestamps=0  ; ← Never revalidate (fastest!)
opcache.revalidate_freq=0
opcache.fast_shutdown=1
opcache.jit_buffer_size=256M
opcache.jit=tracing

realpath_cache_size=8192K
realpath_cache_ttl=3600
```

**PENTING:** Dengan `validate_timestamps=0`, OPcache tidak akan auto-reload file changes. Harus manual clear setiap deploy:

```bash
# After deployment
php artisan opcache:clear  # or
service php-fpm reload
```

---

## 📈 MONITORING

### **Check OPcache Stats:**

```php
<?php
// Create file: public/opcache-stats.php
if (function_exists('opcache_get_status')) {
    $status = opcache_get_status(true);
    header('Content-Type: application/json');
    echo json_encode($status, JSON_PRETTY_PRINT);
} else {
    echo 'OPcache not available';
}
```

Access: http://localhost/opcache-stats.php

### **Monitor Hit Rate:**

Good hit rate: > 95%
- Hit rate rendah = memory too small atau validate_timestamps=1

---

## ✅ CHECKLIST

Sebelum melanjutkan, pastikan:

- [ ] Edit php.ini di lokasi yang benar
- [ ] Set `opcache.enable_cli=1`
- [ ] Set `opcache.jit=tracing`
- [ ] Set `opcache.jit_buffer_size=128M`
- [ ] Buat folder `C:\Users\gener\.config\herd\opcache`
- [ ] Restart Herd completely
- [ ] Run `php tests/test-request-profiling.php`
- [ ] Verify OPcache & JIT = ENABLED

---

Created: 2026-01-XX
Author: IT Ticketing Performance Optimization Team
