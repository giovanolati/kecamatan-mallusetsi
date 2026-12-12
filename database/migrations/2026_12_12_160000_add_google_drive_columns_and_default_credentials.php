<?php

use App\Models\Profile;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (! Schema::hasColumn('users', 'google_drive_connected')) {
                $table->boolean('google_drive_connected')->default(false)->after('google_id');
            }
            if (! Schema::hasColumn('users', 'google_drive_email')) {
                $table->string('google_drive_email')->nullable()->after('google_drive_connected');
            }
            if (! Schema::hasColumn('users', 'google_drive_access_token')) {
                $table->text('google_drive_access_token')->nullable()->after('google_drive_email');
            }
            if (! Schema::hasColumn('users', 'google_drive_refresh_token')) {
                $table->text('google_drive_refresh_token')->nullable()->after('google_drive_access_token');
            }
            if (! Schema::hasColumn('users', 'google_drive_token_expires_at')) {
                $table->timestamp('google_drive_token_expires_at')->nullable()->after('google_drive_refresh_token');
            }
            if (! Schema::hasColumn('users', 'google_drive_folder_id')) {
                $table->string('google_drive_folder_id')->nullable()->after('google_drive_token_expires_at');
            }
        });

        Schema::table('letter_requests', function (Blueprint $table) {
            if (! Schema::hasColumn('letter_requests', 'google_drive_file_id')) {
                $table->string('google_drive_file_id')->nullable()->after('pdf_file_path');
            }
            if (! Schema::hasColumn('letter_requests', 'google_drive_file_url')) {
                $table->text('google_drive_file_url')->nullable()->after('google_drive_file_id');
            }
            if (! Schema::hasColumn('letter_requests', 'google_drive_synced_at')) {
                $table->timestamp('google_drive_synced_at')->nullable()->after('google_drive_file_url');
            }
        });

        // Simpan konfigurasi awal Google Drive OAuth pada Pengaturan Sistem Admin dari environment jika tersedia
        $envClientId = trim((string) config('services.google.client_id', ''));
        $envClientSecret = trim((string) config('services.google.client_secret', ''));

        $profiles = Profile::all();
        foreach ($profiles as $profile) {
            $settings = is_array($profile->system_settings) ? $profile->system_settings : [];

            if (empty($settings['google_drive_client_id']) && $envClientId !== '') {
                $settings['google_drive_client_id'] = $envClientId;
            }
            if (empty($settings['google_drive_client_secret_enc']) && $envClientSecret !== '') {
                $settings['google_drive_client_secret_enc'] = Crypt::encryptString($envClientSecret);
            }
            if (! array_key_exists('google_drive_enabled', $settings)) {
                $settings['google_drive_enabled'] = true;
            }
            if (empty($settings['google_drive_folder_name'])) {
                $settings['google_drive_folder_name'] = 'Surat TTE Kecamatan Mallusetasi';
            }

            $profile->system_settings = $settings;
            $profile->save();
        }
    }

    public function down(): void
    {
        Schema::table('letter_requests', function (Blueprint $table) {
            foreach (['google_drive_synced_at', 'google_drive_file_url', 'google_drive_file_id'] as $col) {
                if (Schema::hasColumn('letter_requests', $col)) {
                    $table->dropColumn($col);
                }
            }
        });

        Schema::table('users', function (Blueprint $table) {
            foreach ([
                'google_drive_folder_id',
                'google_drive_token_expires_at',
                'google_drive_refresh_token',
                'google_drive_access_token',
                'google_drive_email',
                'google_drive_connected',
            ] as $col) {
                if (Schema::hasColumn('users', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};
