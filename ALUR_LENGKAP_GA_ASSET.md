# 🎯 ALUR LENGKAP: GA Asset Code Request System

**Bahasa**: Indonesian  
**Status**: ✅ LIVE & TESTED  
**Tanggal**: October 26, 2026

---

## 📍 OVERVIEW SINGKAT

Sistem GA (General Affairs) telah diimplementasikan untuk otomatis membuat Asset record ketika BAST (Berita Acara Serah Terima) selesai ditandatangani.

```
SEBELUM:                          SESUDAH (SEKARANG):
Request → Code → BAST → Sign →    Request → Code → BAST → Sign → ✅ AUTO
Manual Entry Asset                  • Asset Created
Manual Entry Assignment             • Assignment Created
Manual Entry Forms                  • Email Sent
                                    • Logged
```

---

## 🔄 ALUR LENGKAP (STEP-BY-STEP)

### TAHAP 1️⃣: IT STAFF MEMBUAT PERMINTAAN CODE

**Siapa**: IT Support Staff  
**Kapan**: Ketika ada asset baru masuk ke perusahaan  
**Lokasi**: Halaman "Asset Code Request" → "Create New"

**Apa yang IT isi**:
```
┌─────────────────────────────────────────┐
│ FORM: Buat Permintaan Code Asset        │
├─────────────────────────────────────────┤
│ Nama Asset        : Laptop Dell XPS 13  │
│ Kategori          : Laptop              │
│ Serial Number     : DELL123456XYZ       │
│ Penerima          : John Doe (Karyawan) │
│ Catatan (Opsional): ─────────────────   │
└─────────────────────────────────────────┘
```

**Database**:
```sql
INSERT INTO asset_code_requests 
  (asset_name, category, serial_number, recipient_id, requested_by_id, status)
VALUES 
  ('Laptop Dell XPS 13', 'Laptop', 'DELL123456XYZ', 5, 1, 'pending');
```

**Status Permintaan**: 🟠 **PENDING** (Menunggu Code)

**Apa yang IT dapat lihat**:
- List semua permintaan yang pending
- Detail permintaan (asset, penerima)
- Status: "Menunggu Code"

---

### TAHAP 2️⃣: GA STAFF GENERATE CODE UNIK

**Siapa**: GA (General Affairs) Staff  
**Kapan**: Setelah IT membuat permintaan  
**Lokasi**: Halaman "Pending Code Requests" → "Approve & Generate"

**Apa yang GA lakukan**:

1. **Lihat list permintaan pending**
2. **Klik tombol "Generate Code"**
3. **Sistem otomatis generate code unik**:

```
CODE FORMAT: [PREFIX]-[TAHUN][BULAN][TIPE]-[NOMOR]
CONTOH     : LAP-202410-0001
            LAP = Laptop
            2024 = Tahun
            10 = Bulan (Oktober)
            0001 = Nomor urut
```

4. **Status berubah**: pending → generated

**Database**:
```sql
UPDATE asset_code_requests 
SET 
  code_ga = 'LAP-202410-0001',
  status = 'generated',
  approved_by_id = 2,
  approved_at = NOW()
WHERE id = 1;
```

**Status Permintaan**: 🟣 **GENERATED** (Code Sudah Dibuat)

**Apa yang GA dapat lihat**:
- Code yang sudah digenerate
- Timestamp generate
- Tombol untuk view/print

---

### TAHAP 3️⃣: IT STAFF BUAT DOKUMEN BAST

**Siapa**: IT Support Staff  
**Kapan**: Setelah GA generate code  
**Lokasi**: Halaman Code Request yang sudah generate → "Buat BAST"

**Apa yang IT isi** (Spesifikasi Asset):

```
┌──────────────────────────────────────────┐
│ FORM: Buat BAST (Berita Acara Serah      │
│       Terima)                            │
├──────────────────────────────────────────┤
│ Code GA           : LAP-202410-0001 (auto)
│ Penerima          : John Doe (auto)      │
│ ─────────────────────────────────────────│
│ SPESIFIKASI ASSET:                       │
│ Merk              : Dell                 │
│ Type              : Laptop               │
│ RAM               : 16GB DDR4             │
│ Storage           : 512GB SSD             │
│ Warna             : Space Gray           │
│ ─────────────────────────────────────────│
│ INFORMASI LAINNYA:                       │
│ Tujuan Asset      : Development Work    │
│ Kode Aset Internal : LAP-DEV-001        │
│ ─────────────────────────────────────────│
│ [SAVE] [PREVIEW] [DOWNLOAD]              │
└──────────────────────────────────────────┘
```

**Catatan**: 
- ✅ Harga: Tidak perlu diisi sekarang (bisa belakangan)
- ✅ Warranty: Opsional
- ✅ Tanggal Beli: Opsional
- ✅ Lokasi: Opsional

**Database**:
```sql
INSERT INTO asset_basts 
  (asset_code_request_id, code_ga, asset_merk, asset_type, 
   asset_ram, asset_storage, asset_color, asset_purpose, asset_coding,
   document_number, recipient_id, issued_by_id, status)
VALUES 
  (1, 'LAP-202410-0001', 'Dell', 'Laptop', '16GB DDR4', '512GB SSD',
   'Space Gray', 'Development', 'LAP-DEV-001', '01/BAST/IT/OCT/2026', 
   5, 1, 'draft');
```

**Status BAST**: 🟠 **DRAFT** (Dokumen Belum Ditanda Tangani)

**Apa yang IT dapat lihat**:
- Preview BAST
- Download PDF
- Edit (jika masih draft)
- Tombol "Mulai Penandatanganan"

---

### TAHAP 4️⃣: IT STAFF TANDA TANGANI BAST

**Siapa**: IT Support Staff  
**Kapan**: Setelah BAST dibuat  
**Lokasi**: Halaman Detail BAST → "Tanda Tangani (IT)"

**Apa yang IT lakukan**:

1. **Klik tombol "Tanda Tangani (IT Staff)"**
2. **Pilih method penandatanganan**:
   - ✍️ **Typed**: Ketik nama
   - 🖌️ **Canvas**: Paraf digital

3. **Tanda tangani BAST**
4. **Submit**

**Database**:
```sql
UPDATE asset_basts 
SET 
  signed_by_it_name = 'IT Staff Name',
  signed_by_it_signature = '[binary_signature_data]',
  signed_by_it_at = NOW(),
  status = 'pending_recipient_sign'
WHERE id = 1;
```

**Status BAST**: 🔵 **PENDING_RECIPIENT_SIGN** (Menunggu Tanda Tangan Penerima)

**Apa yang IT dapat lihat**:
- Konfirmasi tanda tangani IT berhasil
- Link untuk recipient sign (bisa dikirim via email/WA)

---

### TAHAP 5️⃣: PENERIMA TANDA TANGANI BAST

**Siapa**: Penerima Asset (John Doe - Karyawan)  
**Kapan**: Setelah IT tanda tangani  
**Lokasi**: Link yang dikirim IT → Halaman BAST

**Apa yang Penerima lakukan**:

1. **Klik link dari IT** (contoh: `/bast/1/sign-recipient`)
2. **Review BAST**:
   ```
   - Nama Asset ✓
   - Spesifikasi ✓
   - Serial Number ✓
   ```
3. **Pilih method penandatanganan**
4. **Tanda tangani** (nama atau paraf digital)
5. **Submit**

**Database**:
```sql
UPDATE asset_basts 
SET 
  signed_by_recipient_name = 'John Doe',
  signed_by_recipient_signature = '[binary_signature_data]',
  signed_by_recipient_at = NOW(),
  status = 'completed'
WHERE id = 1;
```

**🚨 PENTING**: Saat ini, sistem **OTOMATIS**:
1. ✅ Buat Asset record
2. ✅ Buat AssetAssignment (link asset ke penerima)
3. ✅ Kirim email ke penerima
4. ✅ Log semuanya

---

## 🎯 TAHAP 5 LANJUTAN: AUTO-CREATION (SISTEM)

**Siapa**: Sistem (otomatis)  
**Kapan**: Setelah penerima tanda tangani BAST  
**Lokasi**: Backend (database, queue, logs)

### ✅ STEP A: CREATE ASSET RECORD

**Apa yang sistem buat** (dari data BAST + Request):

```sql
INSERT INTO assets 
  (code_ga, asset_code, asset_name, category, serial_number, 
   asset_merk, asset_type, ram, storage, asset_color, 
   pic_name, status)
VALUES 
  ('LAP-202410-0001', 'LAP-202410-0001', 'Laptop Dell XPS 13', 
   'Laptop', 'DELL123456XYZ', 'Dell', 'Laptop', '16GB DDR4', 
   '512GB SSD', 'Space Gray', 'John Doe', 'active');
```

**Hasil**:
```
✅ Asset Table
├─ ID: 40
├─ code_ga: LAP-202410-0001 ✓
├─ asset_name: Laptop Dell XPS 13 ✓
├─ category: Laptop ✓
├─ serial_number: DELL123456XYZ ✓
├─ asset_merk: Dell ✓
├─ asset_type: Laptop ✓
├─ ram: 16GB DDR4 ✓
├─ storage: 512GB SSD ✓
├─ asset_color: Space Gray ✓
├─ pic_name: John Doe ✓
└─ status: active ✓
```

### ✅ STEP B: CREATE ASSET ASSIGNMENT

**Apa yang sistem buat** (link asset ke penerima):

```sql
INSERT INTO asset_assignments 
  (asset_id, user_id, assigned_by, assigned_at, returned_at)
VALUES 
  (40, 5, 1, NOW(), NULL);
```

**Hasil**:
```
✅ Asset Assignment Table
├─ ID: [auto]
├─ asset_id: 40 ✓ (link ke asset)
├─ user_id: 5 ✓ (John Doe)
├─ assigned_by: 1 ✓ (IT Staff)
├─ assigned_at: 2026-10-26 00:30:17 ✓
└─ returned_at: NULL ✓ (masih punya)
```

**Artinya**: John Doe sekarang "pemilik" asset dalam sistem

### ✅ STEP C: KIRIM EMAIL NOTIFIKASI

**Email dikirim ke**: john.doe@company.com  
**Subject**: ✓ Asset Berhasil Terdaftar: Laptop Dell XPS 13  
**Content**:
```
Halo John Doe,

Asset yang Anda terima telah berhasil terdaftar di sistem.

INFORMASI ASSET
Nama Asset      : Laptop Dell XPS 13
Code GA         : LAP-202410-0001
Kategori        : Laptop
Serial Number   : DELL123456XYZ
Spesifikasi     : RAM: 16GB DDR4, Storage: 512GB SSD
Merk            : Dell
Warna           : Space Gray
Status          : ACTIVE ✓

DOKUMEN BAST
BAST Number: 01/BAST/IT/OCT/2026
Status: Selesai

INFORMASI PENTING
- Code GA adalah identitas unik asset Anda
- Letakkan di tempat aman atau stiker di asset fisik
- Jika ada pertanyaan, hubungi IT Support
- Untuk laporan kerusakan/pengembalian, gunakan sistem helpdesk

[LIHAT DETAIL ASSET DI SISTEM]

---
Terima kasih,
IT Support Team
```

### ✅ STEP D: LOG EVENT (AUDIT TRAIL)

**Sistem log**:
```
INFO: Asset registered successfully
├─ asset_id: 40
├─ code_ga: LAP-202410-0001
├─ recipient_id: 5
├─ recipient_name: John Doe
└─ bast_id: 1

Location: storage/logs/laravel.log
Time: 2026-10-26 00:30:17
```

**Untuk audit**: Siapa yang membuat asset, kapan, siapa pemiliknya

### ✅ STEP E: UPDATE BAST & CODE REQUEST

**Update BAST**:
```sql
UPDATE asset_basts 
SET asset_id = 40
WHERE id = 1;
```

**Update Code Request**:
```sql
UPDATE asset_code_requests 
SET status = 'completed'
WHERE id = 1;
```

**Status**:
- BAST: 🟢 **COMPLETED** (Selesai)
- Code Request: 🟢 **COMPLETED** (Selesai)

---

## 📊 VISUALISASI LENGKAP

```
╔════════════════════════════════════════════════════════════════╗
║                  ALUR WORKFLOW ASSET GA                        ║
╚════════════════════════════════════════════════════════════════╝

┌──────────────────┐
│  MULAI           │
└────────┬─────────┘
         │
         ▼
┌──────────────────────────────────────────────────────────┐
│ TAHAP 1: IT BUAT PERMINTAAN CODE                         │
│ ─────────────────────────────────────────────────────────│
│ Isi: Nama Asset, Category, Serial, Recipient            │
│ Database: INSERT INTO asset_code_requests               │
│ Status: pending 🟠                                       │
└────────────────────┬─────────────────────────────────────┘
                     │
                     ▼
┌──────────────────────────────────────────────────────────┐
│ TAHAP 2: GA GENERATE CODE                               │
│ ─────────────────────────────────────────────────────────│
│ Action: Click "Generate Code"                           │
│ Result: code_ga = LAP-202410-0001                       │
│ Database: UPDATE asset_code_requests SET code_ga, ...   │
│ Status: generated 🟣                                    │
└────────────────────┬─────────────────────────────────────┘
                     │
                     ▼
┌──────────────────────────────────────────────────────────┐
│ TAHAP 3: IT BUAT BAST DOKUMEN                           │
│ ─────────────────────────────────────────────────────────│
│ Isi: Merk, Type, RAM, Storage, Color, dll              │
│ Database: INSERT INTO asset_basts                       │
│ Status: draft 🟠                                        │
└────────────────────┬─────────────────────────────────────┘
                     │
                     ▼
┌──────────────────────────────────────────────────────────┐
│ TAHAP 4: IT TANDA TANGANI BAST                          │
│ ─────────────────────────────────────────────────────────│
│ Action: Click "Tanda Tangani IT"                        │
│ Sign: Pilih Typed atau Canvas                          │
│ Database: UPDATE asset_basts SET signed_by_it_..        │
│ Status: pending_recipient_sign 🔵                       │
└────────────────────┬─────────────────────────────────────┘
                     │
                     ▼
┌──────────────────────────────────────────────────────────┐
│ TAHAP 5: PENERIMA TANDA TANGANI BAST                    │
│ ─────────────────────────────────────────────────────────│
│ Action: Click link dari IT                              │
│ Sign: Pilih Typed atau Canvas                          │
│ Database: UPDATE asset_basts SET signed_by_recipient_.. │
│ Status: completed 🟢                                    │
│                                                         │
│ 🚨 TRIGGER: AUTO-CREATION MULAI!                       │
└────────────────────┬─────────────────────────────────────┘
                     │
      ┌──────────────┴─────────────────┐
      │                                 │
      ▼                                 ▼
┌──────────────────────┐        ┌────────────────────────┐
│ BUAT ASSET           │        │ BUAT ASSIGNMENT        │
│ INSERT INTO assets   │        │ INSERT INTO            │
│                      │        │ asset_assignments      │
│ code_ga: auto ✓      │        │                        │
│ name: auto ✓         │        │ asset_id: auto ✓       │
│ specs: auto ✓        │        │ user_id: auto ✓        │
│ pic_name: auto ✓     │        │ assigned_at: auto ✓    │
│ status: active ✓     │        │                        │
│                      │        │ → John Doe punya asset!│
└──────────┬───────────┘        └────────────┬───────────┘
           │                                  │
           └──────────────┬───────────────────┘
                          │
                          ▼
                    ┌──────────────────┐
                    │ EMAIL SENT       │
                    │ to John Doe      │
                    │ Subject: ✓ Asset │
                    │ Terdaftar        │
                    └────────┬─────────┘
                             │
                             ▼
                    ┌──────────────────┐
                    │ LOG EVENT        │
                    │ storage/logs/    │
                    │ laravel.log      │
                    └────────┬─────────┘
                             │
                             ▼
                    ┌──────────────────┐
                    │ SELESAI          │
                    │ 🟢 COMPLETED     │
                    └──────────────────┘
```

---

## 💾 DATA YANG TERSIMPAN

### Di Database
```sql
-- asset_code_requests
ID: 1
asset_name: Laptop Dell XPS 13
category: Laptop
serial_number: DELL123456XYZ
recipient_id: 5 (John Doe)
requested_by_id: 1 (IT Staff)
code_ga: LAP-202410-0001
status: completed ✓

-- asset_basts
ID: 1
asset_code_request_id: 1
code_ga: LAP-202410-0001
asset_merk: Dell
asset_type: Laptop
asset_ram: 16GB DDR4
asset_storage: 512GB SSD
asset_color: Space Gray
signed_by_it_at: 2026-10-26 00:30:17
signed_by_recipient_at: 2026-10-26 00:30:20
status: completed
asset_id: 40 ✓

-- assets (BARU!)
ID: 40
code_ga: LAP-202410-0001 ✓
asset_name: Laptop Dell XPS 13 ✓
category: Laptop ✓
serial_number: DELL123456XYZ ✓
asset_merk: Dell ✓
asset_type: Laptop ✓
ram: 16GB DDR4 ✓
storage: 512GB SSD ✓
asset_color: Space Gray ✓
pic_name: John Doe ✓
status: active ✓

-- asset_assignments (BARU!)
ID: [auto]
asset_id: 40 ✓
user_id: 5 (John Doe) ✓
assigned_by: 1 (IT Staff) ✓
assigned_at: 2026-10-26 00:30:20 ✓
returned_at: NULL (masih punya) ✓
```

---

## ✅ HASIL AKHIR

Setelah penerima tanda tangani BAST:

| Item | Status | Verifikasi |
|------|--------|-----------|
| Asset Record | ✅ Created | Di database, code GA unik |
| Asset Assignment | ✅ Created | John Doe linked |
| Email Notification | ✅ Sent | Ke john.doe@company.com |
| Audit Log | ✅ Logged | storage/logs/laravel.log |
| BAST Status | ✅ Completed | Dokumen selesai |
| Code Request Status | ✅ Completed | Permintaan selesai |

---

## 📋 CHECKLIST UNTUK IT STAFF

Setiap hari saat menangani asset baru:

```
☐ Buka halaman "Asset Code Request"
☐ Klik "Create New Request"
☐ Isi: Nama Asset, Category, Serial, Recipient
☐ Submit
☐ Tunggu GA generate code
☐ Klik "Buat BAST"
☐ Isi: Spek asset (RAM, Storage, dll)
☐ Submit BAST
☐ Tanda tangani BAST (sebagai IT)
☐ Kirim link ke penerima via email/WA
☐ Tunggu penerima tanda tangani
☐ ✅ SELESAI! Asset otomatis dibuat
```

---

## 📋 CHECKLIST UNTUK GA STAFF

Setiap hari saat approve code:

```
☐ Buka halaman "Pending Code Requests"
☐ Review permintaan (nama asset, penerima, serial)
☐ Klik "Generate Code"
☐ Sistem otomatis buat code unik
☐ Confirm
☐ ✅ SELESAI! Tunggu IT buat BAST
```

---

## 📋 CHECKLIST UNTUK PENERIMA

Saat diminta tanda tangani BAST:

```
☐ Terima link dari IT (via email/WA)
☐ Klik link BAST
☐ Review detail asset:
  ☐ Nama benar?
  ☐ Spek benar?
  ☐ Serial benar?
☐ Tanda tangani (nama atau paraf)
☐ Submit
☐ ✅ SELESAI! Terima email konfirmasi
☐ Asset Anda sudah terdaftar di sistem
```

---

## 🎯 SUMMARY

| Tahap | Siapa | Apa | Hasil |
|-------|-------|-----|--------|
| 1 | IT | Buat Request | Request pending |
| 2 | GA | Generate Code | Code created |
| 3 | IT | Buat BAST | BAST draft |
| 4 | IT | Tanda Tangani | BAST pending recipient |
| 5 | Penerima | Tanda Tangani | BAST completed |
| 6 | Sistem | AUTO CREATE | Asset + Assignment ✓ |

---

**Sistem sudah live dan siap digunakan! 🚀**

Untuk pertanyaan, lihat:
- `IMPLEMENTATION_SUMMARY.md` - Detail teknis
- `WORKFLOW_VERIFICATION.md` - Testing guide
- `CHANGES_MADE.md` - Perubahan kode
