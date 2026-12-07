<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kode OTP Pengaturan Ulang Kata Sandi</title>
</head>
<body style="margin:0;padding:0;background-color:#F4F8FD;font-family:Arial,Helvetica,sans-serif;color:#0F172A;">
    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="padding:32px 16px;">
        <tr>
            <td align="center">
                <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="max-width:520px;background-color:#FFFFFF;border:1px solid #E2E8F0;border-radius:16px;overflow:hidden;">
                    <tr>
                        <td style="background-color:#0B2247;padding:24px 28px;text-align:center;">
                            <div style="font-size:11px;font-weight:700;letter-spacing:1.5px;color:#7DD3FC;text-transform:uppercase;">
                                Portal Pelayanan Digital
                            </div>
                            <div style="font-size:20px;font-weight:800;color:#FFFFFF;margin-top:4px;">
                                Kecamatan Mallusetasi
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:28px;">
                            <p style="margin:0 0 12px 0;font-size:14px;line-height:1.6;color:#334155;">
                                Halo <strong>{{ $userName }}</strong>,
                            </p>
                            <p style="margin:0 0 20px 0;font-size:14px;line-height:1.6;color:#475569;">
                                Kami menerima permintaan pengaturan ulang kata sandi untuk akun Anda. Gunakan kode verifikasi (OTP) berikut untuk melanjutkan proses:
                            </p>
                            <div style="background-color:#EEF4FB;border:1px solid #BFDBFE;border-radius:12px;padding:18px;text-align:center;margin:0 0 20px 0;">
                                <div style="font-size:11px;font-weight:700;letter-spacing:1px;color:#1D4ED8;text-transform:uppercase;margin-bottom:6px;">
                                    Kode OTP Verifikasi
                                </div>
                                <div style="font-size:32px;font-weight:800;letter-spacing:8px;color:#0B2247;font-family:monospace;">
                                    {{ $otp }}
                                </div>
                            </div>
                            <p style="margin:0 0 10px 0;font-size:12px;line-height:1.6;color:#64748B;">
                                Kode ini berlaku selama <strong>15 menit</strong>. Demi keamanan akun Anda, jangan bagikan kode OTP ini kepada siapa pun.
                            </p>
                            <p style="margin:0;font-size:12px;line-height:1.6;color:#94A3B8;">
                                Jika Anda tidak merasa melakukan permintaan ini, abaikan email ini.
                            </p>
                        </td>
                    </tr>
                    <tr>
                        <td style="background-color:#F8FAFC;border-top:1px solid #E2E8F0;padding:16px 28px;text-align:center;font-size:11px;color:#64748B;">
                            Pemerintah Kecamatan Mallusetasi &bull; Kabupaten Barru
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
