<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kode OTP Reset Password - Compro FastLog</title>
</head>
<body style="margin:0;padding:0;background-color:#f1f5f9;font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,Helvetica,Arial,sans-serif;color:#1e293b;">
    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="background-color:#f1f5f9;padding:32px 16px;">
        <tr>
            <td align="center">
                <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="max-width:520px;background-color:#ffffff;border-radius:16px;overflow:hidden;box-shadow:0 4px 20px rgba(5,43,53,0.08);border:1px solid #e2e8f0;">
                    <tr>
                        <td style="height:5px;background-color:#FF7A3D;font-size:0;line-height:0;">&nbsp;</td>
                    </tr>
                    <tr>
                        <td style="background-color:#052B35;padding:28px 32px;text-align:center;">
                            <div style="font-size:22px;font-weight:800;color:#ffffff;letter-spacing:0.4px;">
                                Compro <span style="color:#FF7A3D;">FastLog</span>
                            </div>
                            <div style="font-size:12px;color:#cbd5e1;margin-top:4px;">
                                Compro Fastlog
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:32px;">
                            <h1 style="margin:0 0 12px 0;font-size:20px;font-weight:700;color:#052B35;">
                                Reset Password Akun Anda
                            </h1>
                            <p style="margin:0 0 24px 0;font-size:14px;line-height:1.6;color:#475569;">
                                Halo{{ !empty($userName) ? ' ' . $userName : '' }}, kami menerima permintaan untuk mengatur ulang password akun Anda. Gunakan kode OTP 6 digit di bawah ini untuk melanjutkan:
                            </p>

                            <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="margin:0 0 24px 0;">
                                <tr>
                                    <td align="center" style="background-color:#f8fafc;border:2px dashed #cbd5e1;border-radius:14px;padding:22px 16px;">
                                        <div style="font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:1.4px;color:#64748b;margin-bottom:10px;">
                                            Kode OTP Verifikasi
                                        </div>
                                        <div style="display:inline-block;background-color:#ffffff;border:1px solid #e2e8f0;border-radius:10px;padding:12px 24px;font-family:'Courier New',Courier,monospace;font-size:32px;font-weight:800;letter-spacing:8px;color:#052B35;user-select:all;-webkit-user-select:all;-moz-user-select:all;cursor:pointer;">{{ $otp }}</div>
                                        <div style="font-size:12px;color:#64748b;margin-top:10px;">
                                            Berlaku selama <strong>10 menit</strong>
                                        </div>
                                    </td>
                                </tr>
                            </table>

                            <div style="text-align:center;margin:0 0 24px 0;">
                                <a href="{{ $resetUrl }}" style="display:inline-block;background-color:#FF7A3D;color:#ffffff;text-decoration:none;font-size:13px;font-weight:700;padding:13px 28px;border-radius:10px;box-shadow:0 4px 10px rgba(255,122,61,0.28);">
                                    Lanjut Reset Password
                                </a>
                            </div>

                            <div style="background-color:#fff7ed;border-left:4px solid #FF7A3D;border-radius:6px;padding:12px 14px;font-size:12px;line-height:1.5;color:#9a3412;">
                                <strong>Penting:</strong> Jangan bagikan kode OTP ini kepada siapa pun. Jika Anda tidak meminta reset password, abaikan email ini.
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td style="background-color:#f8fafc;padding:18px 32px;text-align:center;border-top:1px solid #e2e8f0;">
                            <div style="font-size:11px;color:#94a3b8;">
                                &copy; {{ date('Y') }} Compro FastLog. Email ini dikirim secara otomatis.
                            </div>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
