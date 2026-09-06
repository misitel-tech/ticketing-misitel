<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $subject ?? 'IT Helpdesk Notification' }}</title>
</head>
<body style="margin:0; padding:0; background-color:#f1f5f9; font-family: -apple-system, Segoe UI, Roboto, Helvetica, Arial, sans-serif;">
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background-color:#f1f5f9; padding: 32px 16px;">
        <tr>
            <td align="center">
                <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="max-width: 560px; background-color:#ffffff; border-radius: 12px; overflow:hidden; box-shadow: 0 1px 3px rgba(0,0,0,0.1);">

                    <tr>
                        <td style="background-color:#2563eb; padding: 24px 32px;">
                            <table role="presentation" cellpadding="0" cellspacing="0">
                                <tr>
                                    <td style="background-color:#ffffff; color:#2563eb; font-weight:bold; font-size:16px; width:36px; height:36px; text-align:center; vertical-align:middle; border-radius:8px;">IT</td>
                                    <td style="padding-left:12px; color:#ffffff; font-size:18px; font-weight:600;">Helpdesk</td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    <tr>
                        <td style="padding: 32px;">
                            {{ $slot }}
                        </td>
                    </tr>

                    <tr>
                        <td style="padding: 20px 32px; background-color:#f8fafc; border-top:1px solid #e2e8f0;">
                            <p style="margin:0; font-size:12px; color:#94a3b8;">
                                This is an automated notification from IT Helpdesk Ticketing. Please do not reply to this email.
                            </p>
                        </td>
                    </tr>

                </table>
            </td>
        </tr>
    </table>
</body>
</html>
