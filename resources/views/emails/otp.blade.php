<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>رمز التفعيل</title>
</head>
<body style="margin:0; padding:30px; background:#f4f7fb; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;">

<table role="presentation" style="width:100%; max-width:600px; margin:auto; background:#fff; border-radius:16px; box-shadow:0 6px 25px rgba(0,0,0,0.08); overflow:hidden;">
    <tr>
        <td style="padding:40px 30px; text-align:center;">

            <!-- Logo / App Name -->
            <h2 style="margin:0; font-size:22px; color:#016BD2; font-weight:700;">
                مرحباً بك في <span style="color:#222;">تطبيق أرقام</span>
            </h2>

            <p style="margin:15px 0 25px; font-size:16px; color:#555; line-height:1.6;">
                شكرًا لانضمامك إلينا  <br>
                لا تشارك هذا الرمز مع أي شخص.
            </p>

            <!-- OTP Code -->
            <div style="margin:30px auto;">
                    <span style="display:inline-block; background:#016BD2; color:#fff; font-size:30px; font-weight:600; padding:18px 45px; border-radius:14px; letter-spacing:6px; box-shadow:0 4px 12px rgba(1,107,210,0.3);">
                        {{ $otp }}
                    </span>
            </div>

            <!-- Expiry Info -->
            <p style="margin:25px 0 0; font-size:14px; color:#777; line-height:1.5;">
                ⏳ الرمز صالح لمدة
                <strong style="color:#016BD2;">5 دقائق</strong> فقط.
            </p>

            <hr style="margin:40px 0; border:none; border-top:1px solid #eee;">

            <p style="font-size:13px; color:#aaa; margin:0;">
                إذا لم تطلب هذا الرمز، يمكنك تجاهل هذه الرسالة بأمان.
            </p>
        </td>
    </tr>
</table>

</body>
</html>
