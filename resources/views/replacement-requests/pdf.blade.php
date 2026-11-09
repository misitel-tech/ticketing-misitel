<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        :root {
            /* PDF Layout Variables */
            --pdf-margin-vertical: 2rem;
            --pdf-margin-horizontal: 2.2rem;
            --signature-space-height: 7rem;
            --reference-image-size: 7.5rem;
            
            /* Color Variables */
            --primary-blue: #1d4ed8;
            --text-dark: #1e293b;
            --text-medium: #475569;
            --border-color: #94a3b8;
            --table-header-bg: #e2e8f0;
        }
        
        @page { margin: var(--pdf-margin-vertical) var(--pdf-margin-horizontal); }
        body { font-family: Helvetica, Arial, sans-serif; font-size: 0.6875rem; color: var(--text-dark); line-height: 1.4; }
        table { border-collapse: collapse; width: 100%; }

        .header-table td { vertical-align: middle; padding: 0; text-align: center; }
        .logo-box {
            width: 2.875rem; height: 2.875rem; background: var(--primary-blue); color: #ffffff;
            text-align: center; vertical-align: middle; font-weight: bold; font-size: 0.8125rem;
            border-radius: 0.375rem; margin: 0 auto;
        }
        .detail-table td{
            overflow: hidden;
        }
        .brand-name { font-weight: bold; font-size: 0.8125rem; color: var(--primary-blue); padding-top: 0.375rem; }

        .form-title { text-align: center; margin-top: 0.375rem; margin-bottom: 0.25rem; }
        .form-title h1 { font-size: 0.9375rem; margin: 0; letter-spacing: 0.0625rem; }
        .form-title p { font-size: 0.625rem; margin: 0.125rem 0 0; color: #475569; }

        .meta-table { border: 1px solid var(--text-dark); margin-top: 0.875rem; }
        .meta-table td { border: none; padding: 0.25rem 0.5rem; font-size: 0.65625rem; }
        .meta-label { width: 6.875rem; font-weight: bold; }

        .section-title {
            background: var(--primary-blue); color: #ffffff; font-weight: bold; font-size: 0.65625rem;
            padding: 0.25rem 0.5rem; margin-top: 0.875rem;
        }

        .detail-table { border:1px solid var(--text-dark); margin-top:0; table-layout: fixed; width: 100%}
        .detail-table th, .detail-table td{
            border:1px solid var(--border-color); padding: 0.3125rem 0.375rem; font-size: 0.625rem;
            text-align:left; word-wrap: break-word; overflow-wrap: break-word;
        }

        .detail-table th { background: var(--table-header-bg); text-align: center; font-size: 0.625rem; }
        .detail-table td.center { text-align: center; }
        .detail-table td.right { text-align: right; }

        .sign-table { margin-top: 1.875rem; border: 1px solid var(--text-dark); }
        .sign-table th, .sign-table td {
            border: 1px solid var(--border-color); text-align: center; font-size: 0.625rem; padding: 0.3125rem 0.25rem;
        }
        .sign-table th { background: var(--table-header-bg); font-size: 0.65625rem; }
        .sign-space { height: var(--signature-space-height); }
        .sign-name { font-weight: bold; padding-top: 0.125rem; }
        
        /* Utility class for dynamic column widths */
        .dynamic-col { width: var(--col-width); }
    </style>
</head>
<body>

    {{-- Letterhead --}}
    <table class="header-table">
        <tr>
            <td>
                {{-- <div class="logo-box">MSL</div> --}}
                <img src="{{ public_path('images/logo_misitel.png')}}" style="height: 64px; width: auto; margin: 0 auto; display:block">
                <div class="brand-name">PT MISITEL</div>
            </td>
        </tr>
    </table>

    <div class="form-title">
        <h1>FORM REQUEST</h1>
        <p>{{ $replacementRequest->documentNumber() }}</p>
    </div>

    @php
        $requestByName = $replacementRequest->request_type === 'barang'
            ? ($replacementRequest->it_signer_name
                ?: \App\Models\AppSetting::get('default_it_signer_name')
                ?: ($replacementRequest->itReviewedBy?->name ?? '-'))
            : ($replacementRequest->requestedBy?->name ?? '-');
    @endphp

    {{-- Meta info --}}
    <table class="meta-table">
        <tr>
            <td class="meta-label">Date</td>
            <td>: {{ $replacementRequest->created_at->translatedFormat('d F Y') }}</td>
        </tr>
        <tr>
            <td class="meta-label">Request By</td>
            <td>: {{ $requestByName }}</td>
        </tr>
        <tr>
            <td class="meta-label">Dept</td>
            <td>: {{ $replacementRequest->requestedBy?->department ?? '-' }}</td>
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
                <th style="width: 4%;">No</th>
                <th style="width: 12%;">Nama</th>
                <th style="width: 15%">Kebutuhan Alat IT</th>
                <th style="width: 25%;">Foto</th>
                <th style="width: 15%;">Link</th>
                <th style="width: 5%;">Qty</th>
                <th style="width: 12%;">Harga Satuan</th>
                <th style="width: 12%;">Total Harga</th>
            </tr>
        </thead>
        <tbody>
            @if ($replacementRequest->hasMultipleItems())
                @foreach ($replacementRequest->items as $index => $item)
                    <tr>
                        <td class="center">{{ $index + 1 }}</td>
                        @if ($index === 0)
                            <td rowspan="{{ $replacementRequest->items->count() }}" style="vertical-align: middle; text-align: center;">{{ $replacementRequest->requestedBy?->name ?? '-' }}</td>
                        @endif
                        <td>{{ $item->item_name }}</td>
                        <td class="center">
                        @if ($item->reference_image)
                                <img src="{{ public_path('storage/' . $item->reference_image) }}" 
                                     style="width: 100%; height: auto; object-fit: cover; border: 1px solid var(--border-color);"
                                     alt="Ref {{ $item->item_name }}">
                            @else
                                -
                            @endif
                        </td>
                        <td style="font-size: 0.5rem; word-wrap: break-word;">
                            @if ($item->reference_link)
                                <a href="{{ $item->reference_link }}" target="_blank" style="color: #1d4ed8; text-decoration: none;">
                                    {!! implode('<br>', str_split(e($item->reference_link), 22)) !!}
                                </a>
                            @else
                                -
                            @endif
                        </td>
                        <td class="center">{{ $item->quantity ?? 1 }}</td>
                        <td class="right">{{ $item->formattedUnitCost() }}</td>
                        <td class="right">{{ $item->formattedTotalCost() }}</td>
                    </tr>

                @endforeach
                {{-- Total Row for Multiple Items --}}
                <tr style="background-color: var(--table-header-bg); font-weight: bold;">
                    <td colspan="6" class="right" style="padding: 8px;">TOTAL KESELURUHAN:</td>
                    <td class="center" style="padding: 8px;">{{ $replacementRequest->totalQuantity() }} item</td>
                    <td class="right" style="padding: 8px;">{{ $replacementRequest->formattedTotalCost() }}</td>
                </tr>
            @else
                {{-- Single Item (Legacy/Laptop) --}}
                <tr>
                    <td class="center">1</td>
                    <td class="center">{{ $replacementRequest->requestedBy?->name ?? '-' }}</td>
                    <td>{{ $replacementRequest->proposed_spec }}</td>
                    <td class="center">
                     @if ($replacementRequest->reference_image)
                            <img src="{{ public_path('storage/' . $replacementRequest->reference_image) }}" 
                                 style="width: 100%; height: auto; object-fit: cover; border: 1px solid var(--border-color);"
                                 alt="Reference image">
                        @else
                            -
                        @endif
                    </td>
                    <td style="font-size: 0.5rem; word-wrap: break-word;">
                        @if ($replacementRequest->reference_link)
                            <a href="{{ $replacementRequest->reference_link }}" target="_blank" style="color: #1d4ed8; text-decoration: none;">
                                {!! implode('<br>', str_split(e($replacementRequest->reference_link), 22)) !!}
                            </a>
                        @else
                            -
                        @endif
                    </td>  

                    <td class="center">{{ $replacementRequest->jumlah ?? 1 }}</td>
                    <td class="right">
                        @if ($replacementRequest->estimated_replacement_cost)
                            Rp {{ number_format($replacementRequest->estimated_replacement_cost, 0, ',', '.') }}
                        @else
                            -
                        @endif
                    </td>
                    <td class="right">{{ $replacementRequest->formattedTotalCost() }}</td>
                </tr>
            @endif
        </tbody>
    </table>

    {{-- Signatures - Only show if requires_signature is true --}}
    @if ($replacementRequest->requires_signature)
        @php
            // Get signature layout data from model (better practice - business logic in model)
            $signatureLayout = $replacementRequest->getSignatureLayout();
            $penandatanganIT = $signatureLayout['penandatanganIT'];
            $mengetahui = $signatureLayout['mengetahui'];
            $disetujui = $signatureLayout['disetujui'];
            $colWidth = $signatureLayout['colWidth'];
        @endphp
        
        <table class="sign-table">
            <tr>
                <th colspan="{{ 1 + $penandatanganIT->count() }}">Diajukan Oleh</th>
                @if ($mengetahui->count())
                    <th colspan="{{ $mengetahui->count() }}">Mengetahui</th>
                @endif
                @if ($disetujui->count())
                    <th colspan="{{ $disetujui->count() }}">Disetujui</th>
                @endif
            </tr>
            <tr>
                {{-- Kolom User --}}
                <td class="sign-space" style="width: {{ $colWidth }}%;"></td>
                
                {{-- Kolom IT --}}
                @foreach ($penandatanganIT as $signer)
                    <td class="sign-space" style="width: {{ $colWidth }}%;"></td>
                @endforeach
                
                {{-- Kolom Mengetahui --}}
                @foreach ($mengetahui as $signer)
                    <td class="sign-space" style="width: {{ $colWidth }}%;"></td>
                @endforeach
                
                {{-- Kolom Disetujui --}}
                @foreach ($disetujui as $signer)
                    <td class="sign-space" style="width: {{ $colWidth }}%;"></td>
                @endforeach
            </tr>
            <tr>
                {{-- Nama User (otomatis) --}}
                <td style="width: {{ $colWidth }}%;">
                    <p class="sign-name">{{ $replacementRequest->requestedBy?->name ?? '-' }}</p>
                </td>
                
                {{-- Nama IT (dari settings) --}}
                @foreach ($penandatanganIT as $signer)
                    <td style="width: {{ $colWidth }}%;">
                        <p class="sign-name">{{ $signer->name }}</p>
                    </td>
                @endforeach
                
                {{-- Nama Mengetahui --}}
                @foreach ($mengetahui as $signer)
                    <td style="width: {{ $colWidth }}%;">
                        <p class="sign-name">{{ $signer->name }}</p>
                    </td>
                @endforeach
                
                {{-- Nama Disetujui --}}
                @foreach ($disetujui as $signer)
                    <td style="width: {{ $colWidth }}%;">
                        <p class="sign-name">{{ $signer->name }}</p>
                    </td>
                @endforeach
            </tr>
        </table>
    @endif

</body>
</html>
