# 🔐 GA User Login Information

## Test User GA

```
📧 Email    : ga@example.com
🔑 Password : password
👤 NIK      : GA001
📛 Nama     : General Affair Staff
🎭 Role     : ga
✅ Status   : Active
```

## Test User HR (Bonus)

```
📧 Email    : hr@example.com
🔑 Password : password
👤 NIK      : HR001
📛 Nama     : Human Resource Staff
🎭 Role     : hr
✅ Status   : Active
```

## Cara Login

1. Buka browser → `http://localhost/login`
2. Masukkan:
   - **Email**: `ga@example.com`
   - **Password**: `password`
3. Klik **Login**
4. Otomatis redirect ke **GA Dashboard** (`/dashboard/ga`)

## GA Dashboard Features

Setelah login, Anda akan melihat:

### 📊 Statistics Cards
- Total Assets
- **Pending Disposal** (perlu approval)
- Active Assets
- Retired Assets

### ⚠️ Pending Disposal Approvals
List asset yang meminta disposal approval dari IT

### 📊 Recent Activities
Timeline aktivitas terbaru (assignment, disposal, dll)

### 📍 Assets by Location
Breakdown asset per lokasi

### ⚡ Quick Actions
- View All Assets
- Disposal Requests
- Retired Assets

## Menu Navigation untuk GA

Sidebar menu yang bisa diakses GA:
- 🏠 **Dashboard** - GA Dashboard
- 🎫 **Tickets** - View all tickets (read-only)
- 💼 **Assets** - View all assets (read-only)
- 🗑️ **Disposal Approvals** - Main feature GA (approve/reject)
- 👤 **Profile** - Edit profile & change password

## GA Permissions

GA dapat:
✅ View dashboard dengan statistics
✅ View semua assets (read-only)
✅ View semua tickets (read-only)
✅ **Review disposal requests**
✅ **Approve disposal** → asset jadi retired
✅ **Reject disposal** dengan alasan
✅ Download supporting documents (BA Barang Rusak)

GA **TIDAK** dapat:
❌ Create/edit/delete assets
❌ Create/edit tickets
❌ Manage users
❌ Manage vendors
❌ Assign/return assets

## Testing Disposal Workflow

### Step 1: Login sebagai IT (untuk request disposal)
```
Email: it@example.com (atau user IT Anda)
Password: (password IT Anda)
```
1. Buka Assets → pilih asset
2. Scroll ke bawah bagian "Disposal"
3. Klik **"Request Disposal Approval"**
4. Isi form disposal request
5. Upload BA Barang Rusak (optional)
6. Submit

### Step 2: Login sebagai GA (untuk approve)
```
Email: ga@example.com
Password: password
```
1. Login → otomatis ke GA Dashboard
2. Lihat **Pending Disposal Approvals** section
3. Klik **"Review"** pada disposal request
4. Review detail lengkap
5. Klik **"✓ Approve Disposal"** atau **"✗ Reject Request"**
6. Jika reject, isi alasan penolakan
7. Done! Asset status berubah sesuai keputusan

## Forgot Password / Reset Password

Jika lupa password, bisa reset melalui IT staff:

```bash
php artisan tinker --execute="
\$user = App\Models\User::where('email', 'ga@example.com')->first();
\$user->password = bcrypt('passwordbaru');
\$user->save();
echo 'Password updated successfully!';
"
```

Atau melalui database langsung:
```sql
UPDATE users 
SET password = '$2y$12$...' -- bcrypt hash
WHERE email = 'ga@example.com';
```

## Change Password Setelah Login

1. Login sebagai GA
2. Klik profile icon (kanan atas)
3. Pilih **Profile**
4. Tab **Change Password**
5. Isi:
   - Current Password: `password`
   - New Password: (password baru Anda)
   - Confirm Password: (ulangi password baru)
6. Save

## Troubleshooting

### ❌ Login gagal "Invalid credentials"
**Solusi**: 
- Pastikan email: `ga@example.com` (huruf kecil semua)
- Pastikan password: `password` (huruf kecil semua, no typo)
- Clear browser cache/cookies

### ❌ Redirect ke 403 Forbidden
**Solusi**:
- Role sudah benar GA? Check di database
- Middleware route sudah support GA? (sudah ✅)
- Clear cache: `php artisan cache:clear`

### ❌ Menu GA tidak muncul di sidebar
**Solusi**:
```bash
php artisan view:clear
php artisan config:clear
```
Refresh browser (Ctrl+Shift+R)

### ❌ User GA tidak ada di database
**Buat ulang**:
```bash
php artisan tinker --execute="
App\Models\User::create([
    'nik' => 'GA001',
    'name' => 'General Affair Staff',
    'email' => 'ga@example.com',
    'password' => bcrypt('password'),
    'role' => 'ga',
    'status_active' => true,
    'must_change_password' => false
]);
"
```

## Production Deployment

Untuk production, **JANGAN gunakan password 'password'**!

Buat user GA dengan password aman:
```bash
php artisan tinker --execute="
App\Models\User::create([
    'nik' => 'GA001',
    'name' => 'Nama Staff GA',
    'email' => 'ga@company.com',
    'password' => bcrypt('PasswordYangKuatDanAman123!'),
    'department' => 'General Affair',
    'role' => 'ga',
    'status_active' => true,
    'must_change_password' => true  // Force change password on first login
]);
"
```

---

**Created**: 23 October 2026  
**Last Updated**: 23 October 2026  
**Status**: ✅ Active
