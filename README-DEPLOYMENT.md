# 🚀 IT Ticketing System - Deployment Guide

## 📋 Prerequisites

- PHP 8.3+
- Composer 2.0+
- Node.js 18+ & NPM
- MySQL 8.0+
- Git

## 🛠 Installation Steps

### 1. Clone Repository
```bash
git clone <repository-url>
cd IT-Ticketing
```

### 2. Install Dependencies
```bash
# Install PHP dependencies
composer install --optimize-autoloader --no-dev

# Install Node.js dependencies & build assets
npm install
npm run build
```

### 3. Environment Configuration
```bash
# Copy environment file
cp .env.example .env

# Generate application key
php artisan key:generate
```

### 4. Configure Environment Variables
Edit `.env` file:
```env
APP_NAME="IT Ticketing System"
APP_ENV=production
APP_DEBUG=false
APP_URL=http://your-domain.com

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=it_ticketing
DB_USERNAME=your_db_user
DB_PASSWORD=your_db_password

# Mail Configuration (required for notifications)
MAIL_MAILER=smtp
MAIL_HOST=your-smtp-host
MAIL_PORT=587
MAIL_USERNAME=your-email
MAIL_PASSWORD=your-password
```

### 5. Database Setup
```bash
# Run migrations
php artisan migrate

# Note: Latest migration removes expected_return_date column from vendor_processes 
# as it's now computed automatically from sent_date + estimated_days

# Seed demo data (optional)
php artisan db:seed --class=DemoVendorSeeder
```

### 6. Storage & Cache Setup
```bash
# Create storage link
php artisan storage:link

# Optimize for production
php artisan optimize
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

### 7. File Permissions (Linux/macOS)
```bash
chmod -R 755 storage bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache
```

## 🔐 Default Users

Create admin user:
```bash
php artisan tinker
```
```php
use App\Models\User;
User::create([
    'nik' => 'admin',
    'name' => 'Administrator',
    'email' => 'admin@company.com',
    'role' => 'it',
    'password' => bcrypt('password'),
    'status_active' => true,
]);
```

## 🎯 Features Included

### ✅ Core Features
- **Ticket Management** - Full CRUD untuk IT help desk
- **Asset Management** - Track company assets
- **User Management** - Role-based access (user, it, procurement)
- **Vendor Management** - Cascading location-based vendor selection
- **Replacement Requests** - Asset replacement workflow dengan PDF
- **Dashboard** - Role-specific dashboards dengan statistics

### ✅ Advanced Features
- **Cascading Vendor Selector** - Filter vendor berdasarkan provinsi/kota
- **Auto-populate Forms** - Vendor data otomatis terisi
- **Caching System** - Optimized untuk performance
- **Email Notifications** - Status updates dan alerts
- **PDF Generation** - Replacement request forms
- **Excel Import/Export** - Bulk data operations

## 🏗 Architecture

### Backend
- **Laravel 11** - Modern PHP framework
- **MySQL** - Reliable database dengan proper indexing
- **Queue System** - Background job processing
- **Cache** - Redis/File cache untuk performance

### Frontend
- **Blade Templates** - Server-side rendering
- **Alpine.js** - Lightweight reactive components
- **TailwindCSS** - Modern utility-first styling
- **Axios** - HTTP client untuk API calls

### File Structure
```
app/
├── Http/Controllers/Api/     # API endpoints
├── Http/Requests/           # Form validation
├── Models/                  # Eloquent models
├── Services/                # Business logic
database/
├── migrations/              # Database schema
├── seeders/                # Sample data
resources/
├── js/                     # JavaScript components
├── views/components/       # Reusable Blade components
```

## 🚀 Production Deployment

### Web Server Configuration (Nginx)
```nginx
server {
    listen 80;
    server_name your-domain.com;
    root /var/www/html/IT-Ticketing/public;

    add_header X-Frame-Options "SAMEORIGIN";
    add_header X-XSS-Protection "1; mode=block";
    add_header X-Content-Type-Options "nosniff";

    index index.php;

    charset utf-8;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location = /favicon.ico { access_log off; log_not_found off; }
    location = /robots.txt  { access_log off; log_not_found off; }

    error_page 404 /index.php;

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.3-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
    }

    location ~ /\.(?!well-known).* {
        deny all;
    }
}
```

### Supervisor Configuration (Queue Worker)
```ini
[program:laravel-worker]
process_name=%(program_name)s_%(process_num)02d
command=php /var/www/html/IT-Ticketing/artisan queue:work --sleep=3 --tries=3
autostart=true
autorestart=true
user=www-data
numprocs=8
redirect_stderr=true
stdout_logfile=/var/log/laravel-worker.log
```

## 📊 Performance Optimizations

### Database
- ✅ Proper indexing untuk queries
- ✅ Connection pooling
- ✅ Query optimization

### Caching
- ✅ Location data cached (1 hour)
- ✅ Route caching
- ✅ Config caching
- ✅ View caching

### Assets
- ✅ CSS/JS minification
- ✅ Asset versioning
- ✅ Gzip compression

## 🛡 Security Features

- ✅ **Role-based Access Control** - Proper user permissions
- ✅ **CSRF Protection** - Form security
- ✅ **XSS Prevention** - Output sanitization  
- ✅ **SQL Injection Prevention** - Eloquent ORM
- ✅ **Password Hashing** - BCrypt encryption
- ✅ **Secure Headers** - XSS, CSRF, Content-Type protection

## 📞 Support

For technical support or questions:
- Check application logs: `storage/logs/laravel.log`
- Run diagnostics: `php artisan config:check`
- Clear cache: `php artisan optimize:clear`

---

**🎉 Ready for Production!**
System ini sudah production-ready dengan clean code, proper validation, caching, dan security measures.