<!DOCTYPE html>
<html>
<body style="font-family: system-ui, sans-serif; color: #222; max-width: 520px; margin: 24px auto;">
    <h2 style="margin: 0 0 12px;">reset your password</h2>
    <p>someone (hopefully you) asked to reset the password on your account.</p>
    <p>click the link below to pick a new one. it expires in {{ $minutes }} minutes.</p>

    <p style="margin: 20px 0;">
        <a href="{{ $resetUrl }}" style="background:#111; color:#fff; padding:10px 16px; border-radius:6px; text-decoration:none;">
            reset password
        </a>
    </p>

    <p style="font-size: 13px; color: #666;">
        if the button does not work, paste this into your browser:<br>
        <span style="word-break: break-all;">{{ $resetUrl }}</span>
    </p>

    <p style="font-size: 13px; color: #666;">
        if you did not request this, ignore the email. nothing changes.
    </p>
</body>
</html>
