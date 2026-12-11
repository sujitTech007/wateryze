<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>
        {{ $purpose === 'signup' ? 'Verify your email' : ($purpose === 'password_reset' ? 'Password reset code' : 'Your sign-in code') }}
    </title>
</head>
<body style="margin:0;background:#f3f6fa;color:#233044;font-family:Arial,Helvetica,sans-serif;">
    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="padding:32px 12px;background:#f3f6fa;">
        <tr><td align="center">
            <table role="presentation" width="600" cellspacing="0" cellpadding="0" style="max-width:600px;background:#fff;border-radius:12px;overflow:hidden;">
                <tr>
                    <td style="padding:30px 36px;background:#073b66;color:#fff;">
                        <div style="font-size:13px;font-weight:bold;letter-spacing:1.5px;">WATERYZE</div>
                        <h1 style="margin:18px 0 6px;font-size:26px;">
                            {{ $purpose === 'signup' ? 'Verify your email address' : ($purpose === 'password_reset' ? 'Reset your password' : 'Your sign-in code') }}
                        </h1>
                    </td>
                </tr>
                <tr>
                    <td style="padding:32px 36px;">
                        <p style="margin:0 0 16px;line-height:1.6;">Hello {{ $name }},</p>
                        <p style="margin:0 0 20px;line-height:1.6;">
                            {{ $purpose === 'signup' ? 'Use this code to verify your email and finish creating your Wateryze account.' : ($purpose === 'password_reset' ? 'Use this code to verify your email before changing your Wateryze password.' : 'Use this code to finish signing in to your Wateryze account.') }}
                        </p>
                        <p style="margin:24px 0;text-align:center;">
                            <span style="display:inline-block;padding:14px 28px;border-radius:8px;background:#f1f6fb;color:#073b66;font-size:32px;font-weight:bold;letter-spacing:10px;">{{ $code }}</span>
                        </p>
                        <p style="margin:0 0 12px;line-height:1.6;">This code expires in 10 minutes and can be used once. For your security, do not share it with anyone.</p>
                        <p style="margin:0;line-height:1.6;">If you did not request this code, you can safely ignore this email.</p>
                    </td>
                </tr>
                <tr><td style="padding:18px 36px;background:#f8fafc;color:#718096;font-size:12px;">Wateryze account security code</td></tr>
            </table>
        </td></tr>
    </table>
</body>
</html>
