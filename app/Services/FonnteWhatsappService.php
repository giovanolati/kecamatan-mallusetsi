<?php

namespace App\Services;

use App\Models\Complaint;
use App\Models\LetterRequest;
use App\Models\Masyarakat;
use App\Models\User;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class FonnteWhatsappService
{
    protected string $token;
    protected string $apiUrl;

    public function __construct()
    {
        $this->token = (string) config('services.fonnte.token', '');
        $this->apiUrl = (string) config('services.fonnte.url', 'https://api.fonnte.com/send');
    }

    /**
     * Kirim pesan WhatsApp via cURL Fonnte API
     *
     * @param string $target Nomor tujuan WhatsApp
     * @param string $message Pesan teks (mendukung format bold/italic WhatsApp)
     * @param string|null $url Tautan file/dokumen (opsional)
     * @param string|null $filename Nama file yang dikirimkan (opsional)
     * @return array
     */
    public function send(string $target, string $message, ?string $url = null, ?string $filename = null): array
    {
        $cleanTarget = $this->normalizePhone($target);

        if (empty($cleanTarget)) {
            Log::warning("[Fonnte WA] Gagal mengirim: Nomor telepon kosong atau tidak valid ({$target}).");
            return [
                'status' => false,
                'message' => 'Nomor telepon tujuan tidak valid.',
            ];
        }

        // Jika dalam testing environment dan live testing tidak diaktifkan, simulasikan pengiriman
        if (app()->environment('testing') && !config('services.fonnte.force_live_in_testing', false)) {
            Log::info("[Fonnte WA Simulated] Target: {$cleanTarget} | Message: " . Str::limit(str_replace("\n", " ", $message), 90));
            return [
                'status' => true,
                'simulated' => true,
                'target' => $cleanTarget,
                'message' => $message,
            ];
        }

        $postFields = [
            'target' => $cleanTarget,
            'message' => $message,
            'countryCode' => '62',
            'delay' => '1',
        ];

        if (!empty($url)) {
            $postFields['url'] = $url;
        }

        if (!empty($filename)) {
            $postFields['filename'] = $filename;
        }

        // Jika ekstensi cURL diblokir oleh sistem atau tidak tersedia, gunakan fallback Http Client Laravel
        if (!function_exists('curl_init')) {
            try {
                $httpResponse = Http::asForm()
                    ->timeout(20)
                    ->withHeaders([
                        'Authorization' => $this->token,
                    ])
                    ->post($this->apiUrl, $postFields);

                if ($httpResponse->successful()) {
                    Log::info("[Fonnte WA Success (HTTP Fallback)] Target: {$cleanTarget} | HTTP: {$httpResponse->status()} | Response: {$httpResponse->body()}");
                    return [
                        'status' => true,
                        'http_code' => $httpResponse->status(),
                        'response' => $httpResponse->json() ?? $httpResponse->body(),
                    ];
                }

                $errBody = $httpResponse->body();
                Log::error("[Fonnte WA Error (HTTP Fallback)] {$errBody} | Target: {$cleanTarget}");
                return [
                    'status' => false,
                    'error' => $errBody,
                ];
            } catch (\Throwable $e) {
                Log::error("[Fonnte WA Exception (HTTP Fallback)] {$e->getMessage()} | Target: {$cleanTarget}");
                return [
                    'status' => false,
                    'error' => $e->getMessage(),
                ];
            }
        }

        $curl = curl_init();

        curl_setopt_array($curl, [
            CURLOPT_URL => $this->apiUrl,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 20,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'POST',
            CURLOPT_POSTFIELDS => $postFields,
            CURLOPT_HTTPHEADER => [
                'Authorization: ' . $this->token,
            ],
        ]);

        $response = curl_exec($curl);
        $errorMsg = null;

        if (curl_errno($curl)) {
            $errorMsg = curl_error($curl);
        }

        $httpCode = curl_getinfo($curl, CURLINFO_HTTP_CODE);
        curl_close($curl);

        if ($errorMsg) {
            Log::error("[Fonnte WA Error] {$errorMsg} | Target: {$cleanTarget}");
            return [
                'status' => false,
                'error' => $errorMsg,
            ];
        }

        $decoded = json_decode((string) $response, true);
        Log::info("[Fonnte WA Success] Target: {$cleanTarget} | HTTP: {$httpCode} | Response: {$response}");

        return [
            'status' => true,
            'http_code' => $httpCode,
            'response' => $decoded ?? $response,
        ];
    }

    /**
     * 1. Notifikasi Pengajuan Surat Baru Diterima
     */
    public function sendLetterSubmitted(LetterRequest $letter): bool
    {
        if (! $this->shouldBypassWhatsappPreferenceForLetter($letter) && ! $this->isUserWhatsappEnabled($letter->user_id)) {
            return false;
        }

        $phone = $letter->phone_number;
        if (empty($phone) || $phone === '-') {
            $phone = $letter->user?->no_wa;
        }

        if (empty($phone)) {
            return false;
        }

        $applicant = $letter->applicant_name ?: ($letter->user?->nama ?: 'Warga');
        $serviceName = $this->getServiceName($letter->service_type);
        $villageName = $letter->village?->name ?? ($letter->user?->desa_kelurahan ?? 'Kecamatan Mallusetasi');
        $trackingCode = $letter->tracking_code;
        $date = $letter->created_at ? $letter->created_at->translatedFormat('d F Y, H:i') : now()->translatedFormat('d F Y, H:i');
        $trackUrl = url('/layanan/lacak?code=' . urlencode($trackingCode));

        $message = "🏛️ *PEMERINTAH KECAMATAN MALLUSETASI*\n"
            . "*KABUPATEN BARRU, SULAWESI SELATAN*\n"
            . "━━━━━━━━━━━━━━━━━━━━━━━━━━━\n\n"
            . "Halo Bapak/Ibu *{$applicant}*,\n\n"
            . "Permohonan layanan surat digital Anda telah *BERHASIL DITERIMA* oleh sistem pelayanan Kecamatan Mallusetasi.\n\n"
            . "📋 *Rincian Pengajuan:*\n"
            . "```Kode Tracking: {$trackingCode}```\n"
            . "• *Jenis Layanan:* {$serviceName}\n"
            . "• *NIK Pemohon:* " . ($letter->nik ?? '-') . "\n"
            . "• *Wilayah:* {$villageName}\n"
            . "• *Waktu Pengajuan:* {$date} WITA\n"
            . "• *Status Awal:* ⏳ *Menunggu Verifikasi Petugas*\n\n"
            . "🔍 Anda dapat memantau progres permohonan surat secara berkala melalui tautan resmi:\n"
            . "{$trackUrl}\n\n"
            . "Petugas kami akan segera memverifikasi kelengkapan berkas Anda. Terima kasih telah menggunakan layanan digital Kecamatan Mallusetasi.\n\n"
            . "_Pesan otomatis • Sistem Pelayanan Digital Kecamatan Mallusetasi_";

        $res = $this->send($phone, $message);
        return $res['status'] ?? false;
    }

    /**
     * 2. Notifikasi Pembaruan Status Surat (processing, rejected, completed)
     */
    protected function isUserWhatsappEnabled(string|int|null $userId): bool
    {
        if (empty($userId)) {
            return true;
        }

        return (bool) \Illuminate\Support\Facades\Cache::get("notif_channel_wa_{$userId}", true);
    }

    protected function shouldBypassWhatsappPreferenceForLetter(LetterRequest $letter): bool
    {
        $normalize = function (?string $phone): string {
            $digits = preg_replace('/[^0-9]/', '', (string) $phone) ?? '';
            if (str_starts_with($digits, '62')) {
                $digits = '0' . substr($digits, 2);
            }
            return $digits;
        };

        $letterPhone = $normalize($letter->phone_number);
        $profilePhone = $normalize($letter->user?->no_wa);

        if ($letterPhone !== '' && $profilePhone !== '' && $letterPhone !== $profilePhone) {
            return true;
        }

        return (bool) ($letter->form_data['whatsapp_override'] ?? false);
    }

    public function sendLetterStatusUpdated(LetterRequest $letter, string $newStatus, ?string $adminNotes = null): bool
    {
        if (! $this->shouldBypassWhatsappPreferenceForLetter($letter) && ! $this->isUserWhatsappEnabled($letter->user_id)) {
            return false;
        }
        $phone = $letter->phone_number;
        if (empty($phone) || $phone === '-') {
            $phone = $letter->user?->no_wa;
        }

        if (empty($phone)) {
            return false;
        }

        $applicant = $letter->applicant_name ?: ($letter->user?->nama ?: 'Warga');
        $serviceName = $this->getServiceName($letter->service_type);
        $trackingCode = $letter->tracking_code;
        $trackUrl = url('/layanan/lacak?code=' . urlencode($trackingCode));

        $statusBadge = match ($newStatus) {
            'processing' => "🔄 *SEDANG DIPROSES OLEH OPERATOR*",
            'rejected' => "❌ *PERLU PERBAIKAN BERKAS / DITOLAK*",
            'completed' => "✅ *SELESAI (TTE RESMI TERBIT)*",
            'pending' => "⏳ *MENUNGGU VERIFIKASI ULANG*",
            default => "ℹ️ *" . strtoupper($newStatus) . "*",
        };

        $notesSection = "";
        if (!empty($adminNotes)) {
            $notesSection = "\n📝 *Catatan Petugas Kecamatan:*\n_{$adminNotes}_\n";
        }

        $message = "🏛️ *PEMERINTAH KECAMATAN MALLUSETASI*\n"
            . "*KABUPATEN BARRU, SULAWESI SELATAN*\n"
            . "━━━━━━━━━━━━━━━━━━━━━━━━━━━\n\n"
            . "Halo Bapak/Ibu *{$applicant}*,\n\n"
            . "Ada pembaruan status terkait permohonan surat Anda:\n\n"
            . "📋 *Rincian Surat:*\n"
            . "```Kode Tracking: {$trackingCode}```\n"
            . "• *Jenis Layanan:* {$serviceName}\n"
            . "• *Status Terkini:* {$statusBadge}\n"
            . $notesSection . "\n"
            . "🔍 Pantau detail & riwayat pengajuan di tautan:\n"
            . "{$trackUrl}\n\n"
            . "_Pemerintah Kecamatan Mallusetasi - Melayani dengan Cepat & Akuntabel_";

        $res = $this->send($phone, $message);
        return $res['status'] ?? false;
    }

    /**
     * 3. Notifikasi Surat Disetujui & TTE Terbit (PDF Ready)
     */
    public function sendLetterApproved(LetterRequest $letter): bool
    {
        if (! $this->shouldBypassWhatsappPreferenceForLetter($letter) && ! $this->isUserWhatsappEnabled($letter->user_id)) {
            return false;
        }
        $phone = $letter->phone_number;
        if (empty($phone) || $phone === '-') {
            $phone = $letter->user?->no_wa;
        }

        if (empty($phone)) {
            return false;
        }

        $applicant = $letter->applicant_name ?: ($letter->user?->nama ?: 'Warga');
        $serviceName = $this->getServiceName($letter->service_type);
        $trackingCode = $letter->tracking_code;
        $letterNumber = $letter->letter_number ?: "470/{$trackingCode}/KML";
        $approvedDate = $letter->approved_at ? $letter->approved_at->translatedFormat('d F Y, H:i') : now()->translatedFormat('d F Y, H:i');
        
        $downloadUrl = url('/layanan/lacak?code=' . urlencode($trackingCode));
        $verifyUrl = $letter->tte_hash ? url('/verify-tte/' . $letter->tte_hash) : $downloadUrl;

        $message = "🏛️ *PEMERINTAH KECAMATAN MALLUSETASI*\n"
            . "*KABUPATEN BARRU, SULAWESI SELATAN*\n"
            . "━━━━━━━━━━━━━━━━━━━━━━━━━━━\n\n"
            . "Kabar baik Bapak/Ibu *{$applicant}*! 🎉\n\n"
            . "Permohonan surat Anda telah *DISETUJUI & DITANDATANGANI SECARA ELEKTRONIK (TTE)* oleh Camat Mallusetasi.\n\n"
            . "📋 *Rincian Dokumen Resmi:*\n"
            . "• *Nomor Surat:* `{$letterNumber}`\n"
            . "```Kode Tracking: {$trackingCode}```\n"
            . "• *Jenis Layanan:* {$serviceName}\n"
            . "• *Status:* ✅ *SELESAI (Sah & Valid)*\n"
            . "• *Waktu Persetujuan:* {$approvedDate} WITA\n\n"
            . "📥 *Unduh Dokumen Surat Resmi (PDF):*\n"
            . "{$downloadUrl}\n\n"
            . "🔒 *Verifikasi Keaslian TTE (QR Code):*\n"
            . "{$verifyUrl}\n\n"
            . "Dokumen PDF ini sah dan berkekuatan hukum dengan Tanda Tangan Elektronik tersertifikasi sesuai peraturan perundang-undangan.\n\n"
            . "Terima kasih atas kepercayaan Anda pada Layanan Digital Kecamatan Mallusetasi.\n\n"
            . "_Pemerintah Kecamatan Mallusetasi - Melayani dengan Sepenuh Hati_";

        $res = $this->send($phone, $message);
        return $res['status'] ?? false;
    }

    /**
     * 4. Notifikasi Pengaduan Baru Dikirimkan Warga
     */
    public function sendComplaintSubmitted(Complaint $complaint): bool
    {
        $phone = $complaint->phone;
        if (empty($phone) || $phone === '-') {
            $phone = $complaint->user?->no_wa;
        }

        if (empty($phone)) {
            return false;
        }

        $senderName = $complaint->sender_name ?: ($complaint->user?->nama ?: 'Warga');
        $ticket = $complaint->ticket_number;
        $category = $complaint->category ?: 'Pengaduan Umum';
        $location = $complaint->location ?: ($complaint->village?->name ?? 'Kecamatan Mallusetasi');
        $date = $complaint->created_at ? $complaint->created_at->translatedFormat('d F Y, H:i') : now()->translatedFormat('d F Y, H:i');
        $snippet = Str::limit(strip_tags($complaint->review_content), 120);
        $complaintUrl = url('/pengaduan?ticket=' . urlencode($ticket));

        $message = "🏛️ *LAYANAN ASPIRASI & PENGADUAN WARGA*\n"
            . "*KECAMATAN MALLUSETASI, KABUPATEN BARRU*\n"
            . "━━━━━━━━━━━━━━━━━━━━━━━━━━━\n\n"
            . "Halo Sdr/i *{$senderName}*,\n\n"
            . "Laporan pengaduan Anda telah *BERHASIL DICATAT* dalam sistem pengaduan Kecamatan Mallusetasi.\n\n"
            . "📋 *Rincian Pengaduan:*\n"
            . "```Nomor Tiket: {$ticket}```\n"
            . "• *Kategori:* {$category}\n"
            . "• *Lokasi:* {$location}\n"
            . "• *Waktu:* {$date} WITA\n"
            . "• *Status:* ⏳ *Menunggu Peninjauan Petugas*\n\n"
            . "📝 *Ringkasan Aduan:*\n"
            . "_{$snippet}_\n\n"
            . "Tim respons cepat Kecamatan Mallusetasi akan segera meninjau dan menindaklanjuti laporan Anda.\n\n"
            . "🔍 Pantau perkembangan penanganan di:\n"
            . "{$complaintUrl}\n\n"
            . "Terima kasih atas kepedulian Anda dalam menjaga ketertiban wilayah Kecamatan Mallusetasi.\n\n"
            . "_Pesan otomatis • Sistem Pengaduan Masyarakat Mallusetasi_";

        $res = $this->send($phone, $message);
        return $res['status'] ?? false;
    }

    /**
     * 5. Notifikasi Pembaruan Status Pengaduan Warga
     */
    public function sendComplaintStatusUpdated(Complaint $complaint, ?string $adminNotes = null): bool
    {
        if (! $this->isUserWhatsappEnabled($complaint->user_id)) {
            return false;
        }
        $phone = $complaint->phone;
        if (empty($phone) || $phone === '-') {
            $phone = $complaint->user?->no_wa;
        }

        if (empty($phone)) {
            return false;
        }

        $senderName = $complaint->sender_name ?: ($complaint->user?->nama ?: 'Warga');
        $ticket = $complaint->ticket_number;
        $category = $complaint->category ?: 'Pengaduan Umum';
        $complaintUrl = url('/pengaduan?ticket=' . urlencode($ticket));

        $statusBadge = match ($complaint->status) {
            'read' => "🔄 *SEDANG DITANGANI OLEH PETUGAS*",
            'followed_up' => "✅ *SELESAI DITINDAKLANJUTI*",
            'unread' => "⏳ *MENUNGGU PENINJAUAN ULANG*",
            default => "ℹ️ *" . strtoupper($complaint->status) . "*",
        };

        $responseBlock = "";
        $notes = $adminNotes ?: $complaint->admin_notes;
        if (!empty($notes)) {
            $responseBlock = "\n💬 *Tanggapan / Tindakan Petugas:*\n_{$notes}_\n";
        }

        $message = "🏛️ *TINDAK LANJUT PENGADUAN MASYARAKAT*\n"
            . "*KECAMATAN MALLUSETASI, KABUPATEN BARRU*\n"
            . "━━━━━━━━━━━━━━━━━━━━━━━━━━━\n\n"
            . "Halo Sdr/i *{$senderName}*,\n\n"
            . "Ada pembaruan tindak lanjut untuk laporan pengaduan Anda:\n\n"
            . "📋 *Status Pengaduan:*\n"
            . "```Nomor Tiket: {$ticket}```\n"
            . "• *Kategori:* {$category}\n"
            . "• *Status Terkini:* {$statusBadge}\n"
            . $responseBlock . "\n"
            . "🔍 Lihat riwayat lengkap pengaduan di:\n"
            . "{$complaintUrl}\n\n"
            . "Terima kasih atas partisipasi aktif Anda bagi kemajuan Kecamatan Mallusetasi.\n\n"
            . "_Pemerintah Kecamatan Mallusetasi - Cepat Tanggap Melayani Warga_";

        $res = $this->send($phone, $message);
        return $res['status'] ?? false;
    }

    /**
     * 6. Notifikasi Pendaftaran Akun Masyarakat Baru
     */
    public function sendCitizenRegistered(User $user, ?Masyarakat $masyarakat = null): bool
    {
        $phone = $user->no_wa;
        if (empty($phone)) {
            return false;
        }

        $name = $user->nama ?: $user->name;
        $nik = $masyarakat?->nik ?? ($user->nik ?? '-');
        $village = $user->desa_kelurahan ?? 'Kecamatan Mallusetasi';
        $portalUrl = url('/layanan');

        $message = "🏛️ *PORTAL PELAYANAN DIGITAL KECAMATAN MALLUSETASI*\n"
            . "*KABUPATEN BARRU, SULAWESI SELATAN*\n"
            . "━━━━━━━━━━━━━━━━━━━━━━━━━━━\n\n"
            . "Selamat Datang Bapak/Ibu *{$name}*! 👋\n\n"
            . "Pendaftaran akun kependudukan Anda telah *BERHASIL* pada Portal Pelayanan Digital Kecamatan Mallusetasi.\n\n"
            . "📋 *Data Akun Terdaftar:*\n"
            . "• *Nama Lengkap:* {$name}\n"
            . "• *NIK:* `{$nik}`\n"
            . "• *Wilayah Domisili:* {$village}\n"
            . "• *No. WhatsApp:* {$phone}\n"
            . "• *Status Awal:* ⏳ *Perlu Validasi Berkas Identitas*\n\n"
            . "Kini Anda dapat memanfaatkan kemudahan pelayanan:\n"
            . "1. Pengajuan Surat Rekomendasi & Dispensasi Nikah Online\n"
            . "2. Izin Penggunaan Fasilitas Umum\n"
            . "3. Layanan Aspirasi & Pengaduan Warga 24 Jam\n"
            . "4. Terbitan Surat Resmi Tanda Tangan Elektronik (TTE)\n\n"
            . "Petugas kami akan segera memvalidasi kesesuaian berkas identitas Anda.\n\n"
            . "🌐 Masuk ke Portal Layanan:\n"
            . "{$portalUrl}\n\n"
            . "_Pemerintah Kecamatan Mallusetasi - Transparan, Cepat, & Melayani_";

        $res = $this->send($phone, $message);
        return $res['status'] ?? false;
    }

    /**
     * 7. Notifikasi Status Verifikasi Akun Masyarakat (Terverifikasi / Perlu Validasi)
     */
    public function sendCitizenVerificationStatus(User $user, ?Masyarakat $masyarakat = null, bool $isVerified = true): bool
    {
        if (! $this->isUserWhatsappEnabled($user->id_user ?? $user->id)) {
            return false;
        }
        $phone = $user->no_wa;
        if (empty($phone)) {
            return false;
        }

        $name = $user->nama ?: $user->name;
        $nik = $masyarakat?->nik ?? ($user->nik ?? '-');
        $village = $user->desa_kelurahan ?? 'Kecamatan Mallusetasi';
        $date = now()->translatedFormat('d F Y, H:i');

        if ($isVerified) {
            $servicesUrl = url('/layanan');
            $message = "🏛️ *PORTAL PELAYANAN DIGITAL KECAMATAN MALLUSETASI*\n"
                . "━━━━━━━━━━━━━━━━━━━━━━━━━━━\n\n"
                . "Selamat Bapak/Ibu *{$name}*! 🎉\n\n"
                . "Akun dan identitas kependudukan Anda telah *TERVERIFIKASI RESMI* oleh Administrator Kecamatan Mallusetasi.\n\n"
                . "📋 *Data Kependudukan Valid:*\n"
                . "• *Nama:* {$name}\n"
                . "• *NIK:* `{$nik}`\n"
                . "• *Wilayah:* {$village}\n"
                . "• *Status Akun:* 🟢 *TERVERIFIKASI LENGKAP*\n"
                . "• *Waktu Verifikasi:* {$date} WITA\n\n"
                . "Kini Anda memiliki akses penuh untuk seluruh pengajuan surat dan dokumen resmi ber-TTE di Kecamatan Mallusetasi.\n\n"
                . "🌐 Ajukan Layanan Surat Sekarang:\n"
                . "{$servicesUrl}\n\n"
                . "Terima kasih telah melengkapi data kependudukan dengan tertib!\n\n"
                . "_Pemerintah Kecamatan Mallusetasi_";
        } else {
            $profileUrl = url('/akun/profil');
            $isRevision = ($masyarakat?->status_verifikasi ?? '') === 'perlu_perbaikan';
            $statusLabel = $isRevision
                ? '⚠️ *Akun Perlu Perbaikan Data*'
                : '⚠️ *Perlu Pemeriksaan Ulang Identitas (Perlu Validasi)*';
            $revisionNoteBlock = ($isRevision && !empty($masyarakat?->catatan_verifikasi))
                ? "\n📝 *Keterangan Perbaikan dari Admin:*\n{$masyarakat->catatan_verifikasi}\n"
                : '';

            $message = "🏛️ *PORTAL PELAYANAN DIGITAL KECAMATAN MALLUSETASI*\n"
                . "━━━━━━━━━━━━━━━━━━━━━━━━━━━\n\n"
                . "Pemberitahuan Akun Kependudukan:\n\n"
                . "Halo Bapak/Ibu *{$name}*,\n\n"
                . "Status verifikasi akun kependudukan Anda saat ini:\n"
                . "{$statusLabel}\n"
                . "{$revisionNoteBlock}\n"
                . "📋 *Rincian Akun:*\n"
                . "• *Nama:* {$name}\n"
                . "• *NIK:* `{$nik}`\n"
                . "• *Wilayah:* {$village}\n\n"
                . "Mohon periksa dan perbarui kelengkapan data diri serta foto KTP-el Anda pada profil akun Anda:\n"
                . "{$profileUrl}\n\n"
                . "Jika membutuhkan pendampingan, silakan hubungi loket pelayanan Kantor Kecamatan Mallusetasi.\n\n"
                . "_Pemerintah Kecamatan Mallusetasi_";
        }

        $res = $this->send($phone, $message);
        return $res['status'] ?? false;
    }

    /**
     * Kirim kode OTP reset kata sandi ke nomor WhatsApp pengguna
     */
    public function sendPasswordResetOtp(User $user, string $otp, ?string $targetPhone = null): bool
    {
        $phone = $targetPhone ?: $user->no_wa;
        if (empty($phone)) {
            return false;
        }

        $name = $user->nama ?: ($user->name ?: 'Pengguna');
        $message = "🏛️ *PORTAL PELAYANAN DIGITAL KECAMATAN MALLUSETASI*\n"
            . "━━━━━━━━━━━━━━━━━━━━━━━━━━━\n\n"
            . "Halo *{$name}*,\n\n"
            . "Kami menerima permintaan pengaturan ulang kata sandi untuk akun Anda.\n\n"
            . "🔐 *Kode OTP Anda:* *{$otp}*\n\n"
            . "Kode ini berlaku selama *15 menit*.\n"
            . "Jangan bagikan kode OTP ini kepada siapa pun demi keamanan akun Anda.\n\n"
            . "_Pemerintah Kecamatan Mallusetasi_";

        $res = $this->send($phone, $message);
        return $res['status'] ?? false;
    }

    /**
     * Kirim kode OTP khusus perubahan kata sandi (Pengaturan Akun -> Ubah Kata Sandi)
     */
    public function sendPasswordChangeOtp(User $user, string $otp, ?string $targetPhone = null): bool
    {
        $phone = $targetPhone ?: $user->no_wa;
        if (empty($phone)) {
            return false;
        }

        $name = $user->nama ?: ($user->name ?: 'Pengguna');
        $message = "🏛️ *PORTAL PELAYANAN DIGITAL KECAMATAN MALLUSETASI*\n"
            . "━━━━━━━━━━━━━━━━━━━━━━━━━━━\n\n"
            . "Halo *{$name}*,\n\n"
            . "Kami menerima permintaan *perubahan kata sandi* dari halaman Pengaturan Akun Anda.\n\n"
            . "🔐 *Kode OTP Ubah Kata Sandi:* *{$otp}*\n\n"
            . "Kode ini berlaku selama *10 menit* dan hanya digunakan pada menu Ubah Kata Sandi.\n"
            . "Jangan bagikan kode OTP ini kepada siapa pun demi keamanan akun Anda.\n\n"
            . "_Pemerintah Kecamatan Mallusetasi_";

        $res = $this->send($phone, $message);
        return $res['status'] ?? false;
    }

    /**
     * Normalisasi nomor HP untuk standar format Fonnte
     */
    protected function normalizePhone(?string $phone): string
    {
        if (empty($phone)) {
            return '';
        }

        // Hapus karakter selain angka
        $clean = preg_replace('/[^0-9]/', '', $phone);

        // Jika diawali 62, ubah ke 08 atau biarkan 628
        // Fonnte dengan countryCode: 62 menerima nomor berawalan 08xxx maupun 628xxx
        if (str_starts_with($clean, '62')) {
            $clean = '0' . substr($clean, 2);
        }

        return $clean;
    }

    /**
     * Dapatkan label nama layanan yang ramah dibaca
     */
    protected function getServiceName(?string $type): string
    {
        return match ($type) {
            'rekomendasi_nikah' => 'Surat Pengantar & Rekomendasi Nikah',
            'dispensasi_nikah' => 'Surat Dispensasi Nikah',
            'izin_fasilitas_umum' => 'Surat Izin Penggunaan Fasilitas Umum',
            'legalisasi_umum' => 'Surat Legalisasi & Keterangan Umum',
            default => 'Layanan Surat Administrasi',
        };
    }
}

