@component('mail::message')
# 📋 Perlu Tanda Tangan BAST

Halo **{{ $recipient->name }}**,

IT Staff telah menandatangani BAST untuk asset berikut. Sekarang giliran Anda untuk menandatangani dokumen ini melalui dashboard kami.

## 📦 Informasi Asset

**Nama Asset**: {{ $asset_name }}  
**Dokumen**: {{ $bast->document_number }}  
**Status**: Menunggu Tanda Tangan Anda

### Spesifikasi Asset
- **Merk**: {{ $bast->asset_merk ?? '-' }}
- **Tipe**: {{ $bast->asset_type ?? '-' }}
- **RAM**: {{ $bast->asset_ram ?? '-' }}
- **Storage**: {{ $bast->asset_storage ?? '-' }}
- **Warna**: {{ $bast->asset_color ?? '-' }}

### Status Penandatanganan
- ✓ **IT Staff**: Sudah ditanda tangani
- ⏳ **Anda**: Menunggu tanda tangan
- ⚪ **Proses Selesai**: Belum

## ✍️ Cara Menandatangani

Login ke dashboard kami dan buka bagian **"Pending BAST Signatures"** di halaman utama. Anda akan menemukan form untuk menandatangani BAST ini.

@component('mail::button', ['url' => config('app.url') . '/dashboard#pending-bast-' . $bast->id, 'color' => 'primary'])
BUKA DASHBOARD & TANDATANGANI
@endcomponent

## ℹ️ Informasi Penting

1. **Login ke sistem**: Gunakan akun Anda
2. **Cari widget**: "Pending BAST Signatures" di dashboard
3. **Pilih metode**: Ketik nama atau paraf digital
4. **Verifikasi data**: Pastikan semua detail benar
5. **Submit**: Asset akan otomatis terdaftar setelah submit

---

**Pertanyaan?** Hubungi IT Support.

---
*Email ini dikirim karena Anda adalah penerima asset yang memerlukan penandatanganan.*

@endcomponent
