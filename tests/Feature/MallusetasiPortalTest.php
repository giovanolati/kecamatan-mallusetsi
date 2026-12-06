<?php

namespace Tests\Feature;

use App\Models\Complaint;
use App\Models\Faq;
use App\Models\LetterRequest;
use App\Models\Post;
use App\Models\Profile;
use App\Models\User;
use App\Models\Village;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class MallusetasiPortalTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');

        Profile::create([
            'history' => 'Sejarah Mallusetasi',
            'vision' => 'Visi Mallusetasi',
            'mission' => 'Misi Mallusetasi',
            'total_population' => 30000,
            'male_population' => 15000,
            'female_population' => 15000,
            'total_families' => 8000,
            'area_size' => 216.58,
            'camat_name' => 'H. Syamsir, S.Sos., M.Si.',
            'camat_nip' => '19720512 199803 1 005',
        ]);

        Village::create([
            'name' => 'Palanro',
            'type' => 'Kelurahan',
            'population_count' => 5400,
            'head_name' => 'Muhammad Rusli, S.Sos',
        ]);
    }

    public function test_home_page_loads_successfully(): void
    {
        $response = $this->get('/');
        $response->assertStatus(200);
        $response->assertSee('KECAMATAN MALLUSETASI');
    }

    public function test_profile_page_loads_successfully(): void
    {
        Faq::create([
            'pertanyaan' => 'Apakah surat pengantar desa wajib dibawa?',
            'jawaban' => 'Ya, berkas pengantar dari desa/kelurahan asli wajib dilampirkan.',
            'kategori' => 'Persuratan',
            'urutan' => 1,
            'is_aktif' => true,
        ]);

        $response = $this->get('/profil');
        $response->assertStatus(200);
        $response->assertSee('Sejarah Kecamatan Mallusetasi');
        $response->assertSee('Palanro');
        $response->assertSee('Apakah surat pengantar desa wajib dibawa?');
        $response->assertSee('Ya, berkas pengantar dari desa/kelurahan asli wajib dilampirkan.');
    }

    public function test_services_page_loads_successfully(): void
    {
        $response = $this->get('/layanan');
        $response->assertStatus(200);
        $response->assertSee('Ajukan Permohonan Surat');
    }

    public function test_citizen_can_submit_letter_request(): void
    {
        $village = Village::first();

        $response = $this->post('/layanan/kirim', [
            'service_type' => 'rekomendasi_nikah',
            'sub_type_note' => 'Pernikahan di KUA',
            'applicant_name' => 'Faisal Baharuddin',
            'nik' => '7311021204980001',
            'birth_place' => 'Palanro',
            'birth_date' => '1998-04-12',
            'address' => 'Jl. Poros Palanro No. 45',
            'village_id' => $village->id,
            'phone_number' => '081242334455',
        ]);

        $this->assertDatabaseHas('letter_requests', [
            'applicant_name' => 'Faisal Baharuddin',
            'nik' => '7311021204980001',
            'status' => 'pending',
        ]);

        $letter = LetterRequest::first();
        $response->assertRedirect(route('services.track', ['code' => $letter->tracking_code]));
    }

    public function test_admin_can_approve_and_generate_tte_pdf(): void
    {
        $village = Village::first();
        $admin = User::create([
            'name' => 'Admin Kecamatan',
            'email' => 'admin@mallusetasi.go.id',
            'role' => 'admin',
            'password' => Hash::make('password'),
        ]);

        $letter = LetterRequest::create([
            'tracking_code' => 'MLS-20261026-TEST',
            'service_type' => 'rekomendasi_nikah',
            'sub_type_note' => 'Urus Nikah',
            'applicant_name' => 'Ahmad Subandi',
            'nik' => '7311021204980002',
            'birth_place' => 'Palanro',
            'birth_date' => '1996-01-01',
            'address' => 'Palanro',
            'village_id' => $village->id,
            'phone_number' => '08123456789',
            'status' => 'pending',
        ]);

        $response = $this->actingAs($admin)->post("/admin/surat/{$letter->id}/approve", [
            'letter_number' => '474.2/01/KMT/X/2026',
            'admin_notes' => 'Disetujui dan diterbitkan secara sah.',
            'tte_pin' => '123456',
        ]);

        $response->assertRedirect(route('admin.letters.show', $letter->id));

        $letter->refresh();
        $this->assertEquals('completed', $letter->status);
        $this->assertEquals('474.2/01/KMT/X/2026', $letter->letter_number);
        $this->assertNotNull($letter->tte_hash);
        $this->assertNotNull($letter->pdf_file_path);

        // Test public TTE verification route
        $verifyResponse = $this->get("/verify-tte/{$letter->tte_hash}");
        $verifyResponse->assertStatus(200);
        $verifyResponse->assertSee('DOKUMEN ASLI');
        $verifyResponse->assertSee($letter->tte_hash);
        $verifyResponse->assertSee('H. Syamsir, S.Sos., M.Si.');
    }

    public function test_public_services_synced_with_admin_dashboard(): void
    {
        $village = Village::first();
        $admin = User::where('role', 'admin')->first() ?? User::factory()->create(['role' => 'admin']);

        // 1. Warga mengajukan surat izin fasilitas umum di website publik
        $submitResponse = $this->post('/layanan/kirim', [
            'service_type' => 'izin_fasilitas_umum',
            'applicant_name' => 'Kaharuddin Mallusetasi',
            'village_id' => $village->id,
            'facility_type' => 'Aula Pertemuan',
            'facility_location' => 'Kantor Camat Mallusetasi',
            'usage_date' => '2026-11-20',
            'usage_time' => '10:00 - 14:00 WITA',
            'purpose_description' => 'Kegiatan Musyawarah Remaja',
            'phone_number' => '081234567890',
            'address' => 'Palanro',
            'sub_type_note' => 'Musyawarah Remaja',
        ]);

        $letter = LetterRequest::where('applicant_name', 'Kaharuddin Mallusetasi')->first();
        $this->assertNotNull($letter);
        $this->assertEquals('pending', $letter->status);
        $submitResponse->assertRedirect(route('services.track', ['code' => $letter->tracking_code]));

        // 2. Admin membuka dashboard pengajuan surat dan melihat surat tersebut
        $adminListResponse = $this->actingAs($admin)->get('/admin/surat');
        $adminListResponse->assertStatus(200);
        $adminListResponse->assertSee('Kaharuddin Mallusetasi');
        $adminListResponse->assertSee($letter->tracking_code);

        // 3. Admin membuka detail surat
        $adminDetailResponse = $this->actingAs($admin)->get("/admin/surat/{$letter->id}");
        $adminDetailResponse->assertStatus(200);
        $adminDetailResponse->assertSee('Kaharuddin Mallusetasi');
        $adminDetailResponse->assertSee('Aula Pertemuan');

        // 4. Admin memproses & menyetujui surat dengan TTE
        $approveResponse = $this->actingAs($admin)->post("/admin/surat/{$letter->id}/approve", [
            'status' => 'completed',
            'letter_number' => '426.1/99/KMT/XI/2026',
            'admin_notes' => 'Disetujui untuk pemakaian aula.',
            'tte_pin' => '123456',
        ]);
        $approveResponse->assertRedirect(route('admin.letters.show', $letter->id));

        $letter->refresh();
        $this->assertEquals('completed', $letter->status);
        $this->assertEquals('426.1/99/KMT/XI/2026', $letter->letter_number);

        // 5. Warga melacak surat di website publik dan melihat status selesai
        $this->app['auth']->logout();
        $this->flushSession();
        $trackResponse = $this->get('/layanan/lacak?code=' . $letter->tracking_code);
        $trackResponse->assertStatus(200);
        $trackResponse->assertSee('426.1/99/KMT/XI/2026');
        $trackResponse->assertSee('Kaharuddin Mallusetasi');
    }

    public function test_citizen_can_submit_complaint(): void
    {
        $village = Village::first();

        $response = $this->post('/pengaduan/kirim', [
            'sender_name' => 'Baharuddin',
            'village_id' => $village->id,
            'review_content' => 'Lampu jalan di dekat jembatan Palanro mati.',
        ]);

        $this->assertDatabaseHas('complaints', [
            'sender_name' => 'Baharuddin',
            'status' => 'unread',
        ]);

        $response->assertRedirect();
    }

    public function test_citizen_can_track_letter_by_code_and_nik(): void
    {
        $village = Village::first();
        $letter = LetterRequest::create([
            'tracking_code' => 'MLS-20261026-TRACK',
            'service_type' => 'izin_fasilitas_umum',
            'sub_type_note' => 'Gedung Serbaguna',
            'applicant_name' => 'Hasbi Maulana',
            'nik' => '7311021204980999',
            'birth_place' => 'Palanro',
            'birth_date' => '1995-05-15',
            'address' => 'Palanro',
            'village_id' => $village->id,
            'phone_number' => '081299887766',
            'status' => 'processing',
        ]);

        // Track by Tracking Code
        $trackCodeResponse = $this->get('/layanan/lacak?code='.$letter->tracking_code);
        $trackCodeResponse->assertStatus(200);
        $trackCodeResponse->assertSee('MLS-20261026-TRACK');
        $trackCodeResponse->assertSee('Hasbi Maulana');

        // Track by NIK (memerlukan akun pemilik atau admin)
        $citizen = User::create([
            'name' => 'Hasbi Maulana',
            'email' => 'hasbi@example.com',
            'role' => 'masyarakat',
            'password' => Hash::make('password'),
        ]);
        $letter->update(['user_id' => $citizen->id_user]);
        $trackNikResponse = $this->actingAs($citizen)->get('/layanan/lacak?code='.$letter->nik);
        $trackNikResponse->assertStatus(200);
        $trackNikResponse->assertSee('MLS-20261026-TRACK');
    }

    public function test_news_index_and_detail_load_properly(): void
    {
        $admin = User::create([
            'name' => 'Admin Kecamatan',
            'email' => 'admin-berita@mallusetasi.go.id',
            'password' => Hash::make('password'),
        ]);

        $post = Post::create([
            'title' => 'Musrenbang Kecamatan Mallusetasi Tahun 2026',
            'slug' => 'musrenbang-kecamatan-mallusetasi-tahun-2026',
            'category' => 'Pemerintahan',
            'content' => 'Pelaksanaan Musrenbang berlangsung lancar di aula kantor camat.',
            'thumbnail' => null,
            'is_published' => true,
            'author_id' => $admin->id ?? $admin->getKey(),
            'published_at' => now(),
        ]);

        $indexResponse = $this->get('/berita');
        $indexResponse->assertStatus(200);
        $indexResponse->assertSee('Musrenbang Kecamatan Mallusetasi');

        $detailResponse = $this->get('/berita/'.$post->slug);
        $detailResponse->assertStatus(200);
        $detailResponse->assertSee('Pelaksanaan Musrenbang berlangsung lancar');
    }

    public function test_admin_dashboard_requires_authentication(): void
    {
        $guestResponse = $this->get('/admin/dashboard');
        $guestResponse->assertRedirect('/admin/login');

        $admin = User::create([
            'name' => 'Operator',
            'email' => 'operator@mallusetasi.go.id',
            'role' => 'admin',
            'password' => Hash::make('password'),
        ]);

        $authResponse = $this->actingAs($admin)->get('/admin/dashboard');
        $authResponse->assertStatus(200);
        $authResponse->assertSee('Dashboard');
    }

    public function test_admin_can_update_complaint_status(): void
    {
        $admin = User::create([
            'name' => 'Operator Aduan',
            'email' => 'aduan@mallusetasi.go.id',
            'role' => 'admin',
            'password' => Hash::make('password'),
        ]);

        $village = Village::first();
        $complaint = Complaint::create([
            'ticket_number' => 'ADU-2026-TEST',
            'sender_name' => 'Kaharuddin',
            'village_id' => $village->id,
            'review_content' => 'Kerusakan jalan desa.',
            'status' => 'unread',
        ]);

        $response = $this->actingAs($admin)->patch("/admin/pengaduan/{$complaint->id}/status", [
            'status' => 'followed_up',
        ]);

        $response->assertRedirect();
        $complaint->refresh();
        $this->assertEquals('followed_up', $complaint->status);
    }

    public function test_admin_news_crud_syncs_with_public_website(): void
    {
        $admin = User::create([
            'name' => 'Admin Berita',
            'email' => 'admin-crud@mallusetasi.go.id',
            'role' => 'admin',
            'password' => Hash::make('password'),
        ]);

        // 1. Admin membuat berita baru
        $response = $this->actingAs($admin)->post('/admin/news', [
            'title' => 'Inovasi Pelayanan Keliling Mallusetasi',
            'category' => 'Inovasi',
            'content' => 'Layanan jemput bola dokumen kependudukan kini hadir langsung di desa-desa.',
            'is_published' => '1',
        ]);
        $response->assertRedirect('/admin/news');

        $this->assertDatabaseHas('posts', [
            'title' => 'Inovasi Pelayanan Keliling Mallusetasi',
            'category' => 'Inovasi',
            'is_published' => true,
        ]);

        $post = Post::where('title', 'Inovasi Pelayanan Keliling Mallusetasi')->first();
        $this->assertNotNull($post);

        // 2. Berita langsung tersinkron di Beranda Publik dan Laman Berita (akses warga/guest)
        auth()->logout();
        $homeResponse = $this->get('/');
        $homeResponse->assertStatus(200);
        $homeResponse->assertSee('Inovasi Pelayanan Keliling Mallusetasi');

        $publicListResponse = $this->get('/berita');
        $publicListResponse->assertStatus(200);
        $publicListResponse->assertSee('Inovasi Pelayanan Keliling Mallusetasi');

        $detailResponse = $this->get('/berita/' . $post->slug);
        $detailResponse->assertStatus(200);
        $detailResponse->assertSee('Layanan jemput bola dokumen kependudukan');

        // 3. Admin memperbarui berita
        $updateResponse = $this->actingAs($admin)->put('/admin/news/' . $post->id, [
            'title' => 'Inovasi Pelayanan Keliling Mallusetasi Terupdate',
            'category' => 'Inovasi',
            'content' => 'Konten berita yang telah diperbarui oleh admin kecamatan.',
            'is_published' => '1',
        ]);
        $updateResponse->assertRedirect('/admin/news');

        $this->assertDatabaseHas('posts', [
            'id_post' => $post->id_post,
            'title' => 'Inovasi Pelayanan Keliling Mallusetasi Terupdate',
        ]);

        // 4. Admin menghapus berita
        $deleteResponse = $this->actingAs($admin)->delete('/admin/news/' . $post->id);
        $deleteResponse->assertRedirect('/admin/news');
        $this->assertDatabaseMissing('posts', [
            'id_post' => $post->id_post,
        ]);
    }

    public function test_admin_can_update_service_schedule(): void
    {
        $admin = User::where('role', 'admin')->first() ?? User::factory()->create(['role' => 'admin']);

        $response = $this->actingAs($admin)->post('/admin/jadwal', [
            'senin_kamis' => [
                'buka' => '08:30',
                'tutup' => '16:30',
            ],
            'jumat' => [
                'buka' => '08:30',
                'tutup' => '15:00',
            ],
        ]);

        $response->assertRedirect('/admin/jadwal');

        $profile = Profile::first();
        $this->assertEquals('08:30', $profile->jadwal_pelayanan['senin_kamis']['buka']);
        $this->assertEquals('16:30', $profile->jadwal_pelayanan['senin_kamis']['tutup']);

        // Pastikan tampil di beranda publik di kotak Jam Layanan (sebagai pengunjung publik)
        $this->app['auth']->logout();
        $this->flushSession();
        $homeResponse = $this->get('/');
        $homeResponse->assertStatus(200);
        $homeResponse->assertSee('JAM LAYANAN');
        $homeResponse->assertSee('Jadwal Pelayanan Kantor Kecamatan Mallusetasi');
        $homeResponse->assertDontSee('Hari Kerja');
        $homeResponse->assertDontSee('Kerja Singkat');
        $homeResponse->assertDontSee('bg-emerald-500 animate-pulse');
        $homeResponse->assertSee('08:30 – 16:30');
        $homeResponse->assertSee('WITA');

        // Kembalikan ke jadwal standar
        $this->actingAs($admin)->post('/admin/jadwal', [
            'senin_kamis' => [
                'buka' => '08:00',
                'tutup' => '16:00',
            ],
            'jumat' => [
                'buka' => '08:00',
                'tutup' => '15:30',
            ],
        ]);
    }

    public function test_verification_is_merged_into_letters_management(): void
    {
        $admin = User::where('role', 'admin')->first() ?? User::create([
            'name' => 'Admin Verifikasi',
            'email' => 'admin-verif@mallusetasi.go.id',
            'role' => 'admin',
            'password' => Hash::make('password'),
        ]);

        // 1. Verifikasi route redirect ke /admin/surat?status=pending
        $redirectResponse = $this->actingAs($admin)->get('/admin/verifikasi');
        $redirectResponse->assertRedirect(route('admin.letters.index', ['status' => 'pending']));

        // 2. Akses halaman Pengajuan Surat
        $lettersResponse = $this->actingAs($admin)->get('/admin/surat');
        $lettersResponse->assertStatus(200);

        // Sidebar tidak lagi memuat menu Verifikasi Dokumen terpisah
        $lettersResponse->assertDontSee('title="Verifikasi Dokumen"', false);

        // Halaman memuat header terpadu dan kartu metrik filter
        $lettersResponse->assertSee('Daftar Permohonan Surat & Verifikasi Dokumen', false);
        $lettersResponse->assertSee('Menunggu verifikasi');
        $lettersResponse->assertSee('Perlu verifikasi dokumen');

        // Pastikan filter status pending bekerja
        $pendingFilterResponse = $this->actingAs($admin)->get('/admin/surat?status=pending');
        $pendingFilterResponse->assertStatus(200);
    }

    public function test_admin_can_upload_edit_and_delete_history_photo(): void
    {
        $admin = User::where('role', 'admin')->first() ?? User::create([
            'name' => 'Admin Profil',
            'email' => 'admin-profil@mallusetasi.go.id',
            'role' => 'admin',
            'password' => Hash::make('password'),
        ]);

        // 1. Admin mengunggah foto sejarah baru dan mengubah uraian teks
        $photo1 = UploadedFile::fake()->image('sejarah_awal.jpg', 800, 600);
        $response1 = $this->actingAs($admin)->put('/admin/profil', [
            'history' => 'Uraian sejarah baru Kecamatan Mallusetasi tempo dulu.',
            'history_image' => $photo1,
        ]);

        $response1->assertRedirect();
        $profile = Profile::first();
        $this->assertNotNull($profile->history_image);
        $this->assertStringContainsString('uploads/history/sejarah_', $profile->history_image);
        $this->assertEquals('Uraian sejarah baru Kecamatan Mallusetasi tempo dulu.', $profile->history);

        // Pastikan tampil di halaman profil publik (akses warga/guest)
        auth()->logout();
        $publicProfileResponse = $this->get('/profil');
        $publicProfileResponse->assertStatus(200);
        $publicProfileResponse->assertSee($profile->history_image);
        $publicProfileResponse->assertSee('Uraian sejarah baru Kecamatan Mallusetasi tempo dulu.');

        // 2. Admin mengganti / mengedit foto sejarah dengan foto kedua
        $photo2 = UploadedFile::fake()->image('sejarah_revisi.jpg', 800, 600);
        $response2 = $this->actingAs($admin)->put('/admin/profil', [
            'history' => 'Uraian sejarah yang disempurnakan.',
            'history_image' => $photo2,
        ]);

        $response2->assertRedirect();
        $profile->refresh();
        $this->assertNotNull($profile->history_image);
        $this->assertEquals('Uraian sejarah yang disempurnakan.', $profile->history);

        // 3. Admin menghapus foto sejarah melalui direct delete route
        $deleteResponse = $this->actingAs($admin)->delete('/admin/profil/sejarah-foto');
        $deleteResponse->assertRedirect();

        $profile->refresh();
        $this->assertNull($profile->history_image);

        // Pastikan profil publik kembali menggunakan fallback gambar default (akses warga/guest)
        auth()->logout();
        $publicProfileAfterDelete = $this->get('/profil');
        $publicProfileAfterDelete->assertStatus(200);
        $publicProfileAfterDelete->assertSee('images.unsplash.com');

        // 4. Admin mengunggah lagi lalu menghapus lewat form delete_history_image checkbox/input
        $photo3 = UploadedFile::fake()->image('sejarah_form.jpg', 800, 600);
        $this->actingAs($admin)->put('/admin/profil', [
            'history' => 'Uraian sejarah form test.',
            'history_image' => $photo3,
        ]);
        $profile->refresh();
        $this->assertNotNull($profile->history_image);

        // Hapus via input delete_history_image
        $this->actingAs($admin)->put('/admin/profil', [
            'history' => 'Uraian sejarah form test.',
            'delete_history_image' => '1',
        ]);
        $profile->refresh();
        $this->assertNull($profile->history_image);
    }

    public function test_operator_can_submit_offline_letter_for_walkin_citizens(): void
    {
        $admin = User::where('role', 'admin')->first() ?? User::create([
            'name' => 'Operator Loket',
            'email' => 'operator-loket@mallusetasi.go.id',
            'role' => 'admin',
            'password' => Hash::make('password'),
        ]);

        $village = Village::first();

        // 1. Tampilkan form offline loket
        $formResponse = $this->actingAs($admin)->get('/admin/surat/tambah');
        $formResponse->assertStatus(200);
        $formResponse->assertSee('Formulir Pendaftaran Surat Offline');
        $formResponse->assertSee('Layanan Inklusif & Ramah Warga', false);
        $formResponse->assertSee('Checklist Berkas Fisik Wajib');

        // 2. Daftarkan surat rekomendasi nikah offline
        $nikahResponse = $this->actingAs($admin)->post('/admin/surat/tambah', [
            'service_type' => 'rekomendasi_nikah',
            'applicant_name' => 'Mappaselle (Warga Pemohon Loket)',
            'nik' => '7311021203500001',
            'birth_place' => 'Palanro',
            'birth_date' => '1950-03-12',
            'religion' => 'Islam',
            'job' => 'Petani',
            'village_id' => $village->id,
            'address' => 'Dusun Cenrana, Desa Nepo RT 01',
            'marriage_location' => 'KUA Kecamatan Mallusetasi',
            'phone_number' => '081234567890',
            'sub_type_note' => 'Permohonan rekomendasi nikah diinput langsung oleh petugas loket kecamatan.',
        ]);

        $nikahResponse->assertRedirect('/admin/surat');
        $nikahLetter = LetterRequest::where('applicant_name', 'Mappaselle (Warga Pemohon Loket)')->first();
        $this->assertNotNull($nikahLetter);
        $this->assertEquals('rekomendasi_nikah', $nikahLetter->service_type);
        $this->assertEquals('pending', $nikahLetter->status);
        $this->assertStringStartsWith('MLS-', $nikahLetter->tracking_code);

        // 3. Daftarkan surat izin fasilitas umum offline
        $fasilitasResponse = $this->actingAs($admin)->post('/admin/surat/tambah', [
            'service_type' => 'izin_fasilitas_umum',
            'applicant_name' => 'Haji Mansyur (Pengurus Masjid)',
            'nik' => '7311020101650002',
            'village_id' => $village->id,
            'facility_type' => 'Aula Kantor Camat Mallusetasi',
            'usage_date' => '2026-11-25',
            'usage_time' => '09:00 - 12:00 WITA',
            'facility_location' => 'Kantor Camat Mallusetasi',
            'purpose_description' => 'Pertemuan silaturahmi dan pengajian warga se-Kecamatan Mallusetasi.',
            'phone_number' => '085299881122',
        ]);

        $fasilitasResponse->assertRedirect('/admin/surat');
        $fasilitasLetter = LetterRequest::where('applicant_name', 'Haji Mansyur (Pengurus Masjid)')->first();
        $this->assertNotNull($fasilitasLetter);
        $this->assertEquals('izin_fasilitas_umum', $fasilitasLetter->service_type);
        $this->assertEquals('pending', $fasilitasLetter->status);
        $this->assertEquals('Aula Kantor Camat Mallusetasi', $fasilitasLetter->facility_type);
    }

    public function test_citizen_can_register_and_is_stored_in_citizens_directory(): void
    {
        $response = $this->post('/register', [
            'nama' => 'Baharuddin Mallawa',
            'alamat_email' => 'baharuddin@example.com',
            'no_wa' => '081234567899',
            'nik' => '7311021102900008',
            'desa_kelurahan' => 'Mallawa',
            'alamat' => 'Jl. Poros Mallawa No. 10',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'terms' => 'on',
        ]);

        $response->assertRedirect('/');
        $response->assertSessionHas('success');

        // Pastikan user tersimpan di tabel users
        $user = User::where('email', 'baharuddin@example.com')->first();
        $this->assertNotNull($user);
        $this->assertEquals('Baharuddin Mallawa', $user->nama);
        $this->assertEquals('masyarakat', $user->role);
        $this->assertEquals('Mallawa', $user->desa_kelurahan);

        // Pastikan relasi masyarakat tersimpan dengan NIK
        $this->assertNotNull($user->masyarakat);
        $this->assertEquals('7311021102900008', $user->masyarakat->nik);
        $this->assertEquals('perlu_validasi', $user->masyarakat->status_verifikasi);
    }

    public function test_admin_can_view_citizens_directory_filter_and_toggle_verification(): void
    {
        $admin = User::create([
            'name' => 'Admin Mallusetasi',
            'email' => 'superadmin@mallusetasi.go.id',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        // Buat 1 warga terverifikasi dan 1 perlu validasi
        $warga1 = User::create([
            'nama' => 'Andi Mappanyompa',
            'email' => 'andi@example.com',
            'role' => 'masyarakat',
            'desa_kelurahan' => 'Palanro',
            'no_wa' => '082345678901',
            'alamat' => 'Lingkungan Palanro RT 01',
            'password' => Hash::make('secret'),
        ]);
        $warga1->masyarakat()->create([
            'nik' => '7311021234560001',
            'status_verifikasi' => 'terverifikasi',
            'verified_at' => now(),
        ]);

        $warga2 = User::create([
            'nama' => 'Siti Rahma',
            'email' => 'siti@example.com',
            'role' => 'masyarakat',
            'desa_kelurahan' => 'Mallawa',
            'no_wa' => '082188776655',
            'alamat' => 'Jl. Mallawa Indah',
            'password' => Hash::make('secret'),
        ]);
        $warga2->masyarakat()->create([
            'nik' => '7311026509970002',
            'status_verifikasi' => 'perlu_validasi',
        ]);

        // 1. Tampilkan direktori masyarakat
        $response = $this->actingAs($admin)->get('/admin/masyarakat');
        $response->assertStatus(200);
        $response->assertSee('Data Masyarakat');
        $response->assertSee('DATABASE KEPENDUDUKAN');
        $response->assertSee('Andi Mappanyompa');
        $response->assertSee('7311021234560001');
        $response->assertSee('Siti Rahma');
        $response->assertSee('7311026509970002');

        // 2. Filter berdasarkan nama/NIK
        $searchResponse = $this->actingAs($admin)->get('/admin/masyarakat?q=Mappanyompa');
        $searchResponse->assertStatus(200);
        $searchResponse->assertSee('Andi Mappanyompa');
        $searchResponse->assertDontSee('Siti Rahma');

        // 3. Filter berdasarkan status perlu validasi
        $statusResponse = $this->actingAs($admin)->get('/admin/masyarakat?status=perlu_validasi');
        $statusResponse->assertStatus(200);
        $statusResponse->assertSee('Siti Rahma');
        $statusResponse->assertDontSee('Andi Mappanyompa');

        // 4. Toggle verifikasi warga2 (Siti Rahma) menjadi terverifikasi
        $toggleResponse = $this->actingAs($admin)->post('/admin/masyarakat/' . $warga2->id_user . '/toggle-verify');
        $toggleResponse->assertRedirect();
        $this->assertEquals('terverifikasi', $warga2->fresh()->masyarakat->status_verifikasi);

        // 5. Tambah warga baru via admin
        $storeResponse = $this->actingAs($admin)->post('/admin/masyarakat', [
            'nama' => 'Warga Baru Admin',
            'nik' => '7311028888880009',
            'email' => 'wargabaru@example.com',
            'no_wa' => '081122334455',
            'desa_kelurahan' => 'Nepo',
            'alamat' => 'Dusun Nepo Barat',
            'status_verifikasi' => 'terverifikasi',
            'pekerjaan' => 'Peternak',
        ]);
        $storeResponse->assertRedirect('/admin/masyarakat');
        $newCitizen = User::where('email', 'wargabaru@example.com')->first();
        $this->assertNotNull($newCitizen);
        $this->assertEquals('Warga Baru Admin', $newCitizen->nama);
        $this->assertEquals('7311028888880009', $newCitizen->masyarakat->nik);
        $this->assertEquals('terverifikasi', $newCitizen->masyarakat->status_verifikasi);

        // 6. Ekspor ke CSV
        $exportResponse = $this->actingAs($admin)->get('/admin/masyarakat/export');
        $exportResponse->assertStatus(200);
        $this->assertStringContainsString('text/csv', $exportResponse->headers->get('content-type'));
    }

    public function test_home_page_renders_hero_slider_with_slides(): void
    {
        $response = $this->get('/');
        $response->assertStatus(200);
        $response->assertSee('Pelayanan Surat Cepat, Akurat, dan Terintegrasi TTE Sah.');
        $response->assertSee('Membangun Mallusetasi yang Maju, Melayani, dan Menginspirasi.');
        $response->assertSee('Jadwal Pelayanan Kantor Kecamatan Mallusetasi');
    }

    public function test_admin_can_view_and_update_hero_slides(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
        ]);

        // 1. Admin melihat halaman kelola hero slider
        $indexResponse = $this->actingAs($admin)->get('/admin/hero');
        $indexResponse->assertStatus(200);
        $indexResponse->assertSee('Pengaturan Hero Slider');

        // 2. Admin memperbarui slide dengan teks dan foto baru
        $fakeImage = UploadedFile::fake()->image('kantor_baru.jpg', 1920, 1080);
        $updateResponse = $this->actingAs($admin)->post('/admin/hero', [
            'slides' => [
                [
                    'image_file' => $fakeImage,
                    'kicker' => 'KANTOR CAMAT TERPADU',
                    'icon' => 'fa-landmark',
                    'badge' => 'Pusat Layanan Mallusetasi',
                    'title' => 'Wajah Baru Kantor Camat Mallusetasi 2026',
                    'desc' => 'Gedung kantor kecamatan modern yang siap melayani kebutuhan administrasi warga dengan prima.',
                    'btnPrimaryText' => 'Pelayanan Online →',
                    'btnPrimaryUrl' => '/surat',
                    'btnSecondaryText' => 'Profil Lengkap',
                    'btnSecondaryUrl' => '/profil',
                ],
            ],
        ]);

        $updateResponse->assertRedirect('/admin/hero');
        $updateResponse->assertSessionHas('success');

        // 3. Verifikasi di profil database
        $profile = Profile::first();
        $this->assertNotNull($profile->hero_slides);
        $this->assertCount(1, $profile->hero_slides);
        $this->assertEquals('Wajah Baru Kantor Camat Mallusetasi 2026', $profile->hero_slides[0]['title']);
        $this->assertEquals('KANTOR CAMAT TERPADU', $profile->hero_slides[0]['kicker']);
        $this->assertStringStartsWith('uploads/hero/hero_', $profile->hero_slides[0]['image']);

        // 4. Verifikasi muncul di homepage publik (akses warga/guest)
        auth()->logout();
        $homeResponse = $this->get('/');
        $homeResponse->assertStatus(200);
        $homeResponse->assertSee('Wajah Baru Kantor Camat Mallusetasi 2026');
        $homeResponse->assertSee('KANTOR CAMAT TERPADU');

        // 5. Admin mereset slide ke default
        $resetResponse = $this->actingAs($admin)->post('/admin/hero/reset');
        $resetResponse->assertRedirect('/admin/hero');
        $resetResponse->assertSessionHas('success');

        $profile->refresh();
        $this->assertNull($profile->hero_slides);
        $this->assertCount(3, $profile->hero_slides_data);
    }
}
