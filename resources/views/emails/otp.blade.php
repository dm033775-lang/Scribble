<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Your OTP Code</title>
</head>
<body style="font-family: Arial, sans-serif; max-width:600px; margin:auto;">
    <div style="padding:20px; background:#f7f7f7; border-radius:8px;">
        <h2 style="margin-top:0;">Password Reset OTP</h2>

        <p>Hello sir Jules,</p>
        <p>Moreno has requested to send you an OTP. Use the code below:</p>

        <div style="background:#0d6efd; color:white; font-size:28px; font-weight:bold; text-align:center; padding:12px; border-radius:6px; letter-spacing:6px;">
            {{ $otp }}
        </div>

        <p style="margin-top:12px;">This OTP will expire in <strong>10 minutes</strong>.</p>

        <p style="color:#6c757d; font-size:13px;">If you did not request this, ignore this email.</p>
    </div>
</body>
</html>
