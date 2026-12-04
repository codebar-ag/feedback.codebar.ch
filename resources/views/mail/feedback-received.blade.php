<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>New feedback for {{ $project }}</title>
</head>
<body style="margin:0;padding:24px;background:#f4f4f5;font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,Helvetica,Arial,sans-serif;color:#18181b;">
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="max-width:600px;margin:0 auto;background:#ffffff;border-radius:8px;">
        <tr>
            <td style="padding:24px;">
                <p style="margin:0 0 4px;font-size:13px;color:#52525b;">New feedback for</p>
                <h1 style="margin:0 0 20px;font-size:20px;line-height:1.3;">{{ $project }}</h1>

                <p style="margin:0 0 20px;padding:16px;background:#f4f4f5;border-radius:6px;font-size:15px;line-height:1.5;white-space:pre-wrap;">{{ $entry->message }}</p>

                <p style="margin:0 0 24px;">
                    <a href="{{ $link }}" style="display:inline-block;padding:10px 18px;background:#18181b;color:#ffffff;border-radius:6px;font-size:15px;text-decoration:none;">Open feedback</a>
                </p>

                <table role="presentation" cellpadding="0" cellspacing="0" style="font-size:14px;line-height:1.5;">
                    <tr>
                        <td style="padding:2px 16px 2px 0;color:#52525b;vertical-align:top;">From</td>
                        <td style="padding:2px 0;">{{ $entry->name !== null ? $entry->name.', ' : '' }}{{ $entry->email }}</td>
                    </tr>
                    <tr>
                        <td style="padding:2px 16px 2px 0;color:#52525b;vertical-align:top;">Page</td>
                        <td style="padding:2px 0;word-break:break-all;">{{ $entry->page_url }}</td>
                    </tr>
                    <tr>
                        <td style="padding:2px 16px 2px 0;color:#52525b;vertical-align:top;">Sent</td>
                        <td style="padding:2px 0;">{{ $entry->created_at->utc()->format('Y-m-d H:i') }} UTC</td>
                    </tr>
                </table>

                <p style="margin:24px 0 0;font-size:13px;line-height:1.5;color:#52525b;">
                    The link shows the screenshot and the technical details and can mark the feedback as completed.
                    It works without a login until {{ $linkExpiresAt->utc()->format('Y-m-d') }}, so forward it only to people who should see the feedback.
                    Reply to this mail to answer the sender.
                </p>
            </td>
        </tr>
    </table>
</body>
</html>
