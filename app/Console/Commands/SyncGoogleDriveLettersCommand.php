<?php

namespace App\Console\Commands;

use App\Services\GoogleDriveService;
use Illuminate\Console\Command;

class SyncGoogleDriveLettersCommand extends Command
{
    protected $signature = 'drive:sync-letters';

    protected $description = 'Sinkronkan seluruh dokumen PDF surat yang sudah ber-TTE ke Google Drive warga yang telah terhubung';

    public function handle(GoogleDriveService $driveService): int
    {
        if (! $driveService->isConfigured()) {
            $this->warn('Integrasi Google Drive belum diaktifkan atau belum dikonfigurasi di Pengaturan Admin.');
            return self::FAILURE;
        }

        $result = $driveService->syncAllPendingLetters();
        $this->info("Sinkronisasi selesai: {$result['synced']} PDF berhasil diunggah, {$result['failed']} gagal.");

        return self::SUCCESS;
    }
}
