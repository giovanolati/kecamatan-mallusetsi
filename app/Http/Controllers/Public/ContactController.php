<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Mail\ContactMessageMail;
use App\Models\ContactMessage;
use App\Models\Profile;
use App\Services\MailConfigService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    /**
     * Menangani pengiriman pesan dari formulir kontak beranda publik
     */
    public function send(Request $request, MailConfigService $mailConfig): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:100'],
            'topic' => ['required', 'string', 'max:150'],
            'message' => ['required', 'string', 'max:3000'],
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'name.max' => 'Nama lengkap maksimal 100 karakter.',
            'email.required' => 'Alamat email wajib diisi.',
            'email.email' => 'Format alamat email tidak valid.',
            'topic.required' => 'Topik pesan wajib diisi.',
            'message.required' => 'Pesan Anda tidak boleh kosong.',
            'message.max' => 'Pesan maksimal 3000 karakter.',
        ]);

        if (! app(\App\Services\TurnstileService::class)->verify($request)) {
            return back()->withInput()->withErrors([
                'cf-turnstile-response' => 'Verifikasi keamanan Cloudflare Turnstile gagal atau belum diselesaikan.',
            ]);
        }

        $contactMessage = ContactMessage::create([
            'name' => trim($validated['name']),
            'email' => trim($validated['email']),
            'topic' => trim($validated['topic']),
            'message' => trim($validated['message']),
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        // Ambil alamat email resmi instansi kecamatan dari profil dinamis
        $profile = Profile::first();
        $mailConfig->applyDynamicSmtpConfig($profile);
        $targetEmail = $mailConfig->resolveTargetEmail($profile);

        $mailSent = false;
        $mailErrorHint = null;
        $usingSmtp = config('mail.default') === 'smtp';

        if ($usingSmtp && ! $mailConfig->hasSmtpPassword($profile)) {
            $mailErrorHint = 'Sandi Aplikasi Gmail (MAIL_PASSWORD) pada sistem belum diisi oleh administrator.';
            Log::warning('[Contact Mail] Pengiriman ke ' . $targetEmail . ' dilewati: MAIL_PASSWORD / Sandi Aplikasi Gmail belum diisi.');
        } else {
            try {
                Mail::to($targetEmail)->send(new ContactMessageMail($contactMessage));
                $mailSent = true;
            } catch (\Throwable $e) {
                $mailErrorHint = $mailConfig->formatDiagnosticError($e);
                Log::error('[Contact Mail] Notifikasi email gagal dikirim ke ' . $targetEmail . ': ' . $e->getMessage());
            }
        }

        if ($mailSent && config('mail.default') !== 'log') {
            return redirect()->to(url()->previous() . '#kontak')
                ->with('success', 'Terima kasih! Pesan Anda telah berhasil dikirimkan langsung ke email resmi Kantor Kecamatan Mallusetasi (' . $targetEmail . '). Tim kami akan segera menindaklanjuti.');
        }

        if ($usingSmtp) {
            return redirect()->to(url()->previous() . '#kontak')
                ->with('warning', 'Pesan Anda berhasil dicatat di sistem website, namun belum dapat terkirim ke email ' . $targetEmail . '. ' . ($mailErrorHint ?: 'Silakan periksa konfigurasi SMTP Gmail pada Pengaturan Admin.'));
        }

        return redirect()->to(url()->previous() . '#kontak')
            ->with('success', 'Terima kasih! Pesan Anda telah berhasil dicatat dalam sistem buku tamu resmi Kantor Kecamatan Mallusetasi dan akan segera ditindaklanjuti oleh petugas.');
    }
}

