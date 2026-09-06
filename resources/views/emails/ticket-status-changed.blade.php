<x-emails.layout :subject="'Ticket Update: ' . $ticket->ticket_number">
    <h2 style="margin:0 0 16px; color:#1e293b; font-size:18px;">Your Ticket Has Been Updated</h2>
    <p style="color:#475569; font-size:14px; line-height:1.6;">
        Hi {{ $ticket->user->name }}, there's an update on your ticket.
    </p>

    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background-color:#f8fafc; border-radius:8px; margin:20px 0;">
        <tr><td style="padding:16px;">
            <p style="margin:0 0 8px; font-size:13px; color:#64748b;">Ticket Number</p>
            <p style="margin:0 0 16px; font-size:15px; font-weight:600; color:#1e293b;">{{ $ticket->ticket_number }}</p>

            <p style="margin:0 0 8px; font-size:13px; color:#64748b;">New Status</p>
            <p style="margin:0; font-size:15px; font-weight:600; color:#2563eb; text-transform:capitalize;">{{ str_replace('_', ' ', $ticket->status) }}</p>
        </td></tr>
    </table>

    <a href="{{ route('tickets.show', $ticket) }}" style="display:inline-block; background-color:#2563eb; color:#ffffff; text-decoration:none; padding:10px 20px; border-radius:8px; font-size:14px; font-weight:600;">
        View Ticket
    </a>
</x-emails.layout>
