<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('tte:regenerate-sample', function () {
    $letter = \App\Models\LetterRequest::where('tracking_code', 'MLS-20261110-B5BA')->first();
    if (! $letter) {
        $this->error('Surat tidak ditemukan');
        return;
    }

    $generator = app(\App\Services\PdfLetterGeneratorService::class);
    $generator->generate($letter, $letter->letter_number, 'Regenerated with live mobile domain');

    $sig = \App\Models\ElectronicSignature::where('letter_request_id', $letter->id_letter_request)->latest('signed_at')->first();
    $this->info("Berhasil! TTE ID baru: {$sig->tte_id}");
    $this->info("URL Verifikasi Publik: {$sig->verification_url}");
    $this->info("Nilai Hash SHA-256: {$sig->sha256_hash}");
});

Artisan::command('mail:test {recipient?}', function ($recipient = null) {
    $to = $recipient ?: 'kecmaltas@gmail.com';
    $this->info("==========================================");
    $this->info(" PENGUJIAN PENGIRIMAN EMAIL SMTP LARAVEL");
    $this->info("==========================================");
    $this->line("Penerima: {$to}");
    $this->line("Mailer Driver : " . config('mail.default'));
    $this->line("SMTP Host     : " . config('mail.mailers.smtp.host') . ":" . config('mail.mailers.smtp.port'));
    $this->line("SMTP User     : " . (config('mail.mailers.smtp.username') ?: '(KOSONG)'));
    $this->line("From Address  : " . config('mail.from.address'));
    $this->line("From Name     : " . config('mail.from.name'));
    $this->line("------------------------------------------");

    try {
        \Illuminate\Support\Facades\Mail::raw("Halo!\n\nIni adalah email uji coba dari Portal Resmi Kecamatan Mallusetasi untuk memverifikasi bahwa pengiriman email SMTP berfungsi secara normal.\n\nWaktu pengiriman: " . now()->format('Y-m-d H:i:s') . " WITA", function ($message) use ($to) {
            $message->to($to)
                ->subject('[Uji Coba] Pengujian Koneksi Email Portal Kecamatan Mallusetasi');
        });
        $this->info("HASIL: BERHASIL!");
        $this->info("Email uji coba telah berhasil dikirimkan ke {$to}.");
    } catch (\Throwable $e) {
        $this->error("HASIL: GAGAL!");
        $this->error("Pesan Kesalahan: " . $e->getMessage());
        $this->line("Detail: " . $e->getFile() . " baris " . $e->getLine());
    }
})->purpose('Menguji koneksi dan pengiriman email SMTP ke alamat tujuan');

Artisan::command('tourism:sync-default', function () {
    $destinations = \App\Services\TourismService::getDefaultDestinations();
    \App\Services\TourismService::saveAll($destinations);
    $this->info('Berhasil menyinkronkan ' . count($destinations) . ' objek wisata Kecamatan Mallusetasi (Disparekrafpora Kab. Barru).');
})->purpose('Sinkronkan data wisata default Kecamatan Mallusetasi ke database & JSON');
