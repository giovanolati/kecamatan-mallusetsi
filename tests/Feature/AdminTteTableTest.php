<?php

namespace Tests\Feature;

use App\Models\ElectronicSignature;
use App\Models\Profile;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminTteTableTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;
    protected ElectronicSignature $signature;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');

        Profile::create([
            'history' => 'Sejarah Mallusetasi',
            'vision' => 'Visi Mallusetasi',
            'mission' => 'Misi Mallusetasi',
            'total_population' => 25000,
            'camat_name' => 'Cakke, S.Kom',
            'camat_nip' => '198105142006041014',
        ]);

        $this->admin = User::create([
            'name' => 'Admin Mallusetasi',
            'email' => 'admin@mallusetasi.go.id',
            'role' => 'admin',
            'password' => Hash::make('password'),
        ]);

        $this->signature = ElectronicSignature::create([
            'tte_id' => 'TTE-MLS-20261122-7S5D',
            'letter_number' => '400.8.1/01a1f78b-253f-73d4-9872-00d0879e6a3e/Kec. Mallusetasi',
            'letter_title' => 'Surat Rekomendasi Izin Usaha',
            'applicant_name' => 'Euanggelion Kodo Todingan',
            'applicant_nik' => '7311021205950001',
            'signer_name' => 'Cakke, S.Kom',
            'signer_position' => 'Camat Mallusetasi',
            'signer_nip' => '198105142006041014',
            'workUnit' => 'Kecamatan Mallusetasi',
            'institution' => 'Pemerintah Kabupaten Barru',
            'signed_at' => now(),
            'sha256_hash' => '20772f039b732701abcdef1234567890abcdef1234567890abcdef1234567890ab',
            'file_size' => 222720,
            'pdf_path' => 'tte_documents/signed/TTE-MLS-20261122-7S5D.pdf',
            'status' => 'valid',
            'certification_authority' => 'Pemerintah Kabupaten Barru',
        ]);
    }

    public function test_admin_tte_table_has_exactly_four_columns_and_view_detail(): void
    {
        $response = $this->actingAs($this->admin)->withSession(['tte_access_unlocked' => true])->get(route('admin.tte.index'));

        $response->assertStatus(200);

        // Header tabel hanya 4 kolom
        $response->assertSee('Nomor &amp; Perihal Surat', false);
        $response->assertSee('Waktu Penandatanganan');
        $response->assertSee('Status Keabsahan');
        $response->assertSee('Aksi');

        // Kolom lama yang dihilangkan dari header tabel
        $content = $response->getContent();
        $this->assertStringNotContainsString('ID TTE &amp; QR', $content);
        $this->assertStringNotContainsString('ID TTE & QR', $content);
        $this->assertStringNotContainsString('<th class="py-3.5 px-6">Penandatangan</th>', $content);
        $this->assertStringNotContainsString('<th class="py-3.5 px-6">Nilai Hash SHA-256</th>', $content);

        // Memastikan tombol View Detail ada di tabel
        $response->assertSee('View Detail');
        $response->assertSee('TTE-MLS-20261122-7S5D');

        // Memastikan badge status bersih tanpa icon dan tanpa dot pulse (no ai-slop)
        $response->assertSee('Sah &amp; Valid', false);
        $response->assertDontSee('<span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span>', false);
        $response->assertDontSee('fa-circle-check text-emerald-600', false);

        // Memastikan modal View Detail berisi data penandatangan Camat, hash SHA-256, dan QR Code
        $response->assertSee('Rincian Tanda Tangan Elektronik (TTE)');
        $response->assertSee('Pejabat Penandatangan (Camat Mallusetasi)');
        $response->assertSee('Nilai Hash Kriptografi SHA-256');
        $response->assertSee('Pindai untuk verifikasi');
    }

    public function test_admin_tte_search_and_status_filter_work_together_accurately(): void
    {
        // Buat data tambahan: 1 valid berbeda nama, 1 revoked dengan kata kunci yang sama
        ElectronicSignature::create([
            'tte_id' => 'TTE-MLS-20261123-AA11',
            'letter_number' => '400.8.1/002/Kec. Mallusetasi',
            'letter_title' => 'Surat Keterangan Domisili Usaha',
            'applicant_name' => 'Budi Santoso',
            'applicant_nik' => '7311021205950002',
            'signer_name' => 'Cakke, S.Kom',
            'signer_position' => 'Camat Mallusetasi',
            'signer_nip' => '198105142006041014',
            'signed_at' => now()->subHour(),
            'sha256_hash' => str_repeat('a', 64),
            'file_size' => 150000,
            'pdf_path' => 'tte_documents/signed/TTE-MLS-20261123-AA11.pdf',
            'status' => 'valid',
            'certification_authority' => 'Pemerintah Kabupaten Barru',
        ]);

        ElectronicSignature::create([
            'tte_id' => 'TTE-MLS-20261124-REV9',
            'letter_number' => '400.8.1/003/Kec. Mallusetasi',
            'letter_title' => 'Surat Rekomendasi Izin Usaha Lama',
            'applicant_name' => 'Andi Wijaya',
            'applicant_nik' => '7311021205950003',
            'signer_name' => 'Cakke, S.Kom',
            'signer_position' => 'Camat Mallusetasi',
            'signer_nip' => '198105142006041014',
            'signed_at' => now()->subHours(2),
            'sha256_hash' => str_repeat('b', 64),
            'file_size' => 160000,
            'pdf_path' => 'tte_documents/signed/TTE-MLS-20261124-REV9.pdf',
            'status' => 'revoked',
            'revoked_at' => now(),
            'revocation_reason' => 'Revisi data pemohon',
            'certification_authority' => 'Pemerintah Kabupaten Barru',
        ]);

        // 1. Kombinasi q="Izin Usaha" + status="valid" hanya menampilkan dokumen valid yang cocok
        $validResponse = $this->actingAs($this->admin)->withSession(['tte_access_unlocked' => true])->get(route('admin.tte.index', [
            'q' => 'Izin Usaha',
            'status' => 'valid',
        ]));

        $validResponse->assertStatus(200);
        $validResponse->assertSee('TTE-MLS-20261122-7S5D');
        $validResponse->assertDontSee('TTE-MLS-20261124-REV9');
        $validResponse->assertDontSee('TTE-MLS-20261123-AA11');

        // 2. Kombinasi q="Izin Usaha" + status="revoked" hanya menampilkan dokumen dicabut yang cocok
        $revokedResponse = $this->actingAs($this->admin)->withSession(['tte_access_unlocked' => true])->get(route('admin.tte.index', [
            'q' => 'Izin Usaha',
            'status' => 'revoked',
        ]));

        $revokedResponse->assertStatus(200);
        $revokedResponse->assertSee('TTE-MLS-20261124-REV9');
        $revokedResponse->assertDontSee('TTE-MLS-20261122-7S5D');
        $revokedResponse->assertDontSee('TTE-MLS-20261123-AA11');

        // 3. Kombinasi dengan header AJAX live search juga mengembalikan hasil yang sesuai
        $ajaxResponse = $this->actingAs($this->admin)->withSession(['tte_access_unlocked' => true])
            ->withHeaders(['X-Requested-With' => 'XMLHttpRequest'])
            ->get(route('admin.tte.index', [
                'q' => 'Budi Santoso',
                'status' => 'valid',
            ]));

        $ajaxResponse->assertStatus(200);
        $ajaxResponse->assertSee('TTE-MLS-20261123-AA11');
        $ajaxResponse->assertDontSee('TTE-MLS-20261122-7S5D');
        $ajaxResponse->assertDontSee('TTE-MLS-20261124-REV9');
    }
}
