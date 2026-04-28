<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>verify your email</title>
</head>
<body style="margin:0;padding:0;background:#0f1115;font-family:Inter,system-ui,-apple-system,Segoe UI,sans-serif;color:#e8ecf2;">
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#0f1115;padding:40px 16px;">
        <tr>
            <td align="center">
                <table role="presentation" width="480" cellpadding="0" cellspacing="0" style="max-width:480px;background:#171a21;border:1px solid #262b36;border-radius:18px;padding:28px;">
                    <tr>
                        <td>
                            <h1 style="margin:0 0 8px;font-size:22px;letter-spacing:-0.01em;color:#e8ecf2;">verify your email</h1>
                            <p style="margin:0 0 20px;color:#8a93a6;font-size:14px;line-height:1.6;">
                                hi {{ $user->name }}, click the button below to confirm this address. the link works once and expires in 60 minutes.
                            </p>

                            <p style="margin:0 0 24px;">
                                <a href="{{ $url }}" style="display:inline-block;background:linear-gradient(135deg,#ffb347,#ff8a3d);color:#1a1a1a;padding:12px 22px;border-radius:12px;font-weight:700;text-decoration:none;font-size:15px;">
                                    confirm email
                                </a>
                            </p>

                            <p style="margin:0 0 8px;color:#8a93a6;font-size:12px;">
                                if the button does not work, paste this into your browser:
                            </p>
                            <p style="margin:0 0 20px;word-break:break-all;font-size:12px;color:#8a93a6;">
                                <a href="{{ $url }}" style="color:#ffb347;">{{ $url }}</a>
                            </p>

                            <p style="margin:0;color:#8a93a6;font-size:12px;line-height:1.5;">
                                did not sign up? you can ignore this email and nothing will happen.
                            </p>
                        </td>
                    </tr>
                </table>
                <p style="margin:16px 0 0;color:#8a93a6;font-size:11px;">auth.</p>
            </td>
        </tr>
    </table>
</body>
</html>
