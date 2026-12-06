<?php

namespace Tests\Feature;

use App\Models\User;
use App\Services\TotpService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class TwoFactorAuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_citizen_can_enable_verify_login_and_disable_authenticator_app_2fa(): void
    {
        $user = User::create([
            'name' => 'Warga Uji 2FA',
            'nama' => 'Warga Uji 2FA',
            'email' => 'warga2fa@example.com',
            'role' => 'masyarakat',
            'password' => Hash::make('password123'),
        ]);

        // 1. Buka halaman /akun/privasi
        $privacyPage = $this->actingAs($user)->get(route('account.privacy'));
        $privacyPage->assertOk();
        $privacyPage->assertSee('Autentikasi Aplikasi (2FA)');
        $privacyPage->assertSee('Aktifkan Autentikasi App');

        $pendingSecret = session('two_factor_pending_secret');
        $this->assertNotEmpty($pendingSecret);

        // 2. Kode salah gagal mengaktifkan 2FA
        $badEnable = $this->actingAs($user)->post(route('account.privacy.2fa.enable'), [
            'code' => '000000',
        ]);
        $badEnable->assertSessionHasErrors('code');
        $user->refresh();
        $this->assertFalse($user->hasTwoFactorEnabled());

        // 3. Kode TOTP valid mengaktifkan 2FA
        $totp = app(TotpService::class);
        $validCode = $totp->currentCode($pendingSecret);

        $goodEnable = $this->actingAs($user)->post(route('account.privacy.2fa.enable'), [
            'code' => $validCode,
        ]);
        $goodEnable->assertRedirect(route('account.privacy'));
        $user->refresh();
        $this->assertTrue($user->hasTwoFactorEnabled());
        $this->assertEquals($pendingSecret, Crypt::decryptString($user->two_factor_secret));

        // 4. Logout lalu login ulang: diarahkan ke tantangan 2FA
        $this->app['auth']->logout();
        $this->flushSession();

        $loginAttempt = $this->post(route('login.submit'), [
            'identity' => 'warga2fa@example.com',
            'password' => 'password123',
        ]);
        $loginAttempt->assertRedirect(route('two-factor.challenge'));
        $this->assertGuest();

        // Kode salah ditolak
        $this->post(route('two-factor.verify'), ['code' => '000000'])
            ->assertSessionHasErrors('code');
        $this->assertGuest();

        // Kode TOTP valid menyelesaikan login
        $loginCode = $totp->currentCode($pendingSecret);
        $verifySuccess = $this->post(route('two-factor.verify'), ['code' => $loginCode]);
        $verifySuccess->assertRedirect(route('home'));
        $this->assertAuthenticatedAs($user);

        // 5. Nonaktifkan 2FA memerlukan kode valid
        $disableCode = $totp->currentCode($pendingSecret);
        $disableResponse = $this->actingAs($user)->post(route('account.privacy.2fa.disable'), [
            'code' => $disableCode,
        ]);
        $disableResponse->assertRedirect(route('account.privacy'));
        $user->refresh();
        $this->assertFalse($user->hasTwoFactorEnabled());
    }
}
