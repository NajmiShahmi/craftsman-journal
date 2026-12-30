<!DOCTYPE html>
<html lang="en">
<head><meta charset="utf-8"><title>Reset your AESSS password</title></head>
<body style="font-family: Arial, sans-serif; color: #24324a; line-height: 1.6;">
    <div style="max-width: 560px; margin: 24px auto; padding: 24px; border: 1px solid #dce5ef; border-radius: 12px;">
        <h1 style="font-size: 24px;">Reset your AESSS password</h1>
        <p>We received a request to reset your password. Use the link below to choose a new password.</p>
        <p><a href="{{ $resetUrl }}" style="display: inline-block; padding: 12px 20px; background: #315ea8; color: #ffffff; border-radius: 8px; text-decoration: none;">Reset password</a></p>
        <p>This link expires in 60 minutes and can be used once.</p>
        <p>If the button does not work, copy this link into your browser.</p>
        <p style="overflow-wrap: anywhere;"><a href="{{ $resetUrl }}">{{ $resetUrl }}</a></p>
        <p>If you did not request a reset, you can ignore this email.</p>
    </div>
</body>
</html>
