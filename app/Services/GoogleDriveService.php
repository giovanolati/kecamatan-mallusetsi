<?php

namespace App\Services;

use App\Models\LetterRequest;
use App\Models\Profile;
use App\Models\User;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class GoogleDriveService
{
    private const AUTH_URL = 'https://accounts.google.com/o/oauth2/v2/auth';
    private const TOKEN_URL = 'https://oauth2.googleapis.com/token';
    private const REVOKE_URL = 'https://oauth2.googleapis.com/revoke';
    private const USERINFO_URL = 'https://www.googleapis.com/oauth2/v2/userinfo';
    private const DRIVE_FILES_URL = 'https://www.googleapis.com/drive/v3/files';
    private const DRIVE_UPLOAD_URL = 'https://www.googleapis.com/upload/drive/v3/files';

    public function getCredentials(?Profile $profile = null): array
    {
        $profile ??= Profile::first();
        $settings = $profile?->settings ?? [];

        $clientId = trim((string) ($settings['google_drive_client_id'] ?? ''));
        if ($clientId === '') {
            $clientId = trim((string) config('services.google.client_id', ''));
        }

        $clientSecret = $this->decryptValue($settings['google_drive_client_secret_enc'] ?? '');
        if ($clientSecret === '') {
            $clientSecret = trim((string) config('services.google.client_secret', ''));
        }

        $apiKey = $this->decryptValue($settings['google_drive_api_key_enc'] ?? '');

        $enabled = filter_var($settings['google_drive_enabled'] ?? true, FILTER_VALIDATE_BOOLEAN);
        $folderName = trim((string) ($settings['google_drive_folder_name'] ?? 'Surat TTE Kecamatan Mallusetasi'));
        if ($folderName === '') {
            $folderName = 'Surat TTE Kecamatan Mallusetasi';
        }

        return [
            'enabled' => $enabled,
            'client_id' => $clientId,
            'client_secret' => $clientSecret,
            'api_key' => $apiKey,
            'folder_name' => $folderName,
            'has_client_secret' => $clientSecret !== '',
            'has_api_key' => $apiKey !== '',
        ];
    }

    public function isConfigured(?Profile $profile = null): bool
    {
        $creds = $this->getCredentials($profile);

        return $creds['enabled']
            && $creds['client_id'] !== ''
            && $creds['client_secret'] !== '';
    }

    public function encryptValue(?string $plain): string
    {
        $plain = trim((string) $plain);
        if ($plain === '') {
            return '';
        }

        return Crypt::encryptString($plain);
    }

    public function decryptValue(?string $encrypted): string
    {
        $encrypted = trim((string) $encrypted);
        if ($encrypted === '') {
            return '';
        }

        try {
            return Crypt::decryptString($encrypted);
        } catch (\Throwable) {
            return '';
        }
    }

    public function getAuthorizationUrl(string $state, ?Profile $profile = null): string
    {
        $creds = $this->getCredentials($profile);

        $query = http_build_query([
            'client_id' => $creds['client_id'],
            'redirect_uri' => route('account.google-drive.callback'),
            'response_type' => 'code',
            'scope' => 'https://www.googleapis.com/auth/drive.file https://www.googleapis.com/auth/userinfo.email',
            'access_type' => 'offline',
            'prompt' => 'consent',
            'include_granted_scopes' => 'true',
            'state' => $state,
        ]);

        return self::AUTH_URL . '?' . $query;
    }

    public function exchangeCodeForTokens(string $code, ?Profile $profile = null): array
    {
        $creds = $this->getCredentials($profile);

        $response = $this->http()->asForm()->post(self::TOKEN_URL, [
            'code' => $code,
            'client_id' => $creds['client_id'],
            'client_secret' => $creds['client_secret'],
            'redirect_uri' => route('account.google-drive.callback'),
            'grant_type' => 'authorization_code',
        ]);

        if (! $response->successful()) {
            throw new \RuntimeException('Gagal menukar kode OAuth Google Drive: ' . $response->body());
        }

        return $response->json() ?? [];
    }

    public function fetchUserEmail(string $accessToken): ?string
    {
        $response = $this->http()
            ->withToken($accessToken)
            ->get(self::USERINFO_URL);

        if (! $response->successful()) {
            return null;
        }

        $data = $response->json();

        return ! empty($data['email']) ? (string) $data['email'] : null;
    }

    public function refreshAccessTokenIfNeeded(User $user, ?Profile $profile = null): ?string
    {
        $accessToken = (string) ($user->google_drive_access_token ?? '');
        $expiresAt = $user->google_drive_token_expires_at;

        if ($accessToken !== '' && $expiresAt && $expiresAt->isAfter(now()->addMinutes(2))) {
            return $accessToken;
        }

        $refreshToken = (string) ($user->google_drive_refresh_token ?? '');
        if ($refreshToken === '') {
            return $accessToken !== '' ? $accessToken : null;
        }

        $creds = $this->getCredentials($profile);
        if ($creds['client_id'] === '' || $creds['client_secret'] === '') {
            return null;
        }

        $response = $this->http()->asForm()->post(self::TOKEN_URL, [
            'client_id' => $creds['client_id'],
            'client_secret' => $creds['client_secret'],
            'refresh_token' => $refreshToken,
            'grant_type' => 'refresh_token',
        ]);

        if (! $response->successful()) {
            Log::warning('[Google Drive] Refresh token gagal untuk user ' . $user->id_user . ': ' . $response->body());
            return null;
        }

        $data = $response->json() ?? [];
        if (empty($data['access_token'])) {
            return null;
        }

        $user->google_drive_access_token = $data['access_token'];
        $user->google_drive_token_expires_at = now()->addSeconds(max(60, (int) ($data['expires_in'] ?? 3500)));
        if (! empty($data['refresh_token'])) {
            $user->google_drive_refresh_token = $data['refresh_token'];
        }
        $user->save();

        return (string) $data['access_token'];
    }

    public function ensureTargetFolder(User $user, string $accessToken, string $folderName): ?string
    {
        if (! empty($user->google_drive_folder_id)) {
            $check = $this->http()
                ->withToken($accessToken)
                ->get(self::DRIVE_FILES_URL . '/' . urlencode((string) $user->google_drive_folder_id), [
                    'fields' => 'id,trashed',
                ]);

            if ($check->successful() && ! ($check->json('trashed') ?? false)) {
                return (string) $user->google_drive_folder_id;
            }
        }

        $escapedName = str_replace("'", "\\'", $folderName);
        $search = $this->http()
            ->withToken($accessToken)
            ->get(self::DRIVE_FILES_URL, [
                'q' => "name = '{$escapedName}' and mimeType = 'application/vnd.google-apps.folder' and trashed = false",
                'fields' => 'files(id,name)',
                'pageSize' => 1,
            ]);

        if ($search->successful()) {
            $existingId = $search->json('files.0.id');
            if (! empty($existingId)) {
                $user->google_drive_folder_id = (string) $existingId;
                $user->save();

                return (string) $existingId;
            }
        }

        $created = $this->http()
            ->withToken($accessToken)
            ->post(self::DRIVE_FILES_URL . '?fields=id', [
                'name' => $folderName,
                'mimeType' => 'application/vnd.google-apps.folder',
            ]);

        if (! $created->successful()) {
            Log::warning('[Google Drive] Gagal membuat folder Drive: ' . $created->body());
            return null;
        }

        $folderId = (string) ($created->json('id') ?? '');
        if ($folderId !== '') {
            $user->google_drive_folder_id = $folderId;
            $user->save();
            return $folderId;
        }

        return null;
    }

    /**
     * Unggah file PDF surat yang sudah di-TTE ke Google Drive warga pemohon.
     */
    public function uploadLetterPdf(LetterRequest $letter): array
    {
        $profile = Profile::first();
        if (! $this->isConfigured($profile)) {
            return ['uploaded' => false, 'reason' => 'not_configured'];
        }

        $user = $letter->user;
        if (! $user || ! $user->google_drive_connected) {
            return ['uploaded' => false, 'reason' => 'user_not_connected'];
        }

        if (empty($letter->pdf_file_path) || ! Storage::disk('public')->exists($letter->pdf_file_path)) {
            return ['uploaded' => false, 'reason' => 'pdf_missing'];
        }

        $accessToken = $this->refreshAccessTokenIfNeeded($user, $profile);
        if (! $accessToken) {
            return ['uploaded' => false, 'reason' => 'token_unavailable'];
        }

        $creds = $this->getCredentials($profile);
        $folderId = $this->ensureTargetFolder($user, $accessToken, $creds['folder_name']);

        $fullPath = Storage::disk('public')->path($letter->pdf_file_path);
        $pdfContent = file_get_contents($fullPath);
        if ($pdfContent === false) {
            return ['uploaded' => false, 'reason' => 'pdf_unreadable'];
        }

        $safeTracking = preg_replace('/[^A-Za-z0-9_-]/', '-', (string) ($letter->tracking_code ?: $letter->id_letter_request));
        $safeName = Str::slug((string) ($letter->applicant_name ?: 'Warga'), '_');
        $driveFileName = "Surat_TTE_{$safeTracking}_{$safeName}.pdf";

        $metadata = [
            'name' => $driveFileName,
            'description' => 'Dokumen resmi bertanda tangan elektronik (TTE) dari Portal Kecamatan Mallusetasi. Nomor Surat: ' . ($letter->letter_number ?? '-'),
        ];
        if (! empty($folderId)) {
            $metadata['parents'] = [$folderId];
        }

        $boundary = 'mallusetasi_drive_' . Str::random(24);
        $multipartBody = "--{$boundary}\r\n"
            . "Content-Type: application/json; charset=UTF-8\r\n\r\n"
            . json_encode($metadata, JSON_UNESCAPED_UNICODE) . "\r\n"
            . "--{$boundary}\r\n"
            . "Content-Type: application/pdf\r\n\r\n"
            . $pdfContent . "\r\n"
            . "--{$boundary}--";

        $uploadRes = $this->http()
            ->withToken($accessToken)
            ->withBody($multipartBody, "multipart/related; boundary={$boundary}")
            ->post(self::DRIVE_UPLOAD_URL . '?uploadType=multipart&fields=id,name,webViewLink');

        if (! $uploadRes->successful()) {
            Log::warning('[Google Drive] Gagal mengunggah PDF TTE surat ' . ($letter->tracking_code ?? $letter->id_letter_request) . ': ' . $uploadRes->body());
            return ['uploaded' => false, 'reason' => 'upload_failed'];
        }

        $fileId = (string) ($uploadRes->json('id') ?? '');
        $webViewLink = (string) ($uploadRes->json('webViewLink') ?? ($fileId ? "https://drive.google.com/file/d/{$fileId}/view" : ''));

        if ($fileId !== '') {
            $letter->google_drive_file_id = $fileId;
            $letter->google_drive_file_url = $webViewLink;
            $letter->google_drive_synced_at = now();
            $letter->save();
        }

        return [
            'uploaded' => $fileId !== '',
            'file_id' => $fileId,
            'file_url' => $webViewLink,
        ];
    }

    public function disconnect(User $user): void
    {
        $tokenToRevoke = (string) ($user->google_drive_refresh_token ?: $user->google_drive_access_token ?: '');
        if ($tokenToRevoke !== '') {
            try {
                $this->http()->asForm()->post(self::REVOKE_URL, ['token' => $tokenToRevoke]);
            } catch (\Throwable) {
                // Tetap putuskan koneksi lokal meski revoke remote gagal
            }
        }

        $user->google_drive_connected = false;
        $user->google_drive_email = null;
        $user->google_drive_access_token = null;
        $user->google_drive_refresh_token = null;
        $user->google_drive_token_expires_at = null;
        $user->google_drive_folder_id = null;
        $user->save();
    }

    private function http()
    {
        return Http::timeout(20)->withOptions([
            'verify' => config('services.google.guzzle.verify', true),
        ]);
    }
}
