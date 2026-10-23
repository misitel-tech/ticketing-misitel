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
            width: 21cm;
            height: 29.7cm;
            margin: 0 auto;
            padding: 1.5cm;
            background: white;
        }
        
        .header {
            text-align: center;
            margin-bottom: 1cm;
            padding-bottom: 0.5cm;
        }
        
        .logo {
            font-size: 24pt;
            font-weight: bold;
            color: #0099cc;
            margin-bottom: 5px;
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
            margin-bottom: 1cm;
        }
        
        .intro-text {
            margin-bottom: 1cm;
            text-align: justify;
            line-height: 1.6;
        }
        
        .asset-details {
            margin-bottom: 1cm;
            line-height: 1.8;
        }
        
        .asset-details p {
            margin-bottom: 5px;
            margin-left: 2cm;
            text-indent: -1.5cm;
        }
        
        .asset-details-label {
            display: inline-block;
            width: 0.5cm;
        }
        
        .asset-item-label {
            font-weight: normal;
            display: inline;
        }
        
        .note-text {
            margin-bottom: 1cm;
            text-align: justify;
            line-height: 1.6;
        }
        
        .signature-section {
            margin-top: 1.5cm;
            display: flex;
            justify-content: space-between;
        }
        
        .location-date {
            margin-bottom: 0.3cm;
            font-weight: normal;
        }
        
        .signature-label {
            font-weight: normal;
            margin-bottom: 0.5cm;
        }
        
        .signature-box {
            width: 45%;
            text-align: center;
            font-size: 10pt;
            padding: 0 0.5cm;
        }
        
        .signature-image {
            max-width: 100%;
            height: 60px;
            margin-bottom: 0.3cm;
            border: 1px solid #ccc;
        }
        
        .signature-name {
            font-weight: bold;
            margin-bottom: 2px;
            min-height: 1.5cm;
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
            <div class="logo">⬢ MISITEL</div>
            <div class="company-name">MISITEL</div>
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
            <p><span class="asset-details-label">-</span> <span class="asset-item-label">Nama perangkat&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;: {{ $bast->assetCodeRequest->asset_name }}</span></p>
            <p><span class="asset-details-label">-</span> <span class="asset-item-label">Merk&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;: {{ $bast->asset_merk ?? '-' }}</span></p>
            <p><span class="asset-details-label">-</span> <span class="asset-item-label">Type&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;: {{ $bast->asset_type ?? '-' }}</span></p>
            <p><span class="asset-details-label">-</span> <span class="asset-item-label">Nomor Seri&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;: {{ $bast->assetCodeRequest->serial_number ?? '-' }}</span></p>
            <p><span class="asset-details-label">-</span> <span class="asset-item-label">RAM&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;: {{ $bast->asset_ram ?? '-' }}</span></p>
            <p><span class="asset-details-label">-</span> <span class="asset-item-label">Storage&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;: {{ $bast->asset_storage ?? '-' }}</span></p>
            <p><span class="asset-details-label">-</span> <span class="asset-item-label">Warna&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;: {{ $bast->asset_color ?? '-' }}</span></p>
            <p><span class="asset-details-label">-</span> <span class="asset-item-label">Jumlah&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;: 1 Buah</span></p>
            <p><span class="asset-details-label">-</span> <span class="asset-item-label">Peruntukan&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;: {{ $bast->asset_purpose ?? '-' }}</span></p>
            <p><span class="asset-details-label">-</span> <span class="asset-item-label">No.Coding&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;: {{ $bast->asset_coding ?? $bast->code_ga }}</span></p>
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
                <div style="height: 80px; margin-bottom: 0.3cm; display: flex; align-items: center; justify-content: center;">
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
                <div style="height: 80px; margin-bottom: 0.3cm; display: flex; align-items: center; justify-content: center;">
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
