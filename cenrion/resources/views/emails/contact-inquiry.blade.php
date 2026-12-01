<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>New Contact Inquiry</title>
</head>
<body style="font-family: Arial, Helvetica, sans-serif; background-color: #f5f8fc; color: #062538; margin: 0; padding: 24px;">
    <div style="max-width: 620px; margin: 0 auto; background: #ffffff; border: 1px solid #e2eaf4; border-radius: 12px; overflow: hidden;">
        <div style="background: #062538; padding: 20px 24px; color: #ffffff;">
            <h1 style="margin: 0; font-size: 20px;">New Talk to Us Inquiry</h1>
            <p style="margin: 6px 0 0; font-size: 13px; color: #67e8f9;">Submitted via Cenrion Contact Page</p>
        </div>

        <div style="padding: 24px;">
            <table style="width: 100%; border-collapse: collapse; font-size: 14px;">
                <tr>
                    <td style="padding: 8px 0; color: #5a7184; width: 150px; vertical-align: top;"><strong>Full Name:</strong></td>
                    <td style="padding: 8px 0; color: #062538;">{{ $inquiry['name'] }}</td>
                </tr>
                <tr>
                    <td style="padding: 8px 0; color: #5a7184; vertical-align: top;"><strong>Work Email:</strong></td>
                    <td style="padding: 8px 0; color: #062538;">
                        <a href="mailto:{{ $inquiry['email'] }}" style="color: #0891b2;">{{ $inquiry['email'] }}</a>
                    </td>
                </tr>
                <tr>
                    <td style="padding: 8px 0; color: #5a7184; vertical-align: top;"><strong>Company:</strong></td>
                    <td style="padding: 8px 0; color: #062538;">{{ $inquiry['company'] }}</td>
                </tr>
                <tr>
                    <td style="padding: 8px 0; color: #5a7184; vertical-align: top;"><strong>Phone:</strong></td>
                    <td style="padding: 8px 0; color: #062538;">{{ !empty($inquiry['phone']) ? $inquiry['phone'] : 'Not provided' }}</td>
                </tr>
                <tr>
                    <td style="padding: 8px 0; color: #5a7184; vertical-align: top;"><strong>Categories:</strong></td>
                    <td style="padding: 8px 0; color: #062538;">{{ implode(', ', $inquiry['category'] ?? []) }}</td>
                </tr>
            </table>

            <div style="margin-top: 20px; padding: 16px; background: #f8fafc; border: 1px solid #e2eaf4; border-radius: 8px;">
                <p style="margin: 0 0 8px; font-size: 12px; text-transform: uppercase; letter-spacing: 0.06em; color: #5a7184;"><strong>Project Scope / Message</strong></p>
                <p style="margin: 0; font-size: 14px; line-height: 1.6; white-space: pre-line; color: #062538;">{{ $inquiry['scope'] }}</p>
            </div>

            <p style="margin: 20px 0 0; font-size: 12px; color: #94a3b8;">
                Submitted at {{ $inquiry['submitted_at'] ?? now()->toDateTimeString() }}
            </p>
        </div>
    </div>
</body>
</html>
