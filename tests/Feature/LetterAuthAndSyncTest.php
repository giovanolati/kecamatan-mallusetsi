<?php

namespace Tests\Feature;

use App\Models\LetterRequest;
use App\Models\Masyarakat;
use App\Models\User;
use App\Models\Village;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class LetterAuthAndSyncTest extends TestCase
{
    use RefreshDatabase;

    protected Village $village;
    protected User $admin;
    protected User $citizen;

    protected function setUp(): void
    {
        parent::setUp();

        $this->village = Village::create([
            'name' => 'Palanro',
            'type' => 'Kelurahan',
            'code' => '7310050004',
            'population_count' => 5200,
            'head_name' => 'H. Basri, S.Sos',
        ]);

        $this->admin = User::create([
            'name' => 'Admin Kecamatan',
            'email' => 'admin@mallusetasi.go.id',
            'role' => 'admin',
            'password' => Hash::make('password'),
        ]);

        $this->citizen = User::create([
            'name' => 'Andi Warga',
            'nama' => 'Andi Warga',
            'email' => 'warga@mallusetasi.go.id',
            'no_wa' => '081242334455',
            'alamat' => 'Jl. Poros Palanro No. 12',
            'desa_kelurahan' => 'Kelurahan Palanro',
            'role' => 'masyarakat',
            'password' => Hash::make('password'),
        ]);

        Masyarakat::create([
            'user_id' => $this->citizen->id_user,
            'nik' => '7311021204980001',
            'status_verifikasi' => 'terverifikasi',
        ]);
        $this->citizen->load('masyarakat');
    }

    public function test_authenticated_citizen_with_complete_profile_can_submit_letter(): void
    {
        $response = $this->actingAs($this->citizen)->post(route('services.store'), [
            'service_type' => 'rekomendasi_nikah',
            'birth_place' => 'Palanro',
            'birth_date' => '1998-04-12',
            'religion' => 'Islam',
            'job' => 'Wiraswasta',
            'address' => 'Jl. Poros Palanro No. 12',
            'village_id' => $this->village->id,
            'marriage_location' => 'KUA Mallusetasi',
            'phone_number' => '081242334455',
        ]);

        $letter = LetterRequest::latest('id')->first();
        $this->assertNotNull($letter);
        $this->assertEquals($this->citizen->id_user, $letter->user_id);
        $this->assertEquals('7311021204980001', $letter->nik);
        $this->assertEquals('Andi Warga', $letter->applicant_name);
        $response->assertRedirect(route('services.track', ['code' => $letter->tracking_code]));
    }

    public function test_admin_can_access_letter_by_tracking_code_slug(): void
    {
        $letter = LetterRequest::create([
            'user_id' => $this->citizen->id_user,
            'tracking_code' => 'MLS-20261106-ABCD',
            'service_type' => 'rekomendasi_nikah',
            'applicant_name' => 'Andi Warga',
            'nik' => '7311021204980001',
            'birth_place' => 'Palanro',
            'birth_date' => '1998-04-12',
            'address' => 'Palanro',
            'village_id' => $this->village->id,
            'phone_number' => '081242334455',
            'status' => 'pending',
        ]);

        // Akses via tracking_code / slug
        $response = $this->actingAs($this->admin)->get("/admin/surat/{$letter->tracking_code}");
        $response->assertStatus(200);
        $response->assertSee('MLS-20261106-ABCD');
        $response->assertSee('Andi Warga');

        // Akses via numeric ID
        $responseId = $this->actingAs($this->admin)->get("/admin/surat/{$letter->id}");
        $responseId->assertStatus(200);
        $responseId->assertSee('MLS-20261106-ABCD');
    }

    public function test_citizen_history_displays_real_letter_and_complaint(): void
    {
        $letter = LetterRequest::create([
            'user_id' => $this->citizen->id_user,
            'tracking_code' => 'MLS-20261106-HIST',
            'service_type' => 'rekomendasi_nikah',
            'applicant_name' => 'Andi Warga',
            'nik' => '7311021204980001',
            'birth_place' => 'Palanro',
            'birth_date' => '1998-04-12',
            'address' => 'Palanro',
            'village_id' => $this->village->id,
            'phone_number' => '081242334455',
            'status' => 'processing',
        ]);

        $response = $this->actingAs($this->citizen)->get(route('account.history'));
        $response->assertStatus(200);
        $response->assertSee('MLS-20261106-HIST');
        $response->assertSee('Surat Rekomendasi Nikah');
        $response->assertSee('Sedang Diproses');
        $response->assertDontSee('SUR-2026-001'); // Memastikan data dummy lama sudah hilang
    }

    public function test_admin_can_access_create_offline_letter_page(): void
    {
        $response = $this->actingAs($this->admin)->get(route('admin.letters.create'));
        $response->assertStatus(200);
        $response->assertSee('Formulir Pendaftaran Surat Offline');
        $response->assertSee('1. Pilih Jenis Layanan Surat');
        $response->assertSee('2. Data Pemohon Rekomendasi Nikah');
        $response->assertSee('Kontak Pemohon');
        $response->assertSee('Alur Pelayanan Offline');
        $response->assertSee('Checklist Berkas Fisik Wajib');
        $response->assertSee('Palanro');
    }

    public function test_admin_can_submit_offline_rekomendasi_nikah_letter(): void
    {
        $response = $this->actingAs($this->admin)->post(route('admin.letters.store'), [
            'service_type' => 'rekomendasi_nikah',
            'applicant_name' => 'Warga Offline Mallu',
            'nik' => '7310051205900001',
            'birth_place' => 'Palanro',
            'birth_date' => '1990-05-12',
            'religion' => 'Islam',
            'job' => 'Petani',
            'address' => 'Lingkungan Palanro Timur',
            'village_id' => $this->village->id,
            'marriage_location' => 'KUA Mallusetasi',
            'phone_number' => '081299887766',
            'sub_type_note' => 'Didaftarkan di loket kecamatan',
        ]);

        $response->assertRedirect(route('admin.letters.index'));
        $response->assertSessionHas('success');

        $letter = LetterRequest::where('nik', '7310051205900001')->first();
        $this->assertNotNull($letter);
        $this->assertEquals('Warga Offline Mallu', $letter->applicant_name);
        $this->assertEquals('rekomendasi_nikah', $letter->service_type);
        $this->assertEquals('pending', $letter->status);
    }

    public function test_admin_can_submit_offline_izin_fasilitas_umum_letter(): void
    {
        $response = $this->actingAs($this->admin)->post(route('admin.letters.store'), [
            'service_type' => 'izin_fasilitas_umum',
            'applicant_name' => 'Panitia HUT Barru',
            'nik' => '7310051111880002',
            'village_id' => $this->village->id,
            'facility_type' => 'Lapangan Sepak Bola Palanro',
            'usage_date' => '2026-11-20',
            'usage_time' => '08:00 - 17:00 WITA',
            'facility_location' => 'Palanro, Mallusetasi',
            'purpose_description' => 'Turnamen sepak bola antar desa se-Kecamatan Mallusetasi',
            'phone_number' => '081233445566',
        ]);

        $response->assertRedirect(route('admin.letters.index'));
        $response->assertSessionHas('success');

        $letter = LetterRequest::where('applicant_name', 'Panitia HUT Barru')->first();
        $this->assertNotNull($letter);
        $this->assertEquals('izin_fasilitas_umum', $letter->service_type);
    }

    public function test_admin_offline_form_validation_returns_clear_indonesian_errors(): void
    {
        $response = $this->actingAs($this->admin)->post(route('admin.letters.store'), [
            'service_type' => 'rekomendasi_nikah',
            'applicant_name' => '', // kosong
            'nik' => '', // kosong
            'village_id' => '', // kosong
        ]);

        $response->assertSessionHasErrors([
            'applicant_name' => 'Nama lengkap pemohon wajib diisi.',
            'nik' => 'Nomor Induk Kependudukan (NIK) pemohon wajib diisi (16 digit).',
            'village_id' => 'Asal kelurahan atau desa warga wajib dipilih.',
        ]);
    }

    public function test_unverified_citizen_with_complete_profile_cannot_submit_letter(): void
    {
        $unverifiedUser = \App\Models\User::factory()->create([
            'role' => 'masyarakat',
            'name' => 'Warga Belum Verifikasi',
        ]);

        \App\Models\Masyarakat::create([
            'user_id' => $unverifiedUser->id,
            'nik' => '7310051111880099',
            'nama' => 'Warga Belum Verifikasi',
            'no_wa' => '081299887766',
            'desa_kelurahan' => $this->village->name,
            'alamat' => 'Jl. Poros Palanro No. 10',
            'pekerjaan' => 'Wiraswasta',
            'status_verifikasi' => 'perlu_validasi',
        ]);

        $indexResponse = $this->actingAs($unverifiedUser)->get(route('services.index'));
        $indexResponse->assertOk();
        $indexResponse->assertSee('Menunggu Verifikasi Admin Kecamatan');

        $storeResponse = $this->actingAs($unverifiedUser)->post(route('services.store'), [
            'service_type' => 'keterangan_usaha',
            'village_id' => $this->village->id,
            'phone_number' => '081299887766',
            'business_name' => 'Toko Harapan',
            'business_type' => 'Perdagangan',
            'business_address' => 'Palanro',
        ]);

        $storeResponse->assertRedirect(route('services.index'));
        $storeResponse->assertSessionHas('warning');
        $this->assertNull(LetterRequest::where('user_id', $unverifiedUser->id)->first());
    }

    public function test_admin_can_mark_citizen_needs_revision_with_note_and_citizen_sees_it(): void
    {
        $citizenUser = \App\Models\User::factory()->create([
            'role' => 'masyarakat',
            'name' => 'Warga Perlu Perbaikan',
            'nama' => 'Warga Perlu Perbaikan',
            'no_wa' => '081234567899',
            'desa_kelurahan' => $this->village->name,
            'alamat' => 'Jl. Melati No. 5',
            'pekerjaan' => 'Petani',
        ]);

        $masyarakat = \App\Models\Masyarakat::create([
            'user_id' => $citizenUser->id_user,
            'nik' => '7310051111880077',
            'status_verifikasi' => 'perlu_validasi',
        ]);

        $adminIndex = $this->actingAs($this->admin)->get(route('admin.citizens'));
        $adminIndex->assertOk();
        $adminIndex->assertDontSee('<th class="py-4 px-5">Status Verifikasi</th>', false);
        $adminIndex->assertDontSee('title="Tandai Perlu Perbaikan + Keterangan"', false);
        $adminIndex->assertSee('Perlu Perbaikan');

        $invalidEdit = $this->actingAs($this->admin)->put(route('admin.citizens.update', $citizenUser->id_user), [
            'nama' => 'Warga Perlu Perbaikan',
            'nik' => '7310051111880077',
            'desa_kelurahan' => $this->village->name,
            'no_wa' => '081234567899',
            'alamat' => 'Jl. Melati No. 5',
            'status_verifikasi' => 'perlu_perbaikan',
            'catatan_verifikasi' => '',
        ]);
        $invalidEdit->assertSessionHasErrors(['catatan_verifikasi']);

        $note = 'Foto KTP buram dan tidak terbaca, silakan unggah ulang foto KTP yang jelas.';
        $editResponse = $this->actingAs($this->admin)->put(route('admin.citizens.update', $citizenUser->id_user), [
            'nama' => 'Warga Perlu Perbaikan',
            'nik' => '7310051111880077',
            'desa_kelurahan' => $this->village->name,
            'no_wa' => '081234567899',
            'alamat' => 'Jl. Melati No. 5',
            'status_verifikasi' => 'perlu_perbaikan',
            'catatan_verifikasi' => $note,
        ]);
        $editResponse->assertRedirect(route('admin.citizens'));
        $editResponse->assertSessionHas('success');

        $masyarakat->refresh();
        $this->assertEquals('perlu_perbaikan', $masyarakat->status_verifikasi);
        $this->assertEquals($note, $masyarakat->catatan_verifikasi);

        $profileResponse = $this->actingAs($citizenUser)->get(route('account.profile'));
        $profileResponse->assertOk();
        $profileResponse->assertSee('Akun & Profil Anda Perlu Perbaikan', false);
        $profileResponse->assertSee($note);

        $servicesResponse = $this->actingAs($citizenUser)->get(route('services.index'));
        $servicesResponse->assertOk();
        $servicesResponse->assertSee('Akun Anda Perlu Perbaikan');
        $servicesResponse->assertSee($note);
    }

    public function test_public_letter_attachment_upload_visible_to_admin_and_generated_letter_status_is_locked(): void
    {
        \Illuminate\Support\Facades\Storage::fake('public');

        $file = \Illuminate\Http\UploadedFile::fake()->image('syarat-ktp.jpg');

        $response = $this->actingAs($this->citizen)->post(route('services.store'), [
            'service_type' => 'rekomendasi_nikah',
            'birth_place' => 'Barru',
            'birth_date' => '1999-05-10',
            'village_id' => $this->village->id,
            'phone_number' => '081234567890',
            'attachment' => $file,
        ]);

        $response->assertRedirect();

        $letter = LetterRequest::where('user_id', $this->citizen->id_user)->latest()->first();
        $this->assertNotNull($letter);
        $this->assertNotNull($letter->attachment_path);
        \Illuminate\Support\Facades\Storage::disk('public')->assertExists($letter->attachment_path);

        $showResponse = $this->actingAs($this->admin)->get(route('admin.letters.show', $letter->id));
        $showResponse->assertOk();
        $showResponse->assertSee('Berkas Lampiran / Persyaratan Pemohon');
        $showResponse->assertSee($letter->attachment_url, false);

        // Simulasikan surat sudah di-generate
        $letter->update([
            'status' => 'completed',
            'tte_hash' => hash('sha256', 'tte-test'),
            'pdf_file_path' => 'generated_letters/test.pdf',
        ]);

        $lockedStatusResponse = $this->actingAs($this->admin)->post(route('admin.letters.update-status', $letter->id), [
            'status' => 'pending',
        ]);
        $lockedStatusResponse->assertRedirect();
        $lockedStatusResponse->assertSessionHas('error');

        $letter->refresh();
        $this->assertEquals('completed', $letter->status);

        $lockedShowResponse = $this->actingAs($this->admin)->get(route('admin.letters.show', $letter->id));
        $lockedShowResponse->assertOk();
        $lockedShowResponse->assertSee('Status Terkunci (Sudah Di-generate)');
        $lockedShowResponse->assertDontSee('Edit Data Surat');

        $verifyTteResponse = $this->get(route('verify-tte', $letter->tte_hash));
        $verifyTteResponse->assertOk();
        $verifyTteResponse->assertSee('Nilai Hash');
        $verifyTteResponse->assertSee($letter->tte_hash);
        $verifyTteResponse->assertDontSee('SHA-256');
    }

    public function test_rejected_letter_revision_upload_works_and_hides_public_revision_notes(): void
    {
        \Illuminate\Support\Facades\Storage::fake('public');

        $letter = LetterRequest::create([
            'user_id' => $this->citizen->id_user,
            'tracking_code' => 'MLS-20261205-REV1',
            'service_type' => 'rekomendasi_nikah',
            'applicant_name' => $this->citizen->nama,
            'nik' => $this->citizen->nik,
            'birth_place' => 'Barru',
            'birth_date' => '1999-05-10',
            'religion' => 'Islam',
            'job' => 'Wiraswasta',
            'address' => 'Palanro',
            'village_id' => $this->village->id,
            'phone_number' => '081234567890',
            'status' => 'rejected',
            'rejection_reason' => 'Foto KTP belum jelas.',
            'revision_notes' => 'Catatan lama',
        ]);

        $editPage = $this->actingAs($this->citizen)->get(route('services.edit', $letter->tracking_code));
        $editPage->assertOk();
        $editPage->assertDontSee('Catatan / Rincian Perbaikan Anda');
        $editPage->assertDontSee('Info Perbaikan Sebelumnya');

        $newFile = \Illuminate\Http\UploadedFile::fake()->image('ktp-baru.png');
        $updateResponse = $this->actingAs($this->citizen)->post(route('services.update', $letter->tracking_code), [
            'applicant_name' => $this->citizen->nama,
            'nik' => $this->citizen->nik,
            'birth_place' => 'Barru',
            'birth_date' => '1999-05-10',
            'address' => 'Palanro',
            'village_id' => $this->village->id,
            'phone_number' => '081234567890',
            'attachment' => $newFile,
        ]);

        $updateResponse->assertRedirect(route('services.track', ['code' => $letter->tracking_code]));

        $letter->refresh();
        $this->assertEquals('pending', $letter->status);
        $this->assertNull($letter->pdf_file_path);
        $this->assertNotNull($letter->attachment_path);
        \Illuminate\Support\Facades\Storage::disk('public')->assertExists($letter->attachment_path);

        $trackPage = $this->get(route('services.track', ['code' => $letter->tracking_code]));
        $trackPage->assertOk();
        $trackPage->assertDontSee('Info Perbaikan Surat yang Diajukan');
    }

    public function test_admin_tte_page_requires_pin_and_revoke_requires_valid_pin(): void
    {
        $lockedPage = $this->actingAs($this->admin)->get(route('admin.tte.index'));
        $lockedPage->assertOk();
        $lockedPage->assertSee('tteAccessPinModal', false);
        $lockedPage->assertSee('Verifikasi &amp; Buka Halaman Tanda Tangan Elektronik (TTE)', false);

        $wrongPin = $this->actingAs($this->admin)->post(route('admin.tte.verify-access'), [
            'tte_pin' => '999999',
        ]);
        $wrongPin->assertRedirect();
        $wrongPin->assertSessionHas('tte_access_error');

        $rightPin = $this->actingAs($this->admin)->post(route('admin.tte.verify-access'), [
            'tte_pin' => '123456',
        ]);
        $rightPin->assertRedirect(route('admin.tte.index'));
        $rightPin->assertSessionHas('tte_access_unlocked', true);

        $unlockedPage = $this->actingAs($this->admin)->get(route('admin.tte.index'));
        $unlockedPage->assertOk();
        $unlockedPage->assertDontSee('id="tteAccessPinModal"', false);

        $sig = \App\Models\ElectronicSignature::create([
            'tte_id' => 'TTE-20261205-0001',
            'letter_number' => '000.1.4/001/Kec. Mallusetasi',
            'letter_title' => 'Surat Uji Cabut TTE',
            'signer_name' => 'Camat Mallusetasi',
            'signer_position' => 'Camat',
            'signed_at' => now(),
            'sha256_hash' => hash('sha256', 'tte-revoke-test'),
            'status' => 'valid',
        ]);

        $revokeWrongPin = $this->actingAs($this->admin)->post(route('admin.tte.revoke', $sig->id_signature), [
            'revocation_reason' => 'Kesalahan nomor surat',
            'tte_pin' => '000000',
        ]);
        $revokeWrongPin->assertRedirect();
        $revokeWrongPin->assertSessionHas('error');
        $sig->refresh();
        $this->assertEquals('valid', $sig->status);

        $revokeRightPin = $this->actingAs($this->admin)->post(route('admin.tte.revoke', $sig->id_signature), [
            'revocation_reason' => 'Kesalahan nomor surat',
            'tte_pin' => '123456',
        ]);
        $revokeRightPin->assertRedirect();
        $revokeRightPin->assertSessionHas('success');
        $sig->refresh();
        $this->assertEquals('revoked', $sig->status);
    }
}

