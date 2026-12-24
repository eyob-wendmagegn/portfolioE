<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Password Reset OTP</title>
</head>
<body style="margin:0;padding:0;background-color:#080d1a;font-family:system-ui,-apple-system,Segoe UI,Roboto,sans-serif;color:#f8fafc;">
  <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="padding:32px 16px;">
    <tr>
      <td align="center">
        <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="max-width:520px;background-color:#0f172a;border:1px solid #1e293b;border-radius:20px;overflow:hidden;">
          <tr>
            <td style="padding:28px 32px;background:linear-gradient(135deg,#2563eb,#4f46e5);text-align:center;">
              <div style="font-size:20px;font-weight:800;color:#ffffff;letter-spacing:-0.02em;">Eyob.dev Admin CMS</div>
              <div style="font-size:12px;color:#dbeafe;margin-top:4px;">Password Reset Verification</div>
            </td>
          </tr>
          <tr>
            <td style="padding:32px;">
              <p style="margin:0 0 12px;font-size:15px;color:#e2e8f0;">Hi {{ $name }},</p>
              <p style="margin:0 0 24px;font-size:14px;line-height:1.6;color:#94a3b8;">
                We received a request to reset your admin password. Use the 6-digit one-time passcode (OTP) below to verify your identity and set a new password:
              </p>

              <div style="background-color:#080d1a;border:1px solid #334155;border-radius:14px;padding:20px;text-align:center;margin:0 0 24px;">
                <div style="font-size:34px;font-weight:800;letter-spacing:10px;color:#60a5fa;font-family:ui-monospace,SFMono-Regular,Menlo,monospace;">
                  {{ $otp }}
                </div>
                <div style="font-size:12px;color:#64748b;margin-top:8px;">
                  Expires in {{ $expiresMinutes }} minutes
                </div>
              </div>

              <p style="margin:0;font-size:12px;line-height:1.6;color:#64748b;">
                If you did not request a password reset, you can safely ignore this email — your password has not been changed.
              </p>
            </td>
          </tr>
          <tr>
            <td style="padding:16px 32px;background-color:#0b1120;border-top:1px solid #1e293b;text-align:center;font-size:11px;color:#475569;">
              Eyob.dev Portfolio CMS Security Notice
            </td>
          </tr>
        </table>
      </td>
    </tr>
  </table>
</body>
</html>
