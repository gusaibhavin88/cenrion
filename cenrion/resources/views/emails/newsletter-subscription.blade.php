<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>New Newsletter Subscription</title>
</head>
<body style="font-family: Arial, Helvetica, sans-serif; background-color: #f5f8fc; color: #062538; margin: 0; padding: 24px;">
    <div style="max-width: 560px; margin: 0 auto; background: #ffffff; border: 1px solid #e2eaf4; border-radius: 12px; overflow: hidden;">
        <div style="background: #062538; padding: 20px 24px; color: #ffffff;">
            <h1 style="margin: 0; font-size: 18px;">New Cenrion Insights Subscriber</h1>
        </div>
        <div style="padding: 24px; font-size: 14px; line-height: 1.6;">
            <p style="margin: 0 0 12px;">A visitor subscribed to Cenrion Insights updates:</p>
            <p style="margin: 0 0 12px;">
                <strong>Email:</strong>
                <a href="mailto:{{ $subscriberEmail }}" style="color: #0891b2;">{{ $subscriberEmail }}</a>
            </p>
            <p style="margin: 0; font-size: 12px; color: #94a3b8;">
                Subscribed at {{ $subscribedAt }}
            </p>
        </div>
    </div>
</body>
</html>
