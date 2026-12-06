<?php

namespace Tests\Feature;

use App\Models\LetterRequest;
use App\Models\Profile;
use App\Models\User;
use App\Models\Village;
use App\Services\PdfLetterGeneratorService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class LetterTemplateTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;
    protected Village $village;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');

        Profile::create([
            'history' => 'Sejarah Mallusetasi',
            'vision' => 'Visi Mallusetasi',
            'mission' => 'Misi Mallusetasi',
            'total_population' => 25000,
            'camat_name' => 'ANDI SANDY MULAPUTRA, S.E., M.M.',
            'camat_nip' => '198105142006041014',
        ]);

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
    }

    public function test_citizen_can_submit_izin_fasilitas_umum_with_references(): void
    {
        $response = $this->post(route('services.store'), [
            'service_type' => 'izin_fasilitas_umum',
            'applicant_name' => 'Kepanitiaan Hari Santri',
            'facility_type' => 'Lapangan Utama Palanro',
            'facility_location' => 'Kelurahan Palanro',
            'usage_date' => '2026-11-25',
            'usage_time' => '07:30 - 12:00',
            'purpose_description' => 'Upacara Peringatan Hari Santri Se-Kecamatan Mallusetasi',
            'village_id' => $this->village->id,
            'phone_number' => '081234567890',
            'reference_number' => '009/PAN-SANTRI/XI/2026',
            'reference_date' => '2026-11-05',
        ]);

        $letter = LetterRequest::where('service_type', 'izin_fasilitas_umum')->first();
        $this->assertNotNull($letter);
        $this->assertEquals('Kepanitiaan Hari Santri', $letter->applicant_name);
        $this->assertEquals('009/PAN-SANTRI/XI/2026', $letter->reference_number);
        $response->assertRedirect(route('services.track', ['code' => $letter->tracking_code]));
    }

    public function test_admin_can_generate_pdf_for_izin_fasilitas_matching_template_1(): void
    {
        $letter = LetterRequest::create([
            'tracking_code' => 'MLS-202611-FASILITAS',
            'service_type' => 'izin_fasilitas_umum',
            'applicant_name' => 'Pengurus Masjid Palanro',
            'facility_type' => 'Aula Kantor Camat Mallusetasi',
            'facility_location' => 'Palanro',
            'usage_date' => '2026-12-01',
            'usage_time' => '19:30 - 22:00',
            'purpose_description' => 'Tabligh Akbar dan Silaturahmi Warga',
            'village_id' => $this->village->id,
            'phone_number' => '081234567890',
            'status' => 'pending',
            'form_data' => [
                'reference_number' => '01/DKM/XI/2026',
                'reference_date' => '2026-11-04',
            ],
        ]);

        $generator = app(PdfLetterGeneratorService::class);
        $updatedLetter = $generator->generate($letter);

        $this->assertEquals('completed', $updatedLetter->status);
        $this->assertStringContainsString('000.1.4', $updatedLetter->letter_number);
        $this->assertStringContainsString('Kec. Mallusetasi', $updatedLetter->letter_number);
        $this->assertNotNull($updatedLetter->pdf_file_path);
        $this->assertTrue(Storage::disk('public')->exists($updatedLetter->pdf_file_path));

        // Render blade view to ensure text matches template image 1
        $renderedHtml = view('pdf.izin_fasilitas', [
            'letter' => $updatedLetter,
            'profile' => Profile::first(),
            'qrCode' => 'data:image/svg+xml;base64,fake',
            'logoBase64' => '',
            'printedDateMonthYear' => 'November 2026',
            'formattedUsageDate' => 'Selasa, 01 Desember 2026',
            'camatName' => 'ANDI SANDY MULAPUTRA,S.E.,M.M',
            'camatNip' => '198105142006041014',
            'camatPangkat' => 'Pembina Tk. I',
            'referenceNumber' => '01/DKM/XI/2026',
            'referenceDate' => '04 November 2026',
        ])->render();

        $this->assertStringContainsString('PEMERINTAH KABUPATEN BARRU', $renderedHtml);
        $this->assertStringContainsString('KECAMATAN MALLUSETASI', $renderedHtml);
        $this->assertStringContainsString('Tlp. 0427 – 2324868', $renderedHtml);
        $this->assertStringContainsString('KodePos 90753', $renderedHtml);
        $this->assertStringContainsString('border-top: 3.5px solid #000', $renderedHtml);
        $this->assertStringContainsString('border-bottom: 1px solid #000', $renderedHtml);
        $this->assertStringContainsString('Times New Roman', $renderedHtml);
        $this->assertStringContainsString('text-align: justify;', $renderedHtml);
        $this->assertStringContainsString('Persetujuan Penggunaan Fasilitas Umum', $renderedHtml);
        $this->assertStringContainsString('01/DKM/XI/2026', $renderedHtml);
        $this->assertStringContainsString('Penggunaan fasilitas dilaksanakan sesuai dengan maksud', $renderedHtml);
        $this->assertStringContainsString('Setelah kegiatan selesai, fasilitas dikembalikan dalam keadaan bersih', $renderedHtml);
        $this->assertStringContainsString('ANDI SANDY MULAPUTRA,S.E.,M.M', $renderedHtml);
        $this->assertStringContainsString('198105142006041014', $renderedHtml);

        // Verify admin show view also has the flush-left Yth and correct Kop
        $adminViewResponse = $this->actingAs($this->admin)->get(route('admin.letters.show', $updatedLetter));
        $adminViewResponse->assertOk();
        $adminViewResponse->assertSee('PEMERINTAH KABUPATEN BARRU');
        $adminViewResponse->assertSee('Tlp. 0427 – 2324868');
        $adminViewResponse->assertSee('border-top: 3.5px solid #000', false);
        $adminViewResponse->assertDontSee('pl-4">{{ $letter->applicant_name }}', false);
        $adminViewResponse->assertDontSee('pl-8">Tempat', false);
    }

    public function test_admin_can_generate_pdf_for_rekomendasi_nikah_matching_template_2(): void
    {
        $letter = LetterRequest::create([
            'tracking_code' => 'MLS-202611-NIKAH',
            'service_type' => 'rekomendasi_nikah',
            'applicant_name' => 'Marlina',
            'nik' => '7311024508920005',
            'birth_place' => 'Mareppang',
            'birth_date' => '1988-01-11',
            'religion' => 'Islam',
            'job' => 'Mengurus Rumah Tangga',
            'address' => 'Dusun Cimpu',
            'marriage_location' => 'KUA Kecamatan Mallusetasi',
            'village_id' => $this->village->id,
            'phone_number' => '082188990011',
            'status' => 'pending',
        ]);

        $generator = app(PdfLetterGeneratorService::class);
        $updatedLetter = $generator->generate($letter);

        $this->assertEquals('completed', $updatedLetter->status);
        $this->assertStringContainsString('400.8.1', $updatedLetter->letter_number);
        $this->assertStringContainsString('Kec. Mallusetasi', $updatedLetter->letter_number);
        $this->assertNotNull($updatedLetter->pdf_file_path);
        $this->assertTrue(Storage::disk('public')->exists($updatedLetter->pdf_file_path));

        // Render blade view to ensure text matches template image 2
        $renderedHtml = view('pdf.rekomendasi_nikah', [
            'letter' => $updatedLetter,
            'profile' => Profile::first(),
            'qrCode' => 'data:image/svg+xml;base64,fake',
            'logoBase64' => '',
            'printedAtDate' => '11 November 2026',
            'formattedBirthDate' => '11 Januari 1988',
            'fullAddress' => 'Dusun Cimpu, Kel. Palanro, Kec. Mallusetasi, Kab. Barru',
            'camatName' => 'ANDI SANDY MULAPUTRA,S.E.,M.M',
            'camatNip' => '198105142006041014',
            'camatPangkat' => 'Pembina Tk. I',
        ])->render();

        $this->assertStringContainsString('PEMERINTAH KABUPATEN BARRU', $renderedHtml);
        $this->assertStringContainsString('KECAMATAN MALLUSETASI', $renderedHtml);
        $this->assertStringContainsString('PALANRO', $renderedHtml);
        $this->assertStringContainsString('Jln. Sultan Hasanuddin No. 10', $renderedHtml);
        $this->assertStringContainsString('Kode Pos 90753', $renderedHtml);
        $this->assertStringContainsString('SURAT REKOMENDASI', $renderedHtml);
        $this->assertStringContainsString('Sehubungan dengan proses pengurusan Administrasi Perkawinan kurang dari 10 (sepuluh) hari', $renderedHtml);
        $this->assertStringContainsString('N a m a', $renderedHtml);
        $this->assertStringContainsString('MARLINA', $renderedHtml);
        $this->assertStringContainsString('Mareppang, 11 Januari 1988', $renderedHtml);
        $this->assertStringContainsString('Mengurus Rumah Tangga', $renderedHtml);
        $this->assertStringContainsString('Diberikan Rekomendasi untuk melaksanakan Perkawinan / Pernikahan di', $renderedHtml);
        $this->assertStringContainsString('ANDI SANDY MULAPUTRA,S.E.,M.M', $renderedHtml);
        $this->assertStringContainsString('198105142006041014', $renderedHtml);
    }

    public function test_admin_approve_and_generate_button_works_and_creates_pdf(): void
    {
        $fakeSig = 'data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg==';
        Profile::first()->update([
            'tte_signature_image' => $fakeSig,
        ]);

        $letter = LetterRequest::create([
            'tracking_code' => 'MLS-202611-GENERATE',
            'service_type' => 'rekomendasi_nikah',
            'applicant_name' => 'Warga Generate TTE',
            'nik' => '7311024508920009',
            'birth_place' => 'Palanro',
            'birth_date' => '1995-05-15',
            'address' => 'Palanro',
            'village_id' => $this->village->id,
            'phone_number' => '082188990099',
            'status' => 'pending',
        ]);

        // Simulasikan submit tombol Generate TTE di mana input status terisi 'pending' dari dropdown
        $response = $this->actingAs($this->admin)->post(route('admin.letters.approve', $letter->id), [
            'status' => 'pending',
            'letter_number' => '400.8.1/099/Kec. Mallusetasi',
            'admin_notes' => 'Surat rekomendasi nikah disetujui Camat Mallusetasi.',
            'tte_pin' => '123456',
        ]);

        $response->assertRedirect(route('admin.letters.show', $letter->id));
        $letter->refresh();

        $this->assertEquals('completed', $letter->status);
        $this->assertEquals('400.8.1/099/Kec. Mallusetasi', $letter->letter_number);
        $this->assertNotNull($letter->pdf_file_path);
        $this->assertNotNull($letter->tte_hash);
        $this->assertTrue(Storage::disk('public')->exists($letter->pdf_file_path));

        // Verifikasi dokumen PDF template memuat QR Code TTE Camat dan tidak lagi menggunakan tanda tangan manual
        $renderedHtml = view('pdf.rekomendasi_nikah', [
            'letter' => $letter,
            'profile' => Profile::first(),
            'qrCode' => 'data:image/svg+xml;base64,fake',
            'logoBase64' => '',
            'printedAtDate' => '11 November 2026',
            'formattedBirthDate' => '15 Mei 1995',
            'fullAddress' => 'Palanro, Kel. Palanro, Kec. Mallusetasi, Kab. Barru',
            'camatName' => 'ANDI SANDY MULAPUTRA,S.E.,M.M',
            'camatNip' => '198105142006041014',
            'camatPangkat' => 'Pembina Tk. I',
            'tteSignature' => $fakeSig,
        ])->render();

        $this->assertStringContainsString('class="qr-img"', $renderedHtml);
        $this->assertStringContainsString('data:image/svg+xml;base64,fake', $renderedHtml);
        $this->assertStringNotContainsString('class="signature-img"', $renderedHtml);

        // Verifikasi admin dapat mengunduh PDF
        $downloadResponse = $this->actingAs($this->admin)->get(route('admin.letters.download-pdf', $letter->id));
        $downloadResponse->assertOk();
        $this->assertTrue($downloadResponse->headers->contains('content-disposition', 'attachment; filename=Surat_MLS-202611-GENERATE.pdf'));

        // Verifikasi tombol Unduh PDF tampil di tabel antrean daftar surat
        $indexResponse = $this->actingAs($this->admin)->get(route('admin.letters.index'));
        $indexResponse->assertOk();
        $indexResponse->assertSee('Unduh PDF');
        $indexResponse->assertSee(route('admin.letters.download-pdf', $letter->id));
    }

    /**
     * Test format TTE dan nilai hash dinamis berubah saat TTE baru lagi.
     */
    public function test_tte_official_format_and_dynamic_hash_change_on_new_signature(): void
    {
        $letter = LetterRequest::create([
            'tracking_code' => 'MLS-202611-TTE',
            'service_type' => 'rekomendasi_nikah',
            'applicant_name' => 'Warga TTE Test',
            'nik' => '7311024508920088',
            'birth_place' => 'Palanro',
            'birth_date' => '1996-06-16',
            'address' => 'Palanro',
            'village_id' => $this->village->id,
            'phone_number' => '082199887766',
            'status' => 'pending',
        ]);

        // 1. TTE Pertama kali
        $response1 = $this->actingAs($this->admin)->post(route('admin.letters.approve', $letter->id), [
            'status' => 'completed',
            'letter_number' => '400.8.1/101/Kec. Mallusetasi',
            'admin_notes' => 'Disetujui pertama kali.',
            'tte_pin' => '123456',
        ]);
        $response1->assertRedirect(route('admin.letters.show', $letter->id));
        $letter->refresh();

        $hashPertama = $letter->tte_hash;
        $approvedAtPertama = $letter->approved_at;

        $this->assertNotNull($hashPertama);
        $this->assertEquals(64, strlen($hashPertama), 'Hash TTE harus berupa SHA-256 (64 karakter)');
        $this->assertNotNull($approvedAtPertama);

        // 2. TTE Kedua kali (re-approval / terbitkan TTE baru lagi)
        usleep(20000); // jeda 20 milidetik agar microtime berbeda
        $response2 = $this->actingAs($this->admin)->post(route('admin.letters.approve', $letter->id), [
            'status' => 'completed',
            'letter_number' => '400.8.1/101/Kec. Mallusetasi',
            'admin_notes' => 'Disetujui dan ditandatangani ulang.',
            'tte_pin' => '123456',
        ]);
        $response2->assertRedirect(route('admin.letters.show', $letter->id));
        $letter->refresh();

        $hashKedua = $letter->tte_hash;
        $approvedAtKedua = $letter->approved_at;

        // Verifikasi bahwa nilai hash TTE berubah saat TTE baru lagi
        $this->assertNotEquals($hashPertama, $hashKedua, 'Nilai hash TTE harus berubah saat TTE baru dibuat kembali!');
        $this->assertEquals(64, strlen($hashKedua), 'Hash TTE baru tetap berupa SHA-256 (64 karakter)');

        // 3. Verifikasi halaman Verifikasi TTE Publik memuat metadata TTE
        $verifyResponse = $this->get(route('verify-tte', ['hash' => $hashKedua]));
        $verifyResponse->assertOk();
        $verifyResponse->assertSee('Ditandatangani Oleh :');
        $verifyResponse->assertSee('Jabatan:');
        $verifyResponse->assertSee('Camat Mallusetasi');
        $verifyResponse->assertSee('Unit Kerja:');
        $verifyResponse->assertSee('Kecamatan Mallusetasi');
        $verifyResponse->assertSee('Instansi:');
        $verifyResponse->assertSee('Pemerintah Kabupaten Barru');
        $verifyResponse->assertSee('Ditandatangani pada:');
        $verifyResponse->assertSee('Nilai Hash');
        $verifyResponse->assertSee($hashKedua);

        // 4. Verifikasi halaman Lacak Surat Publik menyediakan tombol Unduh PDF (info TTE tampil saat QR discan)
        $this->app['auth']->logout();
        $this->flushSession();
        $trackResponse = $this->get(route('services.track', ['code' => $letter->tracking_code]));
        $trackResponse->assertOk();
        $trackResponse->assertSee('Unduh PDF');
        $trackResponse->assertDontSee('Surat Resmi Diterbitkan & Ditandatangani Elektronik (TTE)');
        $trackResponse->assertDontSee($hashKedua);

        // 5. Verifikasi halaman Detail Surat di Admin memuat metadata TTE
        $adminShowResponse = $this->actingAs($this->admin)->get(route('admin.letters.show', $letter->id));
        $adminShowResponse->assertOk();
        $adminShowResponse->assertSee('Tanda Tangan Elektronik (TTE)');
        $adminShowResponse->assertSee('Jabatan:');
        $adminShowResponse->assertSee('Camat Mallusetasi');
        $adminShowResponse->assertSee('Unit Kerja:');
        $adminShowResponse->assertSee('Kecamatan Mallusetasi');
        $adminShowResponse->assertSee('Instansi:');
        $adminShowResponse->assertSee('Pemerintah Kabupaten Barru');
        $adminShowResponse->assertSee('Ditandatangani pada:');
        $adminShowResponse->assertSee('Nilai Hash');
        $adminShowResponse->assertSee($hashKedua);

        // 6. Verifikasi rendering Blade Template PDF memuat QR Code TTE murni tanpa kotak teks (karena info TTE tampil saat di-scan)
        $renderedPdf = view('pdf.rekomendasi_nikah', [
            'letter' => $letter,
            'profile' => Profile::first(),
            'qrCode' => 'data:image/svg+xml;base64,fake',
            'logoBase64' => '',
            'printedAtDate' => '19 November 2026',
            'formattedBirthDate' => '16 Juni 1996',
            'fullAddress' => 'Palanro, Kel. Palanro, Kec. Mallusetasi, Kab. Barru',
            'camatName' => 'ANDI SANDY MULAPUTRA, S.E., M.M.',
            'camatNip' => '198105142006041014',
            'camatPangkat' => 'Pembina Tk. I',
            'tteSignature' => null,
            'tteJabatan' => 'Camat Mallusetasi',
            'tteUnitKerja' => 'Kecamatan Mallusetasi',
            'tteInstansi' => 'Pemerintah Kabupaten Barru',
            'tteSignedAt' => '19 November 2026, 23:45:00 WITA',
            'tteHash' => $hashKedua,
        ])->render();

        $this->assertStringContainsString('class="qr-img"', $renderedPdf);
        $this->assertStringContainsString('alt="Tanda Tangan Elektronik (TTE) QR Code Camat"', $renderedPdf);
        $this->assertStringContainsString('data:image/svg+xml;base64,fake', $renderedPdf);
        $this->assertStringContainsString('ANDI SANDY MULAPUTRA, S.E., M.M.', $renderedPdf);
        $this->assertStringContainsString('198105142006041014', $renderedPdf);
        // Memastikan tidak ada kotak teks panjang di dalam dokumen PDF naskah dinas
        $this->assertStringNotContainsString('srikandi', strtolower($renderedPdf));
    }
}

