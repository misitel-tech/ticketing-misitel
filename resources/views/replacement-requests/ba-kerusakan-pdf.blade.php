<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        :root {
            --pdf-margin-vertical: 2rem;
            --pdf-margin-horizontal: 2.2rem;
            --signature-space-height: 5.5rem;
            
            --primary-blue: #1d4ed8;
            --text-dark: #1e293b;
            --text-medium: #475569;
            --border-color: #94a3b8;
            --table-header-bg: #e2e8f0;
        }
        
        @page { margin: var(--pdf-margin-vertical) var(--pdf-margin-horizontal); }
        body { font-family: Helvetica, Arial, sans-serif; font-size: 0.6875rem; color: var(--text-dark); line-height: 1.45; }
        table { border-collapse: collapse; width: 100%; }

        .header-table td { vertical-align: middle; padding: 0; text-align: center; }
        .brand-name { font-weight: bold; font-size: 0.8125rem; color: var(--primary-blue); padding-top: 0.375rem; }

        .form-title { text-align: center; margin-top: 0.5rem; margin-bottom: 0.25rem; }
        .form-title h1 { font-size: 0.9375rem; margin: 0; letter-spacing: 0.05rem; }
        .form-title p { font-size: 0.625rem; margin: 0.125rem 0 0; color: #475569; font-weight: bold; }

        .meta-table { border: 1px solid var(--text-dark); margin-top: 0.625rem; }
        .meta-table td { border: none; padding: 0.25rem 0.5rem; font-size: 0.65625rem; }
        .meta-label { width: 8.5rem; font-weight: bold; }

        .section-title {
            background: var(--primary-blue); color: #ffffff; font-weight: bold; font-size: 0.65625rem;
            padding: 0.25rem 0.5rem; margin-top: 0.75rem;
        }

        .detail-table { border: 1px solid var(--text-dark); margin-top: 0; }
        .detail-table th, .detail-table td {
            border: 1px solid var(--border-color); padding: 0.3125rem 0.375rem; font-size: 0.625rem; text-align: left;
        }
        .detail-table th { background: var(--table-header-bg); text-align: center; font-size: 0.625rem; }
        .detail-table td.center { text-align: center; }

        .sign-table { margin-top: 1.5rem; border: 1px solid var(--text-dark); }
        .sign-table th, .sign-table td {
            border: 1px solid var(--border-color); text-align: center; font-size: 0.625rem; padding: 0.3125rem 0.25rem;
        }
        .sign-table th { background: var(--table-header-bg); font-size: 0.65625rem; }
        .sign-space { height: var(--signature-space-height); }
        .sign-name { font-weight: bold; padding-top: 0.125rem; margin: 0; }
        .sign-role { font-size: 0.5625rem; color: #64748b; margin: 0.125rem 0 0; }

        .statement {
            margin-top: 0.625rem;
            margin-bottom: 0.375rem;
            text-align: justify;
            font-size: 0.65625rem;
            color: #334155;
        }
    </style>
</head>
<body>

    {{-- Letterhead --}}
    <table class="header-table">
        <tr>
            <td>
                <img src="{{ public_path('images/logo_misitel.png') }}" style="height: 60px; width: auto; margin: 0 auto; display:block">
                <div class="brand-name">PT MISITEL</div>
            </td>
        </tr>
    </table>

    <div class="form-title">
        <h1>BERITA ACARA KERUSAKAN BARANG / ASET</h1>
        <p>{{ $replacementRequest->baKerusakanDocumentNumber() }}</p>
    </div>

    <p class="statement">
        Pada hari ini, <strong>{{ $replacementRequest->created_at->translatedFormat('l, d F Y') }}</strong>, telah dilakukan pemeriksaan fisik dan evaluasi teknis terhadap aset/barang inventaris PT MISITEL yang dilaporkan mengalami kendala/kerusakan. Berikut rincian data dan hasil pemeriksaan:
    </p>

    {{-- Section 1: Informasi Pemegang & Pelapor --}}
    <div class="section-title">I. IDENTITAS PEMEGANG ASET / PELAPOR</div>
    <table class="meta-table">
        <tr>
            <td class="meta-label">Nama Pemegang / User</td>
            <td>: {{ $replacementRequest->requestedBy?->name ?? '-' }}</td>
            <td class="meta-label">Nomor Tiket</td>
            <td>: {{ $replacementRequest->ticket->ticket_number ?? '-' }}</td>
        </tr>
        <tr>
            <td class="meta-label">NIK</td>
            <td>: {{ $replacementRequest->requestedBy?->nik ?? '-' }}</td>
            <td class="meta-label">Tanggal Lapor</td>
            <td>: {{ $replacementRequest->ticket->created_at->translatedFormat('d F Y, H:i') ?? '-' }}</td>
        </tr>
        <tr>
            <td class="meta-label">Departemen / Divisi</td>
            <td>: {{ $replacementRequest->requestedBy?->department ?? '-' }} {{ $replacementRequest->requestedBy?->division ? ' / ' . $replacementRequest->requestedBy->division : '' }}</td>
            <td class="meta-label">Pemeriksa (IT)</td>
            <td>: {{ $replacementRequest->it_signer_name ?: ($replacementRequest->itReviewedBy?->name ?? 'Tim IT') }}</td>
        </tr>
    </table>

    {{-- Section 2: Data Aset / Barang Yang Rusak --}}
    <div class="section-title">II. IDENTITAS ASET / BARANG YANG RUSAK</div>
    <table class="meta-table">
        <tr>
            <td class="meta-label">Nama Aset / Barang</td>
            <td>: {{ $replacementRequest->asset->asset_name ?? ($replacementRequest->isLaptopReplacement() ? '1 Unit Laptop' : ($replacementRequest->proposed_spec ?? 'Komponen/Part')) }}</td>
            <td class="meta-label">Kategori Kerusakan</td>
            <td>: <strong>{{ $replacementRequest->isLaptopReplacement() ? '1 UNIT FULL (LAPTOP)' : 'PER-PART / KOMPONEN' }}</strong></td>
        </tr>
        <tr>
            <td class="meta-label">Kode Aset GA</td>
            <td>: {{ $replacementRequest->asset->code_ga ?? '-' }}</td>
            <td class="meta-label">Serial Number</td>
            <td>: {{ $replacementRequest->asset->serial_number ?? '-' }}</td>
        </tr>
        @if ($replacementRequest->asset)
        <tr>
            <td class="meta-label">Spesifikasi Aset</td>
            <td colspan="3">: RAM: {{ $replacementRequest->asset->ram ?? '-' }} | Storage: {{ $replacementRequest->asset->storage ?? '-' }} | Lokasi: {{ $replacementRequest->asset->location ?? '-' }}</td>
        </tr>
        @endif
    </table>

    @if ($replacementRequest->hasMultipleItems())
        <div style="margin-top: 0.5rem;">
            <table class="detail-table">
                <thead>
                    <tr>
                        <th style="width: 5%;">No</th>
                        <th style="width: 55%;">Komponen / Part yang Rusak</th>
                        <th style="width: 15%;">Jumlah</th>
                        <th style="width: 25%;">Status Komponen</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($replacementRequest->items as $index => $item)
                        <tr>
                            <td class="center">{{ $index + 1 }}</td>
                            <td>{{ $item->item_name }}</td>
                            <td class="center">{{ $item->quantity ?? 1 }} unit</td>
                            <td class="center">Rusak / Tidak Layak Pakai</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif

    {{-- Section 3: Uraian Kerusakan & Hasil Pemeriksaan --}}
    <div class="section-title">III. GEJALA KERUSAKAN &amp; HASIL PEMERIKSAAN TEKNIS</div>
    <table class="detail-table">
        <tr>
            <td style="width: 25%; font-weight: bold; background-color: var(--table-header-bg);">Gejala / Keluhan Awal</td>
            <td>{{ $replacementRequest->ticket->description ?? '-' }}</td>
        </tr>
        <tr>
            <td style="font-weight: bold; background-color: var(--table-header-bg);">Kronologi Kerusakan</td>
            <td>{{ $replacementRequest->damage_chronology ?: ($replacementRequest->purpose ?: $replacementRequest->reason ?: 'Perangkat mengalami kendala operasional dalam pemakaian rutin kerja.') }}</td>
        </tr>
        <tr>
            <td style="font-weight: bold; background-color: var(--table-header-bg);">Hasil Diagnosis IT</td>
            <td>{{ $replacementRequest->ticket->diagnosis ?? 'Telah dilakukan pengecekan hardware dan software oleh tim IT. Ditemukan indikasi kerusakan komponen/unit yang tidak dapat ditangani melalui tindakan servis internal.' }}</td>
        </tr>
        <tr>
            <td style="font-weight: bold; background-color: var(--table-header-bg);">Kesimpulan &amp; Rekomendasi IT</td>
            <td>
                @if ($replacementRequest->isLaptopReplacement())
                    <strong>Unit Laptop Rusak Fatal / Tidak Ekonomis untuk Diperbaiki.</strong> Direkomendasikan penggantian 1 (satu) unit laptop baru dan unit lama diproses untuk penghapusan/pengembalian aset.
                @else
                    <strong>Komponen/Part Mengalami Kerusakan Permanen.</strong> Direkomendasikan penggantian sparepart/komponen baru agar perangkat dapat beroperasi secara normal kembali.
                @endif
            </td>
        </tr>
    </table>

    {{-- Section 4: Tanda Tangan --}}
    {{-- Aturan: Jika PER-PART -> Hanya IT. Jika LAPTOP/FULL UNIT -> User, IT, dan Accounting --}}
    @if ($replacementRequest->isLaptopReplacement())
        {{-- KASUS LAPTOP: 3 TTD (User, IT, Accounting) --}}
        <table class="sign-table">
            <tr>
                <th style="width: 33.33%;">Pihak I (Pemegang Aset)<br><span style="font-weight: normal; font-size: 0.55rem;">(Yang Menyerahkan)</span></th>
                <th style="width: 33.33%;">Pihak II (Pemeriksa Teknis)<br><span style="font-weight: normal; font-size: 0.55rem;">(Tim IT)</span></th>
                <th style="width: 33.34%;">Mengetahui / Verifikasi Aset<br><span style="font-weight: normal; font-size: 0.55rem;">(Accounting)</span></th>
            </tr>
            <tr>
                <td class="sign-space"></td>
                <td class="sign-space"></td>
                <td class="sign-space"></td>
            </tr>
            <tr>
                <td>
                    <p class="sign-name">{{ $replacementRequest->requestedBy?->name ?? '-' }}</p>
                    <p class="sign-role">{{ $replacementRequest->requestedBy?->department ?? 'User' }}</p>
                </td>
                <td>
                    <p class="sign-name">{{ $replacementRequest->it_signer_name ?: ($replacementRequest->itReviewedBy?->name ?? 'Tim IT') }}</p>
                    <p class="sign-role">IT Department</p>
                </td>
                <td>
                    <p class="sign-name">{{ $replacementRequest->accounting_signer_name ?: 'Accounting & Asset Management' }}</p>
                    <p class="sign-role">Accounting Department</p>
                </td>
            </tr>
        </table>
    @else
        {{-- KASUS PER-PART: HANYA DARI IT SAJA --}}
        <table class="sign-table" style="width: 50%; margin: 1.5rem auto 0 auto;">
            <tr>
                <th>Pemeriksa &amp; Penanggung Jawab Teknis<br><span style="font-weight: normal; font-size: 0.55rem;">(Tim IT)</span></th>
            </tr>
            <tr>
                <td class="sign-space"></td>
            </tr>
            <tr>
                <td>
                    <p class="sign-name">{{ $replacementRequest->it_signer_name ?: ($replacementRequest->itReviewedBy?->name ?? 'Tim IT') }}</p>
                    <p class="sign-role">IT Department</p>
                </td>
            </tr>
        </table>
    @endif

</body>
</html>
