<x-emails.layout :subject="'Ticket Needs Procurement: ' . $ticket->ticket_number">
    <h2 style="margin:0 0 16px; color:#1e293b; font-size:18px;">Ticket Forwarded to Procurement</h2>
    <p style="color:#475569; font-size:14px; line-height:1.6;">
        IT has determined this ticket needs vendor handling. Please review and send it to a vendor.
    </p>

    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background-color:#fff7ed; border:1px solid #fed7aa; border-radius:8px; margin:20px 0;">
        <tr><td style="padding:16px;">
            <p style="margin:0 0 8px; font-size:13px; color:#9a3412;">Ticket Number</p>
            <p style="margin:0 0 16px; font-size:15px; font-weight:600; color:#1e293b;">{{ $ticket->ticket_number }}</p>

            <p style="margin:0 0 8px; font-size:13px; color:#9a3412;">Asset</p>
            <p style="margin:0 0 16px; font-size:15px; color:#1e293b;">{{ $ticket->asset->asset_name ?? '-' }}</p>

            <p style="margin:0 0 8px; font-size:13px; color:#9a3412;">IT Diagnosis</p>
            <p style="margin:0; font-size:15px; color:#1e293b;">{{ $ticket->diagnosis ?? '-' }}</p>
        </td></tr>
    </table>

    <a href="{{ route('tickets.show', $ticket) }}" style="display:inline-block; background-color:#2563eb; color:#ffffff; text-decoration:none; padding:10px 20px; border-radius:8px; font-size:14px; font-weight:600;">
        Process Vendor Request
    </a>
</x-emails.layout>
