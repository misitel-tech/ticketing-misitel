<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BAST - {{ $bast->code_ga }}</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Arial', sans-serif;
            font-size: 11pt;
            color: #000;
            line-height: 1.5;
        }
        
        .page {
            /* width: 21cm;
            height: 29.7cm; */
            margin: 0 auto;
            padding: 0.5cm 1cm;
            background: white;
        }
        
        .header {
            text-align: center;
            margin-bottom: 0.4cm;
            padding-bottom: 0.2cm;
        }
        
        .logo {
            font-size: 24pt;
            font-weight: bold;
            color: #0099cc;
            margin-bottom: 5px;
            font-family: 'aria'
        }
        
        .company-name {
            font-size: 10pt;
            font-weight: bold;
            margin-bottom: 0.3cm;
        }
        
        .title {
            text-align: center;
            font-size: 12pt;
            font-weight: bold;
            margin-bottom: 0.3cm;
            text-transform: uppercase;
        }
        
        .doc-number {
            text-align: center;
            font-size: 11pt;
            font-weight: bold;
            margin-bottom: 0.5cm;
        }
        
        .intro-text {
            margin-bottom: 0.4cm;
            text-align: justify;
            line-height: 1.5;
        }
        
        .asset-details {
            margin-bottom: 0.5cm;
            line-height: 1.4;
        }
        
        .asset-details p {
            margin-bottom: 3px;
        }
        .asset-details-label {
            display: inline-block;
            width: 0.5cm;
        }
        .asset-item-label{
            display: inline-block;
            width: 4.5cm;
            font-weight: normal;
        }
        
        .asset-details-label {
            text-align: left;
        }
        
        .asset-item-label {
            font-weight: normal;
            text-align: left;
        }
        
        .asset-item-value {
            font-weight: normal;
            text-align: left;
        }
        
        .note-text {
            margin-bottom: 0.4cm;
            text-align: justify;
            line-height: 1.5;
        }
        
        .signature-section {
            margin-top: 0.5cm;
            width: 100%;
            page-break-inside: avoid;
        }
        .location-date {
            margin-bottom: 0.2cm;
            font-weight: normal;
        }
        .signature-label {
            font-weight: normal;
            margin-bottom: 0.2cm;
        }
        .signature-box {
            display: inline-block;
            vertical-align: top;
            width: 48%;
            text-align: center;
            font-size: 10pt;
        }
        
        .signature-image {
            width: 80px;
            height: 80px;
            margin-bottom: 0.1cm;
            padding: 3px;
            border: 1px solid;
        }
        
        .signature-name {
            font-weight: bold;
            margin-bottom: 2px;
            /* min-height: 1.5cm; */
        }
        
        .signature-title {
            font-size: 9pt;
            color: #666;
        }
    </style>
</head>
<body>
    <div class="page">
        {{-- Header --}}
        <div class="header">
            <img src="{{ public_path('images/logo_misitel.png') }}" alt="MISITEL" style="width: 60px; height: 60px; margin: 0 auto 10px; display: block;">
            <div class="logo">MISITEL</div>
            <div class="company-name">PT Mitra Sinergi Telematika</div>
        </div>

        <div class="title">BERITA ACARA SERAH TERIMA</div>
        <div class="doc-number">No. {{ $bast->document_number }}</div>

        {{-- Date and Introduction --}}
        <div class="intro-text">
            Pada hari ini, Kamis tanggal {{ $bast->created_at->format('d F Y') }}, bertempat di Jakarta, kami yang bertanda tangan di bawah ini IT Department:<br><br>
            Dengan ini, menyerahkan {{ $bast->assetCodeRequest->category }} kepada Sdr. <strong>{{ $bast->recipient->name }}</strong> - berupa:
        </div>

        {{-- Asset Details --}}
        <div class="asset-details">
            <p><span class="asset-details-label">-</span> <span class="asset-item-label">Nama perangkat</span> <span class="asset-item-value">: {{ $bast->assetCodeRequest->asset_name }}</span></p>
            <p><span class="asset-details-label">-</span> <span class="asset-item-label">Merk</span> <span class="asset-item-value">: {{ $bast->asset_merk ?? '-' }}</span></p>
            <p><span class="asset-details-label">-</span> <span class="asset-item-label">Type</span> <span class="asset-item-value">: {{ $bast->asset_type ?? '-' }}</span></p>
            <p><span class="asset-details-label">-</span> <span class="asset-item-label">Nomor Seri</span> <span class="asset-item-value">: {{ $bast->assetCodeRequest->serial_number ?? '-' }}</span></p>
            <p><span class="asset-details-label">-</span> <span class="asset-item-label">RAM</span> <span class="asset-item-value">: {{ $bast->asset_ram ?? '-' }}</span></p>
            <p><span class="asset-details-label">-</span> <span class="asset-item-label">Storage</span> <span class="asset-item-value">: {{ $bast->asset_storage ?? '-' }}</span></p>
            <p><span class="asset-details-label">-</span> <span class="asset-item-label">Warna</span> <span class="asset-item-value">: {{ $bast->asset_color ?? '-' }}</span></p>
            <p><span class="asset-details-label">-</span> <span class="asset-item-label">Jumlah</span> <span class="asset-item-value">: 1 Buah</span></p>
            <p><span class="asset-details-label">-</span> <span class="asset-item-label">Peruntukan</span> <span class="asset-item-value">: {{ $bast->asset_purpose ?? '-' }}</span></p>
            <p><span class="asset-details-label">-</span> <span class="asset-item-label">No.Coding</span> <span class="asset-item-value">: {{ $bast->asset_coding ?? $bast->code_ga }}</span></p>
        </div>

        {{-- Responsibility Note --}}
        <div class="note-text">
            Selanjutnya akan menjadi tanggung jawab ybs untuk menjaga, merawat barang inventaris kantor sebagaimana peruntukannya dan tidak terlepas dari tanggung jawab kerusakan dan kehilangan.
        </div>

        {{-- Closing --}}
        <div class="note-text">
            Demikian Berita Acara Serah Terima ini dibuat dan ditandatangani oleh kedua belah pihak.
        </div>

        {{-- Location and Date --}}
        <div class="location-date">
            Jakarta, {{ $bast->created_at->format('d F Y') }}
        </div>

        {{-- Signatures --}}
        <div class="signature-section">
            {{-- IT Signature --}}
            <div class="signature-box">
                <div class="signature-label">Diserahkan Oleh,</div>
                <div style="height: 85px; margin-bottom: 0.2cm; align-items: center;">
                    @if ($bast->signed_by_it_signature && str_starts_with($bast->signed_by_it_signature, 'data:image'))
                        <img src="{{ $bast->signed_by_it_signature }}" alt="Tanda Tangan IT" class="signature-image">
                    @else
                        <div style="color: #999; font-size: 9pt;">[ Tanda Tangan ]</div>
                    @endif
                </div>
                <div class="signature-name">{{ $bast->signed_by_it_name ?? 'IT Department' }}</div>
                <div class="signature-title">IT Department</div>
            </div>

            {{-- Recipient Signature --}}
            <div class="signature-box">
                <div class="signature-label">Diterima Oleh,</div>
                <div style="height: 80px; margin-bottom: 0.3cm; align-items: center;">
                    @if ($bast->signed_by_recipient_signature && str_starts_with($bast->signed_by_recipient_signature, 'data:image'))
                        <img src="{{ $bast->signed_by_recipient_signature }}" alt="Tanda Tangan Penerima" class="signature-image">
                    @else
                        <div style="color: #999; font-size: 9pt;">[ Tanda Tangan ]</div>
                    @endif
                </div>
                <div class="signature-name">{{ $bast->signed_by_recipient_name ?? $bast->recipient->name }}</div>
                <div class="signature-title">Divisi Penerima</div>
            </div>
        </div>
    </div>
</body>
</html>
