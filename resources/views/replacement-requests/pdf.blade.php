<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        @page { margin: 30px 35px; }
        body { font-family: Helvetica, Arial, sans-serif; font-size: 11px; color: #1e293b; }
        table { border-collapse: collapse; width: 100%; }

        .header-table td { vertical-align: middle; padding: 0; text-align: center; }
        .logo-box {
            width: 46px; height: 46px; background: #1d4ed8; color: #ffffff;
            text-align: center; vertical-align: middle; font-weight: bold; font-size: 13px;
            border-radius: 6px; margin: 0 auto;
        }
        .brand-name { font-weight: bold; font-size: 13px; color: #1d4ed8; padding-top: 6px; }

        .form-title { text-align: center; margin-top: 6px; margin-bottom: 4px; }
        .form-title h1 { font-size: 15px; margin: 0; letter-spacing: 1px; }
        .form-title p { font-size: 10px; margin: 2px 0 0; color: #475569; }

        .meta-table { border: 1px solid #1e293b; margin-top: 14px; }
        .meta-table td { border: none; padding: 4px 8px; font-size: 10.5px; }
        .meta-label { width: 110px; font-weight: bold; }

        .section-title {
            background: #1d4ed8; color: #ffffff; font-weight: bold; font-size: 10.5px;
            padding: 4px 8px; margin-top: 14px;
        }

        .detail-table { border: 1px solid #1e293b; margin-top: 0; }
        .detail-table th, .detail-table td {
            border: 1px solid #94a3b8; padding: 5px 6px; font-size: 10px; text-align: left;
        }
        .detail-table th { background: #e2e8f0; text-align: center; font-size: 10px; }
        .detail-table td.center { text-align: center; }
        .detail-table td.right { text-align: right; }

        .sign-table { margin-top: 30px; border: 1px solid #1e293b; }
        .sign-table th, .sign-table td {
            border: 1px solid #94a3b8; text-align: center; font-size: 10px; padding: 5px 4px;
        }
        .sign-table th { background: #e2e8f0; font-size: 10.5px; }
        .sign-space { height: 55px; }
        .sign-role { color: #64748b; font-size: 8.5px; }
        .sign-name { font-weight: bold; padding-top: 2px; }
    </style>
</head>
<body>

    {{-- Letterhead --}}
    <table class="header-table">
        <tr>
            <td>
                <div class="logo-box">MSL</div>
                <div class="brand-name">PT MISITEL</div>
            </td>
        </tr>
    </table>

    <div class="form-title">
        <h1>FORM REQUEST</h1>
        <p>{{ $replacementRequest->documentNumber() }}</p>
    </div>

    {{-- Meta info --}}
    <table class="meta-table">
        <tr>
            <td class="meta-label">Date</td>
            <td>: {{ $replacementRequest->created_at->translatedFormat('d F Y') }}</td>
        </tr>
        <tr>
            <td class="meta-label">Request By</td>
            <td>: {{ $replacementRequest->requestedBy->name }}</td>
        </tr>
        <tr>
            <td class="meta-label">Dept</td>
            <td>: {{ $replacementRequest->requestedBy->department ?? '-' }}</td>
        </tr>
    </table>

    {{-- Purpose --}}
    <div class="section-title">TUJUAN PERMINTAAN</div>
    <table class="meta-table" style="border-top: none;">
        <tr>
            <td style="padding: 8px;">{{ $replacementRequest->purpose ?? $replacementRequest->reason }}</td>
        </tr>
    </table>

    {{-- Detail --}}
    <div class="section-title">DETAIL PERMINTAAN</div>
    <table class="detail-table">
        <thead>
            <tr>
                <th style="width: 20px;">No</th>
                <th style="width: 80px;">Nama</th>
                <th>Kebutuhan Alat IT</th>
                <th style="width: 55px;">Foto</th>
                <th style="width: 40px;">Jumlah</th>
                <th style="width: 115px;">Link</th>
                <th style="width: 70px;">Harga Satuan</th>
                <th style="width: 70px;">Total Harga</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td class="center">1</td>
                <td>{{ $replacementRequest->requestedBy->name }}</td>
                <td>{{ $replacementRequest->proposed_spec }}</td>
                <td class="center">
                    @if ($replacementRequest->reference_image)
                        <img src="{{ public_path('storage/' . $replacementRequest->reference_image) }}" style="width: 45px; height: 45px; object-fit: cover; border: 1px solid #94a3b8;">
                    @else
                        -
                    @endif
                </td>
                <td class="center">{{ $replacementRequest->jumlah ?? 1 }}</td>
                <td style="word-break: break-all;">
                    @if ($replacementRequest->reference_link)
                        {{ $replacementRequest->reference_link }}
                    @else
                        -
                    @endif
                </td>
                <td class="right">
                    @if ($replacementRequest->estimated_replacement_cost)
                        Rp {{ number_format($replacementRequest->estimated_replacement_cost, 0, ',', '.') }}
                    @else
                        -
                    @endif
                </td>
                <td class="right">
                    @if ($replacementRequest->estimated_replacement_cost)
                        Rp {{ number_format($replacementRequest->totalHarga(), 0, ',', '.') }}
                    @else
                        -
                    @endif
                </td>
            </tr>
        </tbody>
    </table>

    {{-- Signatures --}}
    @php
        $mengetahui = $replacementRequest->requires_signature ? \App\Models\ReplacementSigner::group('mengetahui') : collect();
        $disetujui = $replacementRequest->requires_signature ? \App\Models\ReplacementSigner::group('disetujui') : collect();
        $totalCols = 2 + $mengetahui->count() + $disetujui->count();
        $colWidth = round(100 / max($totalCols, 1), 2);
    @endphp
    <table class="sign-table">
        <tr>
            <th colspan="2">Diajukan Oleh</th>
            @if ($mengetahui->count())
                <th colspan="{{ $mengetahui->count() }}">Mengetahui</th>
            @endif
            @if ($disetujui->count())
                <th colspan="{{ $disetujui->count() }}">Disetujui</th>
            @endif
        </tr>
        <tr>
            <td class="sign-space" style="width: {{ $colWidth }}%;"></td>
            <td class="sign-space" style="width: {{ $colWidth }}%;"></td>
            @foreach ($mengetahui as $signer)
                <td class="sign-space" style="width: {{ $colWidth }}%;"></td>
            @endforeach
            @foreach ($disetujui as $signer)
                <td class="sign-space" style="width: {{ $colWidth }}%;"></td>
            @endforeach
        </tr>
        <tr>
            <td style="width: {{ $colWidth }}%;">
                <p class="sign-name">{{ $replacementRequest->requestedBy->name }}</p>
                <p class="sign-role">User</p>
            </td>
            <td style="width: {{ $colWidth }}%;">
                <p class="sign-name">{{ $replacementRequest->it_signer_name ?: ($replacementRequest->itReviewedBy->name ?? '-') }}</p>
                <p class="sign-role">IT</p>
            </td>
            @foreach ($mengetahui as $signer)
                <td style="width: {{ $colWidth }}%;">
                    <p class="sign-name">{{ $signer->name }}</p>
                </td>
            @endforeach
            @foreach ($disetujui as $signer)
                <td style="width: {{ $colWidth }}%;">
                    <p class="sign-name">{{ $signer->name }}</p>
                </td>
            @endforeach
        </tr>
    </table>

</body>
</html>
