<?php

namespace Tests\Feature;

use App\Models\LetterRequest;
use App\Models\User;
use App\Models\Village;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class LetterRejectedEditTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;
    protected User $citizen;
    protected Village $village;

    protected function setUp(): void
    {
        parent::setUp();

        $this->village = Village::create([
            'name' => 'Palanro',
            'type' => 'Kelurahan',
            'population_count' => 5400,
            'head_name' => 'Muhammad Rusli, S.Sos',
        ]);

        $this->admin = User::create([
            'name' => 'Admin Mallusetasi',
            'email' => 'admin@mallusetasi.go.id',
            'role' => 'admin',
            'password' => Hash::make('password'),
        ]);

        $this->citizen = User::create([
            'name' => 'Warga Pemohon',
            'nama' => 'Warga Pemohon',
            'email' => 'warga.edit@mallusetasi.go.id',
            'role' => 'masyarakat',
            'password' => Hash::make('password'),
        ]);
    }

    public function test_when_letter_rejected_applicant_can_see_rejection_and_edit_button(): void
    {
        $letter = LetterRequest::create([
            'user_id' => $this->citizen->id_user,
            'tracking_code' => 'MLS-20261123-REJ1',
            'service_type' => 'rekomendasi_nikah',
            'applicant_name' => 'Ahmad Warga',
            'nik' => '7311021204980001',
            'birth_place' => 'Palanro',
            'birth_date' => '1998-05-10',
            'address' => 'Lingkungan Palanro Timur',
            'village_id' => $this->village->id_village,
            'phone_number' => '081234567890',
            'marriage_location' => 'KUA Mallusetasi',
            'status' => 'rejected',
            'admin_notes' => 'Foto KTP buram dan NIK tidak sesuai. Mohon perbaiki data.',
        ]);

        $response = $this->get(route('services.track', ['code' => $letter->tracking_code]));
        $response->assertOk();
        $response->assertSee('Permohonan Belum Dapat Disetujui (Ditolak)');
        $response->assertSee('Foto KTP buram dan NIK tidak sesuai');
        $response->assertSee('Perbaiki Permohonan');
        $response->assertSee(route('services.edit', $letter->tracking_code));
    }

    public function test_applicant_can_access_edit_form_and_resubmit_rejected_letter(): void
    {
        $letter = LetterRequest::create([
            'user_id' => $this->citizen->id_user,
            'tracking_code' => 'MLS-20261123-REJ2',
            'service_type' => 'rekomendasi_nikah',
            'applicant_name' => 'Budi Santoso',
            'nik' => '7311021204980002',
            'birth_place' => 'Palanro',
            'birth_date' => '1995-02-15',
            'religion' => 'Islam',
            'job' => 'Wiraswasta',
            'address' => 'Dusun Labuange',
            'village_id' => $this->village->id_village,
            'phone_number' => '081298765432',
            'marriage_location' => 'KUA Mallusetasi',
            'status' => 'rejected',
            'admin_notes' => 'Harap lengkapi alamat detail.',
        ]);

        // 1. Akses form perbaikan
        $editResponse = $this->actingAs($this->citizen)->get(route('services.edit', $letter->tracking_code));
        $editResponse->assertOk();
        $editResponse->assertSee('Perbaiki: Surat Rekomendasi Nikah');
        $editResponse->assertSee('Harap lengkapi alamat detail.');
        $editResponse->assertSee('Budi Santoso');

        // 2. Kirim update perbaikan
        $updateResponse = $this->actingAs($this->citizen)->post(route('services.update', $letter->tracking_code), [
            'applicant_name' => 'Budi Santoso, S.T.',
            'nik' => '7311021204980002',
            'birth_place' => 'Palanro',
            'birth_date' => '1995-02-15',
            'religion' => 'Islam',
            'job' => 'Wiraswasta',
            'address' => 'Dusun Labuange RT 02 RW 01, Desa Kupa',
            'village_id' => $this->village->id_village,
            'phone_number' => '081298765432',
            'marriage_location' => 'KUA Mallusetasi',
        ]);

        $updateResponse->assertRedirect(route('services.track', ['code' => $letter->tracking_code]));
        $updateResponse->assertSessionHas('success');

        // 3. Verifikasi data di database terupdate dan status kembali ke pending
        $letter->refresh();
        $this->assertEquals('Budi Santoso, S.T.', $letter->applicant_name);
        $this->assertEquals('Dusun Labuange RT 02 RW 01, Desa Kupa', $letter->address);
        $this->assertEquals('pending', $letter->status);
        $this->assertStringContainsString('Data dan/atau dokumen persyaratan telah diperbaiki oleh pemohon', $letter->revision_notes);
        $this->assertEquals('Harap lengkapi alamat detail.', $letter->rejection_reason);
    }

    public function test_non_rejected_letter_cannot_be_edited_via_public_edit(): void
    {
        $letter = LetterRequest::create([
            'user_id' => $this->citizen->id_user,
            'tracking_code' => 'MLS-20261123-PEN1',
            'service_type' => 'rekomendasi_nikah',
            'applicant_name' => 'Citra Lestari',
            'nik' => '7311021204980003',
            'birth_place' => 'Palanro',
            'birth_date' => '2000-01-01',
            'address' => 'Palanro',
            'village_id' => $this->village->id_village,
            'phone_number' => '081211112222',
            'status' => 'pending',
        ]);

        $response = $this->actingAs($this->citizen)->get(route('services.edit', $letter->tracking_code));
        $response->assertRedirect(route('services.track', ['code' => $letter->tracking_code]));
        $response->assertSessionHas('info');
    }

    public function test_admin_can_access_edit_letter_and_update_it(): void
    {
        $letter = LetterRequest::create([
            'user_id' => $this->citizen->id_user,
            'tracking_code' => 'MLS-20261123-ADM1',
            'service_type' => 'rekomendasi_nikah',
            'applicant_name' => 'Dedi Darmawan',
            'nik' => '7311021204980004',
            'birth_place' => 'Palanro',
            'birth_date' => '1992-07-20',
            'address' => 'Kelurahan Palanro',
            'village_id' => $this->village->id_village,
            'phone_number' => '081233334444',
            'marriage_location' => 'KUA Mallusetasi',
            'status' => 'rejected',
            'admin_notes' => 'Perlu penyesuaian nama.',
        ]);

        // 1. Admin melihat tombol edit di show
        $showResponse = $this->actingAs($this->admin)->get(route('admin.letters.show', $letter->id));
        $showResponse->assertOk();
        $showResponse->assertSee('Edit Data Surat');

        // 2. Admin membuka form edit
        $editResponse = $this->actingAs($this->admin)->get(route('admin.letters.edit', $letter->id));
        $editResponse->assertOk();
        $editResponse->assertSee('Edit Data Permohonan Surat');
        $editResponse->assertSee('Dedi Darmawan');

        // 3. Admin memperbarui surat dan mengubah status menjadi processing
        $updateResponse = $this->actingAs($this->admin)->put(route('admin.letters.update', $letter->id), [
            'applicant_name' => 'Dedi Darmawan Putra',
            'nik' => '7311021204980004',
            'birth_place' => 'Palanro',
            'birth_date' => '1992-07-20',
            'religion' => 'Islam',
            'job' => 'PNS',
            'address' => 'Kelurahan Palanro RW 01',
            'village_id' => $this->village->id_village,
            'phone_number' => '081233334444',
            'marriage_location' => 'KUA Mallusetasi',
            'status' => 'processing',
            'admin_notes' => 'Data telah dikoreksi oleh admin.',
        ]);

        $updateResponse->assertRedirect(route('admin.letters.show', $letter->tracking_code));
        $updateResponse->assertSessionHas('success');

        $letter->refresh();
        $this->assertEquals('Dedi Darmawan Putra', $letter->applicant_name);
        $this->assertEquals('processing', $letter->status);
        $this->assertEquals('Data telah dikoreksi oleh admin.', $letter->admin_notes);
    }

    public function test_rejected_facility_letter_can_be_edited_with_matching_form_elements(): void
    {
        $letter = LetterRequest::create([
            'user_id' => $this->citizen->id_user,
            'tracking_code' => 'MLS-20261123-FAS1',
            'service_type' => 'izin_fasilitas_umum',
            'applicant_name' => 'Kurniawan',
            'nik' => '7311021204980009',
            'village_id' => $this->village->id_village,
            'phone_number' => '081255556666',
            'facility_type' => 'Aula Kantor Camat',
            'usage_date' => '2026-12-05',
            'usage_time' => '09:00',
            'facility_location' => 'Kantor Camat Mallusetasi',
            'purpose_description' => 'Musyawarah Warga',
            'status' => 'rejected',
            'admin_notes' => 'Jadwal bentrok dengan acara lain, mohon sesuaikan tanggal.',
        ]);

        // 1. Tampilkan form edit fasilitas umum publik
        $editResponse = $this->actingAs($this->citizen)->get(route('services.edit', $letter->tracking_code));
        $editResponse->assertOk();
        $editResponse->assertSee('Isian Formulir Izin Penggunaan Fasilitas Umum');
        $editResponse->assertSee('Aula Kantor Camat');
        $editResponse->assertSee('Jadwal bentrok dengan acara lain');

        // 2. Submit perbaikan
        $updateResponse = $this->actingAs($this->citizen)->post(route('services.update', $letter->tracking_code), [
            'applicant_name' => 'Kurniawan Pratama',
            'village_id' => $this->village->id_village,
            'facility_type' => 'Aula Kantor Camat',
            'usage_date' => '2026-12-10',
            'usage_time' => '10:00',
            'facility_location' => 'Kantor Camat Mallusetasi',
            'purpose_description' => 'Musyawarah Warga Terjadwal Ulang',
            'phone_number' => '081255556666',
            'reference_number' => '005/PAN-MUSY/XII/2026',
            'reference_date' => '2026-12-01',
        ]);

        $updateResponse->assertRedirect(route('services.track', ['code' => $letter->tracking_code]));
        $updateResponse->assertSessionHas('success');

        $letter->refresh();
        $this->assertEquals('Kurniawan Pratama', $letter->applicant_name);
        $this->assertEquals('2026-12-10', $letter->usage_date);
        $this->assertEquals('005/PAN-MUSY/XII/2026', $letter->reference_number);
        $this->assertEquals('pending', $letter->status);
    }

    public function test_rejection_reason_and_revision_notes_are_strictly_separated(): void
    {
        // 1. Admin menolak surat dengan alasan penolakan spesifik
        $letter = LetterRequest::create([
            'user_id' => $this->citizen->id_user,
            'tracking_code' => 'MLS-20261123-SEP1',
            'service_type' => 'rekomendasi_nikah',
            'applicant_name' => 'Fauzan Hakim',
            'nik' => '7311021204980009',
            'birth_place' => 'Palanro',
            'birth_date' => '1996-03-20',
            'address' => 'Kelurahan Mallawa',
            'village_id' => $this->village->id_village,
            'phone_number' => '081299998888',
            'status' => 'rejected',
            'rejection_reason' => 'Scan KTP terpotong dan tanda tangan saksi belum ada.',
            'admin_notes' => 'Tolak sementara menunggu berkas lengkap.',
        ]);

        // 2. Pemohon membuka form perbaikan dan melihat Alasan Penolakan murni
        $editResponse = $this->actingAs($this->citizen)->get(route('services.edit', $letter->tracking_code));
        $editResponse->assertOk();
        $editResponse->assertSee('Alasan Penolakan dari Petugas Kecamatan');
        $editResponse->assertSee('Scan KTP terpotong dan tanda tangan saksi belum ada.');
        $editResponse->assertSee('Catatan / Rincian Perbaikan Anda (Opsional)');

        // 3. Pemohon mengirim perbaikan dengan menyertakan keterangan rincian perbaikan
        $updateResponse = $this->actingAs($this->citizen)->post(route('services.update', $letter->tracking_code), [
            'applicant_name' => 'Fauzan Hakim',
            'nik' => '7311021204980009',
            'birth_place' => 'Palanro',
            'birth_date' => '1996-03-20',
            'address' => 'Kelurahan Mallawa Lingkungan 1',
            'village_id' => $this->village->id_village,
            'phone_number' => '081299998888',
            'revision_notes' => 'Sudah saya scan ulang KTP secara utuh dan lengkapi tanda tangan saksi.',
        ]);

        $updateResponse->assertRedirect(route('services.track', ['code' => $letter->tracking_code]));

        $letter->refresh();
        $this->assertEquals('pending', $letter->status);
        // Pastikan alasan penolakan dan info perbaikan tetap terpisah di kolomnya masing-masing
        $this->assertEquals('Scan KTP terpotong dan tanda tangan saksi belum ada.', $letter->rejection_reason);
        $this->assertStringContainsString('Sudah saya scan ulang KTP secara utuh', $letter->revision_notes);
        $this->assertStringNotContainsString('Sudah saya scan ulang', (string) $letter->rejection_reason);

        // 4. Di halaman lacak surat publik, kedua info tampil terpisah
        $trackResponse = $this->get(route('services.track', ['code' => $letter->tracking_code]));
        $trackResponse->assertOk();
        $trackResponse->assertSee('Info Perbaikan Surat yang Diajukan:');
        $trackResponse->assertSee('Sudah saya scan ulang KTP secara utuh');

        // 5. Di halaman detail admin, pastikan halaman admin dapat diakses dengan sukses
        $adminShowResponse = $this->actingAs($this->admin)
            ->get(route('admin.letters.show', $letter->id));
        $adminShowResponse->assertOk();
    }
}
