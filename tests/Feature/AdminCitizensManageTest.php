<?php

namespace Tests\Feature;

use App\Models\Masyarakat;
use App\Models\User;
use App\Services\JwtAuthService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminCitizensManageTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;
    protected string $adminJwt;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->create([
            'role' => 'admin',
            'email' => 'admin.test@mallusetasi.go.id',
            'nama' => 'Admin Penguji',
            'password' => Hash::make('password123'),
        ]);

        $jwtService = app(JwtAuthService::class);
        $this->adminJwt = $jwtService->generateToken($this->admin);
    }

    public function test_admin_can_view_citizens_directory(): void
    {
        $citizen = User::factory()->create([
            'role' => 'masyarakat',
            'nama' => 'Baharuddin',
            'no_wa' => '081234567890',
            'desa_kelurahan' => 'Palanro',
            'alamat' => 'Jl. Poros Palanro No. 12',
        ]);
        Masyarakat::create([
            'user_id' => $citizen->id_user,
            'nik' => '7311021234560001',
            'status_verifikasi' => 'terverifikasi',
        ]);

        $response = $this->withCookie('jwt_token', $this->adminJwt)
            ->get(route('admin.citizens'));

        $response->assertStatus(200);
        $response->assertSee('Data Masyarakat');
        $response->assertSee('Baharuddin');
        $response->assertSee('7311021234560001');
    }

    public function test_admin_can_filter_citizens_by_perlu_validasi(): void
    {
        $verifiedCitizen = User::factory()->create([
            'role' => 'masyarakat',
            'nama' => 'Warga Sudah Valid',
            'desa_kelurahan' => 'Mallawa',
        ]);
        Masyarakat::create([
            'user_id' => $verifiedCitizen->id_user,
            'nik' => '7311021111110001',
            'status_verifikasi' => 'terverifikasi',
        ]);

        $unverifiedCitizen = User::factory()->create([
            'role' => 'masyarakat',
            'nama' => 'Warga Menunggu Validasi',
            'desa_kelurahan' => 'Bojo',
        ]);
        Masyarakat::create([
            'user_id' => $unverifiedCitizen->id_user,
            'nik' => '7311022222220002',
            'status_verifikasi' => 'perlu_validasi',
        ]);

        $response = $this->withCookie('jwt_token', $this->adminJwt)
            ->get(route('admin.citizens', ['status' => 'perlu_validasi']));

        $response->assertStatus(200);
        $response->assertSee('Warga Menunggu Validasi');
        $response->assertDontSee('Warga Sudah Valid');
    }

    public function test_admin_can_store_new_citizen(): void
    {
        $response = $this->withCookie('jwt_token', $this->adminJwt)
            ->post(route('admin.citizens.store'), [
                'nama' => 'Ahmad Dahlan',
                'nik' => '7311023333330003',
                'email' => 'ahmad.dahlan@example.com',
                'no_wa' => '082199887766',
                'desa_kelurahan' => 'Bojo Baru',
                'alamat' => 'Kampung Bojo Baru RT 01 / RW 02',
                'status_verifikasi' => 'terverifikasi',
                'pekerjaan' => 'Nelayan',
            ]);

        $response->assertRedirect(route('admin.citizens'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('users', [
            'nama' => 'Ahmad Dahlan',
            'email' => 'ahmad.dahlan@example.com',
            'role' => 'masyarakat',
            'desa_kelurahan' => 'Bojo Baru',
        ]);

        $this->assertDatabaseHas('masyarakat', [
            'nik' => '7311023333330003',
            'status_verifikasi' => 'terverifikasi',
        ]);
    }

    public function test_admin_can_update_citizen(): void
    {
        $citizen = User::factory()->create([
            'role' => 'masyarakat',
            'nama' => 'Nama Lama',
            'no_wa' => '081111111111',
            'desa_kelurahan' => 'Palanro',
            'alamat' => 'Alamat Lama',
        ]);
        Masyarakat::create([
            'user_id' => $citizen->id_user,
            'nik' => '7311024444440004',
            'status_verifikasi' => 'perlu_validasi',
        ]);

        $response = $this->withCookie('jwt_token', $this->adminJwt)
            ->put(route('admin.citizens.update', $citizen->id_user), [
                'nama' => 'Nama Baru Diperbarui',
                'nik' => '7311024444440004',
                'email' => 'nama.baru@example.com',
                'no_wa' => '082222222222',
                'desa_kelurahan' => 'Nepo',
                'alamat' => 'Alamat Baru RT 03',
                'status_verifikasi' => 'terverifikasi',
                'pekerjaan' => 'PNS Guru',
            ]);

        $response->assertRedirect(route('admin.citizens'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('users', [
            'id_user' => $citizen->id_user,
            'nama' => 'Nama Baru Diperbarui',
            'desa_kelurahan' => 'Nepo',
            'no_wa' => '082222222222',
        ]);

        $this->assertDatabaseHas('masyarakat', [
            'user_id' => $citizen->id_user,
            'status_verifikasi' => 'terverifikasi',
        ]);
    }

    public function test_admin_can_toggle_citizen_verification(): void
    {
        $citizen = User::factory()->create(['role' => 'masyarakat', 'nama' => 'Hasnah']);
        $masyarakat = Masyarakat::create([
            'user_id' => $citizen->id_user,
            'nik' => '7311025555550005',
            'status_verifikasi' => 'perlu_validasi',
        ]);

        // Toggle to terverifikasi
        $response = $this->withCookie('jwt_token', $this->adminJwt)
            ->post(route('admin.citizens.toggle-verify', $citizen->id_user));

        $response->assertRedirect();
        $this->assertDatabaseHas('masyarakat', [
            'user_id' => $citizen->id_user,
            'status_verifikasi' => 'terverifikasi',
        ]);

        // Toggle back to perlu_validasi
        $response2 = $this->withCookie('jwt_token', $this->adminJwt)
            ->post(route('admin.citizens.toggle-verify', $citizen->id_user));

        $response2->assertRedirect();
        $this->assertDatabaseHas('masyarakat', [
            'user_id' => $citizen->id_user,
            'status_verifikasi' => 'perlu_validasi',
        ]);
    }

    public function test_admin_can_delete_citizen(): void
    {
        $citizen = User::factory()->create(['role' => 'masyarakat', 'nama' => 'Hapus Saya']);
        Masyarakat::create([
            'user_id' => $citizen->id_user,
            'nik' => '7311026666660006',
            'status_verifikasi' => 'perlu_validasi',
        ]);

        $response = $this->withCookie('jwt_token', $this->adminJwt)
            ->delete(route('admin.citizens.destroy', $citizen->id_user));

        $response->assertRedirect();
        $this->assertDatabaseMissing('users', ['id_user' => $citizen->id_user]);
        $this->assertDatabaseMissing('masyarakat', ['user_id' => $citizen->id_user]);
    }

    public function test_admin_can_export_citizens_csv(): void
    {
        $response = $this->withCookie('jwt_token', $this->adminJwt)
            ->get(route('admin.citizens.export'));

        $response->assertStatus(200);
        $this->assertTrue(str_contains($response->headers->get('content-type', ''), 'text/csv'));
    }

    public function test_citizen_can_login_with_nik(): void
    {
        $citizen = User::factory()->create([
            'role' => 'masyarakat',
            'nama' => 'Irfan Jaya',
            'email' => 'irfan@example.com',
            'password' => Hash::make('rahasia123'),
        ]);
        Masyarakat::create([
            'user_id' => $citizen->id_user,
            'nik' => '7311027777770007',
            'status_verifikasi' => 'terverifikasi',
        ]);

        $response = $this->post(route('login.submit'), [
            'identity' => '7311027777770007',
            'password' => 'rahasia123',
        ]);

        $response->assertRedirect(route('home'));
        $response->assertCookie('jwt_token');
        $this->assertAuthenticatedAs($citizen);
    }

    public function test_citizen_can_register_new_account(): void
    {
        Storage::fake('public');

        $response = $this->post(route('register.submit'), [
            'nama' => 'Rini Astuti',
            'username' => 'riniastuti',
            'alamat_email' => 'rini.astuti@example.com',
            'no_wa' => '085211223344',
            'nik' => '7311028888880008',
            'desa_kelurahan' => 'Cilellang',
            'alamat' => 'Dusun Cilellang Tengah RT 02',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'foto_ktp' => UploadedFile::fake()->image('ktp_rini.jpg', 600, 400),
        ]);

        $response->assertRedirect(route('home'));
        $response->assertCookie('jwt_token');

        $this->assertDatabaseHas('users', [
            'email' => 'rini.astuti@example.com',
            'nama' => 'Rini Astuti',
            'role' => 'masyarakat',
        ]);

        $user = User::where('email', 'rini.astuti@example.com')->first();
        $this->assertNotNull($user);

        $this->assertDatabaseHas('masyarakat', [
            'user_id' => $user->id_user,
            'nik' => '7311028888880008',
            'status_verifikasi' => 'perlu_validasi',
        ]);

        $masyarakat = $user->masyarakat;
        $this->assertNotNull($masyarakat->foto_ktp);
        Storage::disk('public')->assertExists($masyarakat->foto_ktp);
    }

    public function test_admin_citizens_page_resolves_ktp_url_without_double_storage_prefix(): void
    {
        $citizenProfile = User::factory()->create([
            'role' => 'masyarakat',
            'nama' => 'Warga Upload Profil',
        ]);
        Masyarakat::create([
            'user_id' => $citizenProfile->id_user,
            'nik' => '7311029999990001',
            'foto_ktp' => '/storage/ktp/sample-profile-ktp.png',
            'status_verifikasi' => 'perlu_validasi',
        ]);

        $citizenRegister = User::factory()->create([
            'role' => 'masyarakat',
            'nama' => 'Warga Upload Register',
        ]);
        Masyarakat::create([
            'user_id' => $citizenRegister->id_user,
            'nik' => '7311029999990002',
            'foto_ktp' => 'masyarakat/ktp/sample-register-ktp.jpg',
            'status_verifikasi' => 'perlu_validasi',
        ]);

        $response = $this->withCookie('jwt_token', $this->adminJwt)
            ->get(route('admin.citizens'));

        $response->assertStatus(200);
        $response->assertDontSee('/storage//storage/', false);
        $response->assertDontSee('/storage/storage/', false);
        $response->assertSee('/storage/ktp/sample-profile-ktp.png', false);
        $response->assertSee('/storage/masyarakat/ktp/sample-register-ktp.jpg', false);
        $response->assertSee('Buka Tab Baru');
    }
}

