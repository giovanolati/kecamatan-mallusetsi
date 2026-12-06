<?php

namespace Tests\Feature;

use App\Models\LetterRequest;
use App\Models\Profile;
use App\Models\User;
use App\Models\Village;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class TtePinVerificationTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;
    protected Village $village;
    protected Profile $profile;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');

        $this->profile = Profile::create([
            'history' => 'Sejarah Mallusetasi',
            'vision' => 'Visi Mallusetasi',
            'mission' => 'Misi Mallusetasi',
            'camat_name' => 'Cakke, S.Kom',
            'camat_nip' => '198105142006041014',
            'system_settings' => [
                'tte_pin' => '123456',
            ],
        ]);

        $this->village = Village::create([
            'name' => 'Palanro',
            'type' => 'Kelurahan',
            'population_count' => 5400,
            'head_name' => 'Muhammad Rusli, S.Sos',
        ]);

        $this->admin = User::create([
            'name' => 'Admin Kecamatan',
            'email' => 'admin@mallusetasi.go.id',
            'role' => 'admin',
            'password' => Hash::make('password'),
        ]);
    }

    public function test_generating_letter_tte_fails_with_invalid_pin(): void
    {
        $letter = LetterRequest::create([
            'tracking_code' => 'MLS-20261123-PIN1',
            'service_type' => 'rekomendasi_nikah',
            'applicant_name' => 'Muhammad Arfah',
            'nik' => '7311021204980001',
            'birth_place' => 'Palanro',
            'birth_date' => '1998-01-01',
            'address' => 'Palanro',
            'village_id' => $this->village->id_village,
            'phone_number' => '081234567890',
            'marriage_location' => 'KUA Mallusetasi',
            'status' => 'pending',
        ]);

        // Kirim dengan PIN salah
        $response = $this->actingAs($this->admin)->post(route('admin.letters.approve', $letter->id), [
            'letter_number' => '400.8.1/   /Kec. Mallusetasi',
            'tte_pin' => '999999',
        ]);

        $response->assertSessionHas('error');
        $letter->refresh();
        $this->assertEquals('pending', $letter->status);
        $this->assertNull($letter->tte_hash);
    }

    public function test_generating_letter_tte_succeeds_with_correct_pin(): void
    {
        $letter = LetterRequest::create([
            'tracking_code' => 'MLS-20261123-PIN2',
            'service_type' => 'rekomendasi_nikah',
            'applicant_name' => 'Muhammad Arfah',
            'nik' => '7311021204980001',
            'birth_place' => 'Palanro',
            'birth_date' => '1998-01-01',
            'address' => 'Palanro',
            'village_id' => $this->village->id_village,
            'phone_number' => '081234567890',
            'marriage_location' => 'KUA Mallusetasi',
            'status' => 'pending',
        ]);

        // Kirim dengan PIN yang benar (123456)
        $response = $this->actingAs($this->admin)->post(route('admin.letters.approve', $letter->id), [
            'letter_number' => '400.8.1/   /Kec. Mallusetasi',
            'tte_pin' => '123456',
        ]);

        $response->assertSessionHas('success');
        $letter->refresh();
        $this->assertEquals('completed', $letter->status);
        $this->assertNotNull($letter->tte_hash);
        $this->assertNotNull($letter->pdf_file_path);
    }

    public function test_updating_status_succeeds_without_pin(): void
    {
        $letter = LetterRequest::create([
            'tracking_code' => 'MLS-20261123-PIN3',
            'service_type' => 'izin_fasilitas_umum',
            'applicant_name' => 'Hasanuddin',
            'nik' => '7311021204980005',
            'birth_place' => 'Palanro',
            'birth_date' => '1990-05-15',
            'address' => 'Palanro',
            'village_id' => $this->village->id_village,
            'phone_number' => '081234567890',
            'facility_type' => 'Aula Kantor Camat',
            'usage_date' => 'Senin, 30 November 2026',
            'usage_time' => '09:00 - 12:00 WITA',
            'facility_location' => 'Kantor Camat Mallusetasi',
            'purpose_description' => 'Rapat Karang Taruna',
            'status' => 'processing',
        ]);

        // Simpan perubahan status non-completed berhasil tanpa memerlukan PIN
        $response = $this->actingAs($this->admin)->post(route('admin.letters.update-status', $letter->id), [
            'status' => 'processing',
        ]);

        $response->assertSessionHas('success');
        $letter->refresh();
        $this->assertEquals('processing', $letter->status);
    }

    public function test_standalone_tte_signing_validates_pin(): void
    {
        $file = UploadedFile::fake()->create('surat_edaran.pdf', 300, 'application/pdf');

        // 1. Gagal dengan PIN salah
        $failResponse = $this->actingAs($this->admin)->post(route('admin.tte.store'), [
            'letter_number' => '000.1.4/10/Kec.MLS/2026',
            'letter_title' => 'Surat Edaran Camat',
            'document_source' => 'upload',
            'pdf_file' => $file,
            'tte_pin' => '000000',
        ]);

        $failResponse->assertSessionHas('error');

        // 2. Berhasil dengan PIN benar
        $successResponse = $this->actingAs($this->admin)->post(route('admin.tte.store'), [
            'letter_number' => '000.1.4/10/Kec.MLS/2026',
            'letter_title' => 'Surat Edaran Camat',
            'document_source' => 'upload',
            'pdf_file' => $file,
            'tte_pin' => '123456',
        ]);

        $successResponse->assertRedirect(route('admin.tte.index'));
        $successResponse->assertSessionHas('success');
    }
}
