# Queue Worker Setup untuk IT Ticketing System

## 🚀 Performance Improvement

Sebelumnya: **Ticket creation 8 detik** (email dikirim synchronous via SMTP)  
Sekarang: **Ticket creation <1 detik** (email masuk queue, diproses background)

---

## ⚙️ Cara Menjalankan Queue Worker

### Development / Local

Buka terminal baru dan jalankan:

```bash
php artisan queue:work --queue=emails,default --tries=3
```

**PENTING:** Biarkan terminal ini tetap berjalan selama aplikasi digunakan!

### Production

Gunakan **Supervisor** atau **systemd** untuk menjaga queue worker tetap berjalan.

#### Contoh Supervisor Config (`/etc/supervisor/conf.d/ticketing-queue.conf`):

```ini
[program:ticketing-queue-worker]
process_name=%(program_name)s_%(process_num)02d
command=php /path/to/ticketing-system/artisan queue:work --queue=emails,default --tries=3 --timeout=300
autostart=true
autorestart=true
stopasgroup=true
killasgroup=true
user=www-data
numprocs=2
redirect_stderr=true
stdout_logfile=/path/to/ticketing-system/storage/logs/queue-worker.log
stopwaitsecs=3600
```

Reload supervisor:
```bash
sudo supervisorctl reread
sudo supervisorctl update
sudo supervisorctl start ticketing-queue-worker:*
```

---

## 📊 Monitoring Queue

### Cek jumlah jobs dalam antrian:
```bash
php artisan queue:monitor
```

### Cek failed jobs:
```bash
php artisan queue:failed
```

### Retry failed jobs:
```bash
php artisan queue:retry all
```

### Clear all failed jobs:
```bash
php artisan queue:flush
```

---

## 🔧 Konfigurasi

### Email Queue Settings

- **Queue**: `emails` (high priority untuk notifikasi)
- **Tries**: 3 kali retry otomatis
- **Backoff**: 60 detik antara retry
- **Timeout**: 300 detik per job

### Cache Settings

User list untuk IT/Procurement di-cache selama 5 menit untuk mengurangi query database.

Cache otomatis clear ketika:
- User baru dibuat
- User role berubah
- User status_active berubah
- User dihapus

---

## 🧪 Testing

### Test email queue tanpa mengirim email asli:

Ubah di `.env`:
```env
MAIL_MAILER=log
```

Email akan disimpan di `storage/logs/laravel.log` tanpa benar-benar dikirim.

### Test dengan real SMTP:

Pastikan konfigurasi SMTP sudah benar di `.env`:
```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=mail.misitel@gmail.com
MAIL_PASSWORD=tysexusijagbvtzt
MAIL_ENCRYPTION=tls
```

---

## ⚠️ Troubleshooting

### Queue worker tidak memproses jobs

1. Cek apakah worker berjalan:
   ```bash
   ps aux | grep "queue:work"
   ```

2. Restart queue worker:
   ```bash
   php artisan queue:restart
   ```

3. Cek table `jobs` untuk melihat pending jobs:
   ```sql
   SELECT * FROM jobs ORDER BY created_at DESC LIMIT 10;
   ```

### Email tidak terkirim

1. Cek failed jobs:
   ```bash
   php artisan queue:failed
   ```

2. Cek log error:
   ```bash
   tail -f storage/logs/laravel.log
   ```

3. Test koneksi SMTP manual:
   ```bash
   php artisan tinker
   >>> Mail::raw('Test', function($msg) { $msg->to('test@example.com')->subject('Test'); });
   ```

---

## 📈 Performance Metrics

| Metric | Before | After | Improvement |
|--------|--------|-------|-------------|
| Ticket Creation | 8s | <1s | **8x faster** |
| Email Sending | Blocking | Non-blocking | ✅ |
| User Experience | Waiting | Instant | ✅ |
| Database Queries | N+1 | Cached | ✅ |

---

## 🔄 Auto-restart Queue Worker on Code Changes

Tambahkan hook di `.kiro/hooks/restart-queue.json`:

```json
{
  "version": "v1",
  "hooks": [{
    "name": "Restart Queue on Code Change",
    "trigger": "PostFileSave",
    "matcher": "app/(Services|Mail|Jobs)/.*\\.php$",
    "action": { 
      "type": "command", 
      "command": "php artisan queue:restart" 
    }
  }]
}
```

Atau manual:
```bash
php artisan queue:restart
```

---

## ✅ Checklist Deployment

- [ ] Table `jobs` sudah di-migrate
- [ ] Supervisor/systemd configured untuk production
- [ ] Queue worker berjalan (`ps aux | grep queue`)
- [ ] Email SMTP credentials valid
- [ ] Test create ticket → cek `jobs` table → konfirmasi email terkirim
- [ ] Monitor failed jobs secara berkala
- [ ] Setup cron untuk `php artisan queue:prune-failed --hours=48`

---

Dibuat: $(date)
Author: IT Ticketing System Optimization
