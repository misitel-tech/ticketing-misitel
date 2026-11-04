<div style="font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif; max-width: 600px; margin: 0 auto;">
    <h2 style="color: #1e293b; margin-bottom: 16px;">Request Data Aset untuk Diagnosis</h2>
    
    <p>Hallo Tim Accounting,</p>
    
    <p>Teknisi IT <strong>{{ $requestedBy->name }}</strong> memerlukan data aset untuk menyelesaikan diagnosis ticket berikut:</p>
    
    <div style="background-color: #f1f5f9; border-left: 4px solid #3b82f6; padding: 16px; margin: 20px 0;">
        <h3 style="margin-top: 0; color: #1e293b;">Informasi Ticket:</h3>
        <p style="margin: 8px 0;"><strong>Nomor Ticket:</strong> {{ $ticket->ticket_number }}</p>
        <p style="margin: 8px 0;"><strong>Judul:</strong> {{ $ticket->title }}</p>
        <p style="margin: 8px 0;"><strong>Aset:</strong> {{ $asset->asset_name }} ({{ $asset->code_ga }})</p>
        <p style="margin: 8px 0;"><strong>Tanggal Request:</strong> {{ $assetDataRequest->created_at->format('d F Y H:i') }}</p>
    </div>
    
    <h3 style="color: #1e293b;">Data yang Dibutuhkan:</h3>
    <ul style="color: #475569;">
        <li><strong>Tanggal Pembelian</strong> - Belum ada</li>
        <li><strong>Tanggal Garansi</strong> - Belum ada</li>
        <li><strong>Harga Pembelian</strong> - Belum ada</li>
    </ul>
    
    <p style="margin: 20px 0;">Silakan lengkapi data di atas melalui sistem untuk melanjutkan proses diagnosis.</p>
    
    <div style="text-align: center; margin: 30px 0;">
        <a href="{{ route('accounting.asset-requests.edit', $assetDataRequest->id) }}" 
           style="display: inline-block; background-color: #3b82f6; color: white; padding: 12px 24px; text-decoration: none; border-radius: 8px; font-weight: 500;">
            Lengkapi Data Aset
        </a>
    </div>
    
    <hr style="border: none; border-top: 1px solid #e2e8f0; margin: 30px 0;">
    
    <p style="color: #64748b; font-size: 12px;">
        Terima kasih,<br>
        {{ config('app.name') }} - IT Ticketing System
    </p>
</div>
