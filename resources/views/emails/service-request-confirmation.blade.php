<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>We received your Wateryze request</title>
</head>
<body style="margin:0;background:#f3f6fa;color:#233044;font-family:Arial,Helvetica,sans-serif;">
    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="padding:32px 12px;background:#f3f6fa;">
        <tr><td align="center">
            <table role="presentation" width="600" cellspacing="0" cellpadding="0" style="max-width:600px;background:#fff;border-radius:12px;overflow:hidden;">
                <tr>
                    <td style="padding:30px 36px;background:#073b66;color:#fff;">
                        <div style="font-size:13px;font-weight:bold;letter-spacing:1.5px;">WATERYZE</div>
                        <h1 style="margin:18px 0 6px;font-size:26px;">Thanks for reaching out, {{ $serviceRequest->name }}!</h1>
                        <p style="margin:0;color:#d9e8f5;">We have received your service request.</p>
                    </td>
                </tr>
                <tr>
                    <td style="padding:32px 36px;">
                        <p style="margin:0 0 16px;line-height:1.6;">Thank you for your interest in Wateryze. Our team will review your request and contact you using the details below.</p>
                        <h2 style="margin:24px 0 12px;font-size:17px;">Your request details</h2>
                        <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="border-collapse:collapse;font-size:14px;">
                            <tr><td style="padding:9px 0;border-bottom:1px solid #e8edf3;">Business</td><td align="right" style="padding:9px 0;border-bottom:1px solid #e8edf3;">{{ $serviceRequest->business_name }}</td></tr>
                            <tr><td style="padding:9px 0;border-bottom:1px solid #e8edf3;">Service</td><td align="right" style="padding:9px 0;border-bottom:1px solid #e8edf3;">{{ \Illuminate\Support\Str::headline($serviceRequest->service_interest) }}</td></tr>
                            <tr><td style="padding:9px 0;border-bottom:1px solid #e8edf3;">Request type</td><td align="right" style="padding:9px 0;border-bottom:1px solid #e8edf3;">{{ \Illuminate\Support\Str::headline($serviceRequest->request_type) }}</td></tr>
                            <tr><td style="padding:9px 0;border-bottom:1px solid #e8edf3;">Email</td><td align="right" style="padding:9px 0;border-bottom:1px solid #e8edf3;">{{ $serviceRequest->email }}</td></tr>
                            <tr><td style="padding:9px 0;border-bottom:1px solid #e8edf3;">Phone</td><td align="right" style="padding:9px 0;border-bottom:1px solid #e8edf3;">{{ $serviceRequest->phone }}</td></tr>
                            <tr><td style="padding:9px 0;border-bottom:1px solid #e8edf3;">Location</td><td align="right" style="padding:9px 0;border-bottom:1px solid #e8edf3;">{{ $serviceRequest->location }}</td></tr>
                        </table>
                        <h2 style="margin:24px 0 10px;font-size:17px;">Your message</h2>
                        <p style="margin:0;line-height:1.6;white-space:pre-line;">{{ $serviceRequest->message }}</p>
                        <p style="margin:26px 0 0;line-height:1.6;">Questions? Contact us at <a href="mailto:info@wateryze.com" style="color:#0876b9;">info@wateryze.com</a>.</p>
                        <p style="margin:22px 0 0;line-height:1.6;">Warm regards,<br><strong>The Wateryze Team</strong></p>
                    </td>
                </tr>
                <tr><td style="padding:18px 36px;background:#f8fafc;color:#718096;font-size:12px;">This confirmation was sent to {{ $serviceRequest->email }} because a service request was submitted on wateryze.com.</td></tr>
            </table>
        </td></tr>
    </table>
</body>
</html>
