<x-emails.layout :subject="'Item Returned - Needs Final Check: ' . $ticket->ticket_number">
    <h2 style="margin:0 0 16px; color:#1e293b; font-size:18px;">Item Returned from Vendor</h2>
    <p style="color:#475569; font-size:14px; line-height:1.6;">
        An item has been returned from the vendor and is ready for final IT inspection and testing.
    </p>

    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background-color:#ecfdf5; border:1px solid #86efac; border-radius:8px; margin:20px 0;">
        <tr><td style="padding:16px;">
            <p style="margin:0 0 8px; font-size:13px; color:#15803d;">Ticket Number</p>
            <p style="margin:0 0 16px; font-size:15px; font-weight:600; color:#1e293b;">{{ $ticket->ticket_number }}</p>

            <p style="margin:0 0 8px; font-size:13px; color:#15803d;">Asset</p>
            <p style="margin:0 0 16px; font-size:15px; color:#1e293b;">{{ $ticket->asset->asset_name ?? '-' }}</p>

            <p style="margin:0 0 8px; font-size:13px; color:#15803d;">Requester</p>
            <p style="margin:0 0 16px; font-size:15px; color:#1e293b;">{{ $ticket->user->name }} ({{ $ticket->user->department }})</p>

            <p style="margin:0 0 8px; font-size:13px; color:#15803d;">Vendor Work Summary</p>
            <p style="margin:0; font-size:15px; color:#1e293b;">
                @if ($ticket->vendorProcess && $ticket->vendorProcess->work_summary)
                    {{ $ticket->vendorProcess->work_summary }}
                @else
                    <span style="color:#64748b; font-style:italic;">No summary provided</span>
                @endif
            </p>
        </td></tr>
    </table>

    <p style="color:#475569; font-size:14px; line-height:1.6; margin:16px 0;">
        <strong>Next Steps:</strong> Please perform final testing and quality check. Once verified, mark the ticket as completed.
    </p>

    <a href="{{ route('tickets.show', $ticket) }}" style="display:inline-block; background-color:#2563eb; color:#ffffff; text-decoration:none; padding:10px 20px; border-radius:8px; font-size:14px; font-weight:600;">
        Inspect & Complete Ticket
    </a>
</x-emails.layout>