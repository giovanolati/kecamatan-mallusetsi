<?php

namespace Tests\Feature;

use App\Models\ElectronicSignature;
use App\Models\Profile;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ElectronicSignatureTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;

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
    }

    public function test_admin_can_access_tte_management_page(): void
    {
        $response = $this->actingAs($this->admin)->withSession(['tte_access_unlocked' => true])->get(route('admin.tte.index'));
        $response->assertStatus(200);
        $response->assertSee('Tanda Tangan Elektronik');
    }

    public function test_admin_can_sign_document_with_content_generating_unique_tte_and_real_sha256(): void
    {
        $response = $this->actingAs($this->admin)->post(route('admin.tte.store'), [
            'letter_number' => '000.1.4/001/Kec.MLS/2026',
            'letter_title' => 'Surat Undangan Rapat Koordinasi Wilayah',
            'applicant_name' => 'Kepala Desa & Lurah se-Kecamatan Mallusetasi',
            'document_source' => 'create_naskah',
            'letter_content' => 'Sehubungan dengan persiapan penilaian desa percontohan, diharapkan kehadiran seluruh Kepala Desa...',
            'notes' => 'Naskah dinas resmi',
            'tte_pin' => '123456',
        ]);

        $response->assertRedirect(route('admin.tte.index'));

        $this->assertDatabaseCount('electronic_signatures', 1);

        $signature = ElectronicSignature::first();
        $this->assertNotNull($signature);
        $this->assertStringStartsWith('TTE-MLS-', $signature->tte_id);
        $this->assertEquals('Cakke, S.Kom', $signature->signer_name);
        $this->assertEquals('198105142006041014', $signature->signer_nip);
        $this->assertEquals('Camat Mallusetasi', $signature->signer_position);
        $this->assertEquals('Kecamatan Mallusetasi', $signature->work_unit);
        $this->assertEquals('Pemerintah Kabupaten Barru', $signature->institution);
        $this->assertEquals('000.1.4/001/Kec.MLS/2026', $signature->letter_number);
        $this->assertEquals('valid', $signature->status);
        $this->assertEquals(64, strlen($signature->sha256_hash));

        // Verifikasi fisik file tersimpan di storage fake
        Storage::disk('public')->assertExists($signature->pdf_path);
    }

    public function test_subsequent_documents_generate_distinct_tte_ids_and_hashes_without_overwriting(): void
    {
        // Buat Dokumen 1
        $this->actingAs($this->admin)->post(route('admin.tte.store'), [
            'letter_number' => '000.1.4/001/Kec.MLS/2026',
            'letter_title' => 'Surat Pertama',
            'document_source' => 'create_naskah',
            'letter_content' => 'Isi surat pertama...',
            'tte_pin' => '123456',
        ]);

        $doc1 = ElectronicSignature::first();

        // Buat Dokumen 2
        $this->actingAs($this->admin)->post(route('admin.tte.store'), [
            'letter_number' => '000.1.4/002/Kec.MLS/2026',
            'letter_title' => 'Surat Kedua',
            'document_source' => 'create_naskah',
            'letter_content' => 'Isi surat kedua dengan teks yang berbeda...',
            'tte_pin' => '123456',
        ]);

        $this->assertDatabaseCount('electronic_signatures', 2);

        $doc2 = ElectronicSignature::where('letter_number', '000.1.4/002/Kec.MLS/2026')->first();

        // Pastikan ID TTE berbeda
        $this->assertNotEquals($doc1->tte_id, $doc2->tte_id);

        // Pastikan Hash SHA-256 berbeda
        $this->assertNotEquals($doc1->sha256_hash, $doc2->sha256_hash);

        // Pastikan dokumen 1 masih tersimpan di storage dan database
        Storage::disk('public')->assertExists($doc1->pdf_path);
        Storage::disk('public')->assertExists($doc2->pdf_path);

        // Akses verifikasi dokumen 1 harus menampilkan info dokumen 1
        $response1 = $this->get(route('verify-tte', ['hash' => $doc1->tte_id]));
        $response1->assertStatus(200);
        $response1->assertSee($doc1->tte_id);
        $response1->assertSee($doc1->sha256_hash);
        $response1->assertDontSee($doc2->sha256_hash);

        // Akses verifikasi dokumen 2 harus menampilkan info dokumen 2
        $response2 = $this->get(route('verify-tte', ['hash' => $doc2->tte_id]));
        $response2->assertStatus(200);
        $response2->assertSee($doc2->tte_id);
        $response2->assertSee($doc2->sha256_hash);
        $response2->assertDontSee($doc1->sha256_hash);
    }

    public function test_public_verification_displays_all_required_government_metadata(): void
    {
        $signature = ElectronicSignature::create([
            'tte_id' => 'TTE-MLS-20261120-TEST',
            'letter_number' => '400.8.1/045/Kec.MLS/2026',
            'letter_title' => 'Surat Rekomendasi Nikah',
            'applicant_name' => 'Ahmad Dahlan',
            'applicant_nik' => '7311021205950001',
            'signer_name' => 'Cakke, S.Kom',
            'signer_position' => 'Camat Mallusetasi',
            'signer_nip' => '198105142006041014',
            'work_unit' => 'Kecamatan Mallusetasi',
            'institution' => 'Pemerintah Kabupaten Barru',
            'signed_at' => now(),
            'sha256_hash' => hash('sha256', 'dummy document content'),
            'file_size' => 124500,
            'pdf_path' => 'tte_documents/signed/dummy.pdf',
            'status' => 'valid',
            'certification_authority' => 'Pemerintah Kabupaten Barru',
        ]);

        $response = $this->get(route('verify-tte', ['hash' => $signature->tte_id]));

        $response->assertStatus(200);
        // Metadata yang wajib muncul sesuai permintaan pengguna:
        $response->assertSee('Cakke, S.Kom');
        $response->assertSee('Camat Mallusetasi');
        $response->assertSee('Kecamatan Mallusetasi');
        $response->assertSee('Pemerintah Kabupaten Barru');
        $response->assertSee('198105142006041014');
        $response->assertSee($signature->sha256_hash);
        $response->assertSee('Terverifikasi Sah');

        // Pastikan navigasi, footer, dan dasar hukum tidak muncul di halaman TTE
        $response->assertDontSee('<nav class="sticky-navbar', false);
        $response->assertDontSee('<footer', false);
        $response->assertDontSee('Dasar Hukum &amp; Ketentuan Legalitas', false);
        $response->assertDontSee('IDENTITAS NASKAH DINAS', false);
    }

    public function test_live_file_integrity_check_validates_authentic_file_and_detects_tampered_file(): void
    {
        // 1. Buat file asli
        $content = "%PDF-1.4\n1 0 obj\n<<>>\nendobj\ntrailer\n<<>>\n%%EOF";
        $realHash = hash('sha256', $content);

        $signature = ElectronicSignature::create([
            'tte_id' => 'TTE-MLS-20261120-AUTH',
            'letter_number' => '000.1.4/099/Kec.MLS/2026',
            'letter_title' => 'Surat Asli',
            'signer_name' => 'Cakke, S.Kom',
            'signer_position' => 'Camat Mallusetasi',
            'signer_nip' => '198105142006041014',
            'work_unit' => 'Kecamatan Mallusetasi',
            'institution' => 'Pemerintah Kabupaten Barru',
            'signed_at' => now(),
            'sha256_hash' => $realHash,
            'status' => 'valid',
        ]);

        // 2. Uji upload file asli yang persis sama
        $authenticFile = UploadedFile::fake()->createWithContent('surat_asli.pdf', $content);

        $responseValid = $this->postJson(route('verify-tte.check-integrity'), [
            'document' => $authenticFile,
            'tte_id' => $signature->tte_id,
        ]);

        $responseValid->assertStatus(200);
        $responseValid->assertJson([
            'success' => true,
            'is_valid' => true,
            'status' => 'ASLI & VALID',
            'recorded_hash' => $realHash,
            'uploaded_hash' => $realHash,
        ]);

        // 3. Uji upload file yang telah dimodifikasi (ada tambahan 1 byte saja)
        $tamperedContent = $content . "\n% modified by attacker";
        $tamperedHash = hash('sha256', $tamperedContent);
        $tamperedFile = UploadedFile::fake()->createWithContent('surat_palsu.pdf', $tamperedContent);

        $responseInvalid = $this->postJson(route('verify-tte.check-integrity'), [
            'document' => $tamperedFile,
            'tte_id' => $signature->tte_id,
        ]);

        $responseInvalid->assertStatus(200);
        $responseInvalid->assertJson([
            'success' => true,
            'is_valid' => false,
            'status' => 'TELAH DIMODIFIKASI / TIDAK COCOK',
            'recorded_hash' => $realHash,
            'uploaded_hash' => $tamperedHash,
        ]);
    }

    public function test_admin_can_revoke_electronic_signature(): void
    {
        $signature = ElectronicSignature::create([
            'tte_id' => 'TTE-MLS-20261120-REVOKED',
            'letter_number' => '000.1.4/100/Kec.MLS/2026',
            'letter_title' => 'Surat Yang Dibatalkan',
            'signer_name' => 'Cakke, S.Kom',
            'signer_position' => 'Camat Mallusetasi',
            'signer_nip' => '198105142006041014',
            'work_unit' => 'Kecamatan Mallusetasi',
            'institution' => 'Pemerintah Kabupaten Barru',
            'signed_at' => now(),
            'sha256_hash' => hash('sha256', 'revoked document'),
            'status' => 'valid',
        ]);

        $response = $this->actingAs($this->admin)->post(route('admin.tte.revoke', $signature->id_signature), [
            'revocation_reason' => 'Ada kekeliruan data pemohon dan nomor perizinan.',
            'tte_pin' => '123456',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('electronic_signatures', [
            'id_signature' => $signature->id_signature,
            'status' => 'revoked',
            'revocation_reason' => 'Ada kekeliruan data pemohon dan nomor perizinan.',
        ]);

        // Periksa halaman publik
        $publicResponse = $this->get(route('verify-tte', ['hash' => $signature->tte_id]));
        $publicResponse->assertStatus(200);
        $publicResponse->assertSee('Tanda Tangan Elektronik Telah Dicabut');
        $publicResponse->assertSee('Ada kekeliruan data pemohon dan nomor perizinan.');
    }

    public function test_admin_can_download_signed_pdf(): void
    {
        Storage::disk('public')->put('tte_documents/signed/test.pdf', '%PDF-1.4 test');

        $signature = ElectronicSignature::create([
            'tte_id' => 'TTE-MLS-20261120-DOWN',
            'letter_number' => '000.1.4/101/Kec.MLS/2026',
            'letter_title' => 'Surat Pengunduhan',
            'signer_name' => 'Cakke, S.Kom',
            'signer_position' => 'Camat Mallusetasi',
            'signer_nip' => '198105142006041014',
            'work_unit' => 'Kecamatan Mallusetasi',
            'institution' => 'Pemerintah Kabupaten Barru',
            'signed_at' => now(),
            'sha256_hash' => hash('sha256', '%PDF-1.4 test'),
            'pdf_path' => 'tte_documents/signed/test.pdf',
            'status' => 'valid',
        ]);

        $response = $this->actingAs($this->admin)->withSession(['tte_access_unlocked' => true])->get(route('admin.tte.download-pdf', $signature->id_signature));
        $response->assertStatus(200);
        $this->assertEquals('application/pdf', $response->headers->get('content-type'));
    }
}
