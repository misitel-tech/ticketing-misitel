@component('mail::message')
# ✓ Asset Berhasil Terdaftar

Halo **{{ $recipient->name }}**,

Asset yang Anda terima telah berhasil terdaftar di sistem. Berikut adalah detail asset Anda:

## Informasi Asset

@component('mail::table')
| Keterangan | Detail |
|-----------|--------|
| **Nama Asset** | {{ $asset->asset_name }} |
| **Code GA** | `{{ $asset->code_ga }}` |
| **Kategori** | {{ $asset->category }} |
| **Serial Number** | {{ $asset->serial_number ?? '-' }} |
| **Spesifikasi** | {{ $asset->asset_ram ? "RAM: {$asset->asset_ram}" : '' }} {{ $asset->asset_storage ? "Storage: {$asset->asset_storage}" : '' }} |
| **Merk** | {{ $asset->asset_merk ?? '-' }} |
| **Warna** | {{ $asset->asset_color ?? '-' }} |
| **Status** | **ACTIVE** ✓ |
@endcomponent

## Dokumen BAST

Berita Acara Serah Terima (BAST) dengan nomor dokumen **{{ $bast->document_number }}** telah selesai ditanda tangani dan asset Anda sudah terdaftar.

## Informasi Penting

- **Code GA** adalah identitas unik asset Anda. Letakkan di tempat yang aman atau stiker di asset fisik.
- Jika ada pertanyaan mengenai asset, silakan hubungi IT Support.
- Untuk pelaporan kerusakan atau pengembalian asset, gunakan sistem helpdesk.

@component('mail::button', ['url' => route('dashboard')])
Lihat Detail Asset di Sistem
@endcomponent

Terima kasih,
**IT Support Team**

---
*Pesan ini dikirimkan otomatis. Silakan jangan balas email ini.*
@endcomponent
