<x-emails.layout :subject="'New Ticket: ' . $ticket->ticket_number">
    <h2 style="margin:0 0 16px; color:#1e293b; font-size:18px;">New Ticket Submitted</h2>
    <p style="color:#475569; font-size:14px; line-height:1.6;">
        A new ticket has been submitted and needs IT attention.
    </p>

    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background-color:#f8fafc; border-radius:8px; margin:20px 0;">
        <tr><td style="padding:16px;">
            <p style="margin:0 0 8px; font-size:13px; color:#64748b;">Ticket Number</p>
            <p style="margin:0 0 16px; font-size:15px; font-weight:600; color:#1e293b;">{{ $ticket->ticket_number }}</p>

            <p style="margin:0 0 8px; font-size:13px; color:#64748b;">Requester</p>
            <p style="margin:0 0 16px; font-size:15px; color:#1e293b;">{{ $ticket->user->name }} ({{ $ticket->user->department }})</p>

            <p style="margin:0 0 8px; font-size:13px; color:#64748b;">Title</p>
            <p style="margin:0 0 16px; font-size:15px; color:#1e293b;">{{ $ticket->title }}</p>

            <p style="margin:0 0 8px; font-size:13px; color:#64748b;">Priority</p>
            <p style="margin:0; font-size:15px; color:#1e293b; text-transform:capitalize;">
                @if ($ticket->status === 'open')
                    <span style="color:#64748b; font-style:italic;">To be determined by IT</span>
                @else
                    {{ $ticket->priority }}
                @endif
            </p>
        </td></tr>
    </table>

    <a href="{{ route('tickets.show', $ticket) }}" style="display:inline-block; background-color:#2563eb; color:#ffffff; text-decoration:none; padding:10px 20px; border-radius:8px; font-size:14px; font-weight:600;">
        View Ticket
    </a>
</x-emails.layout>
