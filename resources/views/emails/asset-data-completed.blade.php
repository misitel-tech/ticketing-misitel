<div style="font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif; max-width: 600px; margin: 0 auto;">
    <h2 style="color: #1e293b; margin-bottom: 16px;">Data Aset Telah Dilengkapi</h2>
    
    <p>Hallo,</p>
    
    <p>Data aset untuk ticket berikut telah berhasil dilengkapi oleh Tim Accounting:</p>
    
    <div style="background-color: #f0fdf4; border-left: 4px solid #22c55e; padding: 16px; margin: 20px 0;">
        <h3 style="margin-top: 0; color: #166534;">Informasi Ticket:</h3>
        <p style="margin: 8px 0;"><strong>Nomor Ticket:</strong> {{ $ticket->ticket_number }}</p>
        <p style="margin: 8px 0;"><strong>Judul:</strong> {{ $ticket->title }}</p>
        <p style="margin: 8px 0;"><strong>Aset:</strong> {{ $asset->asset_name }} ({{ $asset->code_ga }})</p>
    </div>
    
    <h3 style="color: #1e293b;">Data yang Telah Ditambahkan:</h3>
    <ul style="color: #475569;">
        <li><strong>Tanggal Pembelian:</strong> {{ $asset->purchase_date?->format('d F Y') ?? '-' }}</li>
        <li><strong>Tanggal Garansi:</strong> {{ $asset->warranty_end_date?->format('d F Y') ?? '-' }}</li>
        <li><strong>Harga Pembelian:</strong> Rp {{ number_format($asset->purchase_price ?? 0, 0, ',', '.') }}</li>
    </ul>
    
    <p style="margin: 20px 0; padding: 16px; background-color: #fef3c7; border-left: 4px solid #f59e0b; color: #92400e;">
        ℹ️ Anda dapat melanjutkan proses diagnosis seperti biasanya.
    </p>
    
    <div style="text-align: center; margin: 30px 0;">
        <a href="{{ route('tickets.show', $ticket->id) }}" 
           style="display: inline-block; background-color: #3b82f6; color: white; padding: 12px 24px; text-decoration: none; border-radius: 8px; font-weight: 500;">
            Lihat Ticket
        </a>
    </div>
    
    <hr style="border: none; border-top: 1px solid #e2e8f0; margin: 30px 0;">
    
    <p style="color: #64748b; font-size: 12px;">
        Terima kasih,<br>
        {{ config('app.name') }} - IT Ticketing System
    </p>
</div>
