<?php

namespace Tests\Feature;

use App\Models\Masyarakat;
use App\Models\User;
use App\Services\JwtAuthService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AccountProfileTest extends TestCase
{
    use RefreshDatabase;

    protected JwtAuthService $jwtService;

    protected function setUp(): void
    {
        parent::setUp();
        $this->jwtService = app(JwtAuthService::class);
    }

    /**
     * Helper untuk membuat user dan melampirkan cookie JWT
     */
    protected function authenticateUser(array $attributes = []): array
    {
        $user = User::factory()->create(array_merge([
            'role' => 'masyarakat',
            'nama' => 'Budi Santoso',
            'name' => 'budisantoso',
            'email' => 'budi@example.com',
            'no_wa' => '081234567890',
            'desa_kelurahan' => 'Palanro',
            'rt' => '001',
            'rw' => '002',
            'alamat' => 'Jl. Poros Palanro No. 10',
            'pekerjaan' => 'Wiraswasta',
        ], $attributes));

        $token = $this->jwtService->generateToken($user);
        $cookie = [$this->jwtService->getCookieName() => $token];

        return [$user, $token, $cookie];
    }

    public function test_tamu_tidak_bisa_mengakses_halaman_profil(): void
    {
        $response = $this->get('/akun/profil');

        $response->assertRedirect('/login');
    }

    public function test_pengguna_terautentikasi_dapat_melihat_halaman_profil(): void
    {
        [$user, , $cookies] = $this->authenticateUser();

        $response = $this->withCookies($cookies)->get('/akun/profil');

        $response->assertStatus(200);
        $response->assertSee('Budi Santoso');
        $response->assertSee('budi@example.com');
        $response->assertSee('Palanro');
    }

    public function test_pengguna_dapat_memperbarui_data_profil_dengan_sukses(): void
    {
        [$user, , $cookies] = $this->authenticateUser();

        $updateData = [
            'nama' => 'Budi Santoso Updated',
            'username' => 'budinew',
            'email' => 'budi.new@example.com',
            'no_wa' => '089876543210',
            'pekerjaan' => 'PNS Kecamatan',
            'desa' => 'Mallawa',
            'rt' => '005',
            'rw' => '003',
            'alamat' => 'Jl. Pendidikan No. 45, Mallawa',
        ];

        $response = $this->withCookies($cookies)->post('/akun/profil', $updateData);

        $response->assertRedirect('/akun/profil');
        $response->assertSessionHas('success', 'Perubahan profil berhasil disimpan.');

        $user->refresh();
        $this->assertEquals('Budi Santoso Updated', $user->nama);
        $this->assertEquals('budinew', $user->name);
        $this->assertEquals('budi.new@example.com', $user->email);
        $this->assertEquals('089876543210', $user->no_wa);
        $this->assertEquals('PNS Kecamatan', $user->pekerjaan);
        $this->assertEquals('Mallawa', $user->desa_kelurahan);
        $this->assertEquals('005', $user->rt);
        $this->assertEquals('003', $user->rw);
        $this->assertEquals('Jl. Pendidikan No. 45, Mallawa', $user->alamat);
    }

    public function test_pengguna_dapat_mengunggah_foto_profil_baru(): void
    {
        Storage::fake('public');
        [$user, , $cookies] = $this->authenticateUser();

        $file = UploadedFile::fake()->image('avatar.jpg', 300, 300);

        $response = $this->withCookies($cookies)->post('/akun/profil', [
            'nama' => $user->nama,
            'email' => $user->email,
            'foto' => $file,
        ]);

        $response->assertRedirect('/akun/profil');
        $user->refresh();

        $this->assertNotNull($user->avatar);
        $this->assertStringStartsWith('/storage/avatars/', $user->avatar);

        $storedPath = str_replace('/storage/', '', $user->avatar);
        Storage::disk('public')->assertExists($storedPath);
    }

    public function test_pengguna_dapat_menghapus_foto_profil(): void
    {
        Storage::fake('public');
        [$user, , $cookies] = $this->authenticateUser([
            'avatar' => '/storage/avatars/temp.jpg',
        ]);
        Storage::disk('public')->put('avatars/temp.jpg', 'fake content');

        $response = $this->withCookies($cookies)->post('/akun/profil', [
            'nama' => $user->nama,
            'email' => $user->email,
            'delete_foto' => '1',
        ]);

        $response->assertRedirect('/akun/profil');
        $user->refresh();

        $this->assertNull($user->avatar);
        Storage::disk('public')->assertMissing('avatars/temp.jpg');
    }

    public function test_pengguna_dapat_mengisi_nik_pertama_kali(): void
    {
        [$user, , $cookies] = $this->authenticateUser();
        $this->assertNull($user->masyarakat);

        $response = $this->withCookies($cookies)->post('/akun/profil', [
            'nama' => $user->nama,
            'email' => $user->email,
            'nik' => '7311021234560002',
        ]);

        $response->assertRedirect('/akun/profil');
        $user->refresh();

        $this->assertNotNull($user->masyarakat);
        $this->assertEquals('7311021234560002', $user->masyarakat->nik);
        $this->assertEquals('perlu_validasi', $user->masyarakat->status_verifikasi);
    }

    public function test_validasi_gagal_jika_nama_atau_email_kosong(): void
    {
        [$user, , $cookies] = $this->authenticateUser();

        $response = $this->withCookies($cookies)->post('/akun/profil', [
            'nama' => '',
            'email' => '',
        ]);

        $response->assertSessionHasErrors(['nama', 'email']);
    }

    public function test_validasi_gagal_jika_email_sudah_digunakan_oleh_user_lain(): void
    {
        User::factory()->create([
            'email' => 'other@example.com',
            'alamat_email' => 'other@example.com',
        ]);

        [$user, , $cookies] = $this->authenticateUser();

        $response = $this->withCookies($cookies)->post('/akun/profil', [
            'nama' => $user->nama,
            'email' => 'other@example.com',
        ]);

        $response->assertSessionHasErrors(['email']);
    }

    public function test_pembaruan_profil_via_api_mengembalikan_json(): void
    {
        [$user, , $cookies] = $this->authenticateUser();

        $response = $this->withCookies($cookies)
            ->withHeaders(['Accept' => 'application/json'])
            ->post('/akun/profil', [
                'nama' => 'Budi API JSON',
                'email' => $user->email,
            ]);

        $response->assertStatus(200);
        $response->assertJson([
            'status' => 'success',
            'message' => 'Profil Anda berhasil diperbarui.',
        ]);
        $response->assertJsonStructure(['status', 'message', 'user', 'token']);
    }

    public function test_pengguna_dapat_mengunggah_dan_menghapus_foto_ktp_pada_profil_pribadi(): void
    {
        Storage::fake('public');
        [$user, , $cookies] = $this->authenticateUser();

        $ktpFile = UploadedFile::fake()->image('ktp-warga.jpg', 800, 500);

        $uploadResponse = $this->withCookies($cookies)->post('/akun/profil', [
            'nama' => $user->nama,
            'email' => $user->email,
            'foto_ktp' => $ktpFile,
        ]);

        $uploadResponse->assertRedirect('/akun/profil');
        $uploadResponse->assertSessionHas('success');

        $user->refresh();
        $this->assertNotNull($user->masyarakat);
        $this->assertNotNull($user->masyarakat->foto_ktp);
        $this->assertStringStartsWith('/storage/ktp/', $user->masyarakat->foto_ktp);

        $storedPath = str_replace('/storage/', '', $user->masyarakat->foto_ktp);
        Storage::disk('public')->assertExists($storedPath);

        // Uji hapus foto KTP
        $deleteResponse = $this->withCookies($cookies)->post('/akun/profil', [
            'nama' => $user->nama,
            'email' => $user->email,
            'delete_foto_ktp' => '1',
        ]);

        $deleteResponse->assertRedirect('/akun/profil');
        $user->refresh();
        $this->assertNull($user->masyarakat->foto_ktp);
        Storage::disk('public')->assertMissing($storedPath);
    }
}

