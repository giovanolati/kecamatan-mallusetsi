<?php

namespace Database\Seeders;

use App\Models\Profile;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Crypt;

class GoogleDriveSettingSeeder extends Seeder
{
    /**
     * Sinkronkan konfigurasi Google OAuth & Google Drive di database Admin
     * agar sesuai dengan nilai GOOGLE_CLIENT_ID & GOOGLE_CLIENT_SECRET pada .env server.
     */
    public function run(): void
    {
        $clientId = trim((string) config('services.google.client_id', ''));
        $clientSecret = trim((string) config('services.google.client_secret', ''));

        if ($clientId === '' && $clientSecret === '') {
            $this->command?->warn('GOOGLE_CLIENT_ID dan GOOGLE_CLIENT_SECRET belum diisi di .env.');
            return;
        }

        $profiles = Profile::all();
        if ($profiles->isEmpty()) {
            $profiles = collect([Profile::create([])]);
        }

        foreach ($profiles as $profile) {
            $settings = is_array($profile->system_settings) ? $profile->system_settings : [];

            $settings['google_drive_enabled'] = true;
            if ($clientId !== '') {
                $settings['google_drive_client_id'] = $clientId;
            }
            if ($clientSecret !== '') {
                $settings['google_drive_client_secret_enc'] = Crypt::encryptString($clientSecret);
            }
            if (empty($settings['google_drive_folder_name'])) {
                $settings['google_drive_folder_name'] = 'Surat TTE Kecamatan Mallusetasi';
            }

            $profile->system_settings = $settings;
            $profile->save();
        }

        $this->command?->info('Pengaturan Google Drive Admin berhasil disinkronkan dengan .env (Client ID: ' . $clientId . ').');
    }
}
