<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="color-scheme" content="light">
    <meta name="supported-color-schemes" content="light">
    <title>Kode OTP Perubahan Kata Sandi</title>
</head>
<body style="margin:0;padding:0;background-color:#EEF4FB;font-family:'Segoe UI',Arial,Helvetica,sans-serif;color:#0F172A;">
    @php
        $barruLogoSrc = isset($message) && file_exists(public_path('images/logo-barru.png'))
            ? $message->embed(public_path('images/logo-barru.png'))
            : asset('images/logo-barru.png');
        $singgahLogoSrc = isset($message) && file_exists(public_path('images/logo-singgah-barru.png'))
            ? $message->embed(public_path('images/logo-singgah-barru.png'))
            : asset('images/logo-singgah-barru.png');
    @endphp

    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="background-color:#EEF4FB;padding:28px 14px;">
        <tr>
            <td align="center">
                <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="max-width:540px;background-color:#FFFFFF;border:1px solid #CBD5E1;border-radius:20px;overflow:hidden;box-shadow:0 10px 30px rgba(11,34,71,0.08);">
                    <!-- Header Navy dengan Logo Kabupaten Barru & Singgah di Barru -->
                    <tr>
                        <td style="background:linear-gradient(135deg,#030D1B 0%,#0B2247 60%,#071D3E 100%);background-color:#0B2247;padding:26px 24px;text-align:center;">
                            <table role="presentation" cellspacing="0" cellpadding="0" align="center" style="margin:0 auto 12px auto;">
                                <tr>
                                    <td style="padding:0 8px;vertical-align:middle;">
                                        <img src="{{ $barruLogoSrc }}" alt="Lambang Kabupaten Barru" height="46" style="height:46px;width:auto;display:block;border:0;">
                                    </td>
                                    <td style="width:1px;height:32px;background-color:rgba(255,255,255,0.25);"></td>
                                    <td style="padding:0 8px;vertical-align:middle;">
                                        <img src="{{ $singgahLogoSrc }}" alt="Singgah di Barru" height="38" style="height:38px;width:auto;display:block;border:0;">
                                    </td>
                                </tr>
                            </table>
                            <div style="font-size:10px;font-weight:700;letter-spacing:1.8px;color:#7DD3FC;text-transform:uppercase;">
                                Portal Pelayanan Digital
                            </div>
                            <div style="font-size:21px;font-weight:800;color:#FFFFFF;margin-top:4px;letter-spacing:-0.3px;">
                                Kecamatan Mallusetasi
                            </div>
                            <div style="font-size:11px;color:#CBD5E1;margin-top:3px;">
                                Kabupaten Barru, Sulawesi Selatan
                            </div>
                        </td>
                    </tr>

                    <!-- Isi Pesan -->
                    <tr>
                        <td style="padding:28px 26px;">
                            <p style="margin:0 0 12px 0;font-size:15px;line-height:1.6;color:#0F172A;">
                                Halo <strong>{{ $userName }}</strong>,
                            </p>
                            <p style="margin:0 0 22px 0;font-size:14px;line-height:1.65;color:#475569;">
                                Kami menerima permintaan <strong>perubahan kata sandi</strong> melalui halaman Pengaturan Akun Anda. Gunakan kode verifikasi (OTP) berikut untuk menyelesaikan perubahan kata sandi:
                            </p>

                            <!-- Kotak Kode OTP -->
                            <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="margin:0 0 16px 0;">
                                <tr>
                                    <td style="background-color:#F4F8FD;border:1.5px solid #BFDBFE;border-radius:16px;padding:22px 16px;text-align:center;">
                                        <div style="font-size:11px;font-weight:800;letter-spacing:1.4px;color:#1D4ED8;text-transform:uppercase;margin-bottom:10px;">
                                            Kode OTP Ubah Kata Sandi
                                        </div>
                                        <div id="otp-password-change-code" style="display:inline-block;background-color:#FFFFFF;border:1px solid #DBEAFE;border-radius:12px;padding:12px 24px;font-size:32px;font-weight:800;letter-spacing:8px;color:#0B2247;font-family:'Courier New',Courier,monospace;user-select:all;-webkit-user-select:all;-moz-user-select:all;">
                                            {{ $otp }}
                                        </div>
                                        <div style="font-size:11px;color:#64748B;margin-top:10px;">
                                            Ketuk atau tahan kode di atas untuk menyalin (Salin / Copy)
                                        </div>
                                    </td>
                                </tr>
                            </table>

                            <!-- Tombol Aksi ke Halaman Ubah Kata Sandi -->
                            <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="margin:0 0 22px 0;">
                                <tr>
                                    <td align="center">
                                        <a href="{{ route('account.password') }}#code={{ $otp }}" target="_blank" rel="noopener noreferrer" style="display:inline-block;background-color:#2563EB;color:#FFFFFF;font-size:13px;font-weight:700;text-decoration:none;padding:12px 24px;border-radius:12px;box-shadow:0 4px 12px rgba(37,99,235,0.25);">
                                            Salin &amp; Masukkan Kode OTP &rarr;
                                        </a>
                                    </td>
                                </tr>
                            </table>

                            <!-- Informasi Keamanan -->
                            <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="margin:0 0 14px 0;">
                                <tr>
                                    <td style="background-color:#FFFBEB;border:1px solid #FDE68A;border-radius:12px;padding:12px 14px;font-size:12px;line-height:1.6;color:#92400E;">
                                        Kode ini khusus untuk <strong>Ubah Kata Sandi</strong> di Pengaturan Akun dan berlaku selama <strong>10 menit</strong>. Jangan bagikan kode OTP ini kepada siapa pun.
                                    </td>
                                </tr>
                            </table>

                            <p style="margin:0;font-size:12px;line-height:1.6;color:#94A3B8;">
                                Jika Anda tidak merasa melakukan permintaan perubahan kata sandi, segera amankan akun Anda dan abaikan email ini.
                            </p>
                        </td>
                    </tr>

                    <!-- Footer -->
                    <tr>
                        <td style="background-color:#F8FAFC;border-top:1px solid #E2E8F0;padding:16px 24px;text-align:center;font-size:11px;line-height:1.5;color:#64748B;">
                            &copy; {{ date('Y') }} Pemerintah Kecamatan Mallusetasi &bull; Kabupaten Barru
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
