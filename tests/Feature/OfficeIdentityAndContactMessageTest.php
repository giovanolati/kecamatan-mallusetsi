<?php

namespace Tests\Feature;

use App\Mail\ContactMessageMail;
use App\Models\ContactMessage;
use App\Models\Profile;
use App\Models\User;
use App\Services\JwtAuthService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class OfficeIdentityAndContactMessageTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;
    protected string $adminJwt;
    protected Profile $profile;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');

        $this->profile = Profile::create([
            'subdistrict_name' => 'Kecamatan Mallusetasi',
            'office_name' => 'Kantor Kecamatan Mallusetasi',
            'office_tagline' => 'Komitmen kami adalah melayani masyarakat dengan sepenuh hati.',
            'administrative_area' => 'Kabupaten Barru, Provinsi Sulawesi Selatan',
            'office_address' => 'Jl. Poros Makassar - Parepare KM 120, Palanro',
            'office_phone' => '0421-91234',
            'office_email' => 'camat@mallusetasi.go.id',
            'camat_name' => 'Drs. H. Syamsir, M.Si.',
            'camat_nip' => '197508121998031005',
            'history' => 'Sejarah Kecamatan Mallusetasi',
            'vision' => 'Terwujudnya pelayanan masyarakat terbaik',
            'mission' => "1. Melayani prima\n2. Tata kelola bersih",
            'total_population' => 30000,
            'male_population' => 15000,
            'female_population' => 15000,
            'total_families' => 8500,
            'area_size' => 216.58,
        ]);

        $this->admin = User::create([
            'nama' => 'Administrator Mallusetasi',
            'name' => 'admin_mallusetasi',
            'email' => 'admin@mallusetasi.go.id',
            'password' => Hash::make('password123'),
            'role' => 'admin',
        ]);

        $jwtService = app(JwtAuthService::class);
        $this->adminJwt = $jwtService->generateToken($this->admin);
    }

    protected function actingAdmin()
    {
        return $this->withCookie('jwt_token', $this->adminJwt)
            ->actingAs($this->admin);
    }

    public function test_admin_can_update_office_identity_and_camat_leadership(): void
    {
        $fakePhoto = UploadedFile::fake()->image('camat_baru.jpg', 600, 600);

        $payload = [
            'office_name' => 'Kantor Pemerintah Kecamatan Mallusetasi Terpadu',
            'office_tagline' => 'Melayani dengan Integritas dan Responsif',
            'administrative_area' => 'Wilayah Mallusetasi, Barru, Sulsel',
            'office_address' => 'Palanro Central Office No. 10',
            'office_phone' => '081234567890',
            'office_email' => 'layanan@mallusetasi.go.id',
            'camat_name' => 'Drs. Andi Mallusetasi, M.Si.',
            'camat_nip' => '198001012005011001',
            'camat_photo' => $fakePhoto,
            'history' => 'Sejarah pembaruan kantor kecamatan...',
            'vision' => 'Visi Menuju Kecamatan Digital',
            'mission' => "1. Transformasi Digital\n2. Akuntabilitas",
            'total_population' => 31200,
            'male_population' => 15600,
            'female_population' => 15600,
            'total_families' => 8900,
            'area_size' => 220.5,
        ];

        $response = $this->actingAdmin()->put(route('admin.profile.update'), $payload);

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $this->profile->refresh();

        $this->assertEquals('Kantor Pemerintah Kecamatan Mallusetasi Terpadu', $this->profile->nama_kantor);
        $this->assertEquals('Melayani dengan Integritas dan Responsif', $this->profile->tagline_kantor);
        $this->assertEquals('Wilayah Mallusetasi, Barru, Sulsel', $this->profile->wilayah_administratif);
        $this->assertEquals('Palanro Central Office No. 10', $this->profile->alamat_kantor);
        $this->assertEquals('081234567890', $this->profile->telepon_kantor);
        $this->assertEquals('layanan@mallusetasi.go.id', $this->profile->email_kantor);
        $this->assertEquals('Drs. Andi Mallusetasi, M.Si.', $this->profile->camat_name);
        $this->assertEquals('198001012005011001', $this->profile->camat_nip);
        $this->assertNotNull($this->profile->camat_photo);
    }

    public function test_homepage_contact_section_and_footer_display_updated_office_identity(): void
    {
        $this->profile->update([
            'office_name' => 'Kantor Kecamatan Mallusetasi Berdasi',
            'office_tagline' => 'Layanan Publik Cepat dan Ramah Warga',
            'office_address' => 'Jl. Bahari No. 99 Palanro',
            'office_phone' => '0421-888999',
            'office_email' => 'kontak-resmi@mallusetasi.go.id',
        ]);

        $response = $this->get(route('home'));

        $response->assertStatus(200);
        $response->assertSee('Kantor Kecamatan Mallusetasi Berdasi');
        $response->assertSee('Layanan Publik Cepat dan Ramah Warga');
        $response->assertSee('Jl. Bahari No. 99 Palanro');
        $response->assertSee('Kontak Melayani: 0421-888999');
        $response->assertSee('Email: kontak-resmi@mallusetasi.go.id');
        $response->assertSee('href="tel:0421888999"', false);
        $response->assertSee('href="mailto:kontak-resmi@mallusetasi.go.id"', false);
    }

    public function test_citizen_can_submit_contact_form_and_email_is_sent(): void
    {
        Mail::fake();

        $messageData = [
            'name' => 'Muh. Fadli Warga',
            'email' => 'fadli.warga@gmail.com',
            'topic' => 'Permohonan Jadwal Sosialisasi KTP Digital',
            'message' => 'Selamat siang admin, mohon informasi apakah kantor camat membuka layanan keliling sosialisasi IKD?',
        ];

        $response = $this->post(route('contact.send'), $messageData);

        $response->assertRedirect();
        $response->assertSessionHas('success');

        // Pastikan tersimpan di database contact_messages
        $this->assertDatabaseHas('contact_messages', [
            'name' => 'Muh. Fadli Warga',
            'email' => 'fadli.warga@gmail.com',
            'topic' => 'Permohonan Jadwal Sosialisasi KTP Digital',
            'is_read' => false,
        ]);

        // Pastikan mailable terkirim ke email kantor kecamatan
        Mail::assertSent(ContactMessageMail::class, function ($mail) {
            return $mail->hasTo('camat@mallusetasi.go.id') &&
                $mail->contactMessage->email === 'fadli.warga@gmail.com' &&
                $mail->hasReplyTo('fadli.warga@gmail.com', 'Muh. Fadli Warga');
        });
    }

    public function test_contact_form_validation_rejects_empty_inputs(): void
    {
        Mail::fake();

        $response = $this->post(route('contact.send'), [
            'name' => '',
            'email' => 'not-an-email',
            'topic' => '',
            'message' => '',
        ]);

        $response->assertSessionHasErrors(['name', 'email', 'topic', 'message']);
        $this->assertEquals(0, ContactMessage::count());
        Mail::assertNothingSent();
    }

    public function test_admin_can_view_mark_as_read_and_delete_contact_message(): void
    {
        $contactMessage = ContactMessage::create([
            'name' => 'Warga Percobaan',
            'email' => 'percobaan@example.com',
            'topic' => 'Pertanyaan Pelayanan Loket',
            'message' => 'Halo, saya ingin menanyakan jadwal buka hari Jumat.',
            'is_read' => false,
        ]);

        // 1. Admin melihat halaman profil admin bersih tanpa tabel kontak yang telah dihapus
        $viewResponse = $this->actingAdmin()->get(route('admin.profile.edit'));
        $viewResponse->assertStatus(200);
        $viewResponse->assertDontSee('Pesan Masuk dari Formulir Kontak Website');

        // 2. Admin menandai pesan sebagai sudah dibaca
        $readResponse = $this->actingAdmin()->patch(route('admin.profile.contact-messages.read', $contactMessage->id_contact_message));
        $readResponse->assertRedirect();
        $readResponse->assertSessionHas('success');

        $this->assertTrue($contactMessage->fresh()->is_read);

        // 3. Admin menghapus pesan kontak
        $deleteResponse = $this->actingAdmin()->delete(route('admin.profile.contact-messages.delete', $contactMessage->id_contact_message));
        $deleteResponse->assertRedirect();
        $deleteResponse->assertSessionHas('success');

        $this->assertDatabaseMissing('contact_messages', [
            'id_contact_message' => $contactMessage->id_contact_message,
        ]);
    }

    public function test_contact_form_warns_clearly_when_smtp_app_password_is_missing(): void
    {
        Mail::fake();
        config([
            'mail.default' => 'smtp',
            'mail.mailers.smtp.password' => '',
        ]);

        $response = $this->post(route('contact.send'), [
            'name' => 'Warga Penguji',
            'email' => 'warga.uji@example.com',
            'topic' => 'Uji Koneksi Gmail',
            'message' => 'Menguji peringatan saat MAIL_PASSWORD kosong.',
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('warning');

        $this->assertDatabaseHas('contact_messages', [
            'email' => 'warga.uji@example.com',
            'topic' => 'Uji Koneksi Gmail',
        ]);

        Mail::assertNothingSent();
    }

    public function test_footer_powered_by_links_to_kkn_undipa_page(): void
    {
        $home = $this->get(route('home'));
        $home->assertStatus(200);
        $home->assertSee('Powered by');
        $home->assertSee('KKN TEMATIK UNIVERSITAS UNDIPA MAKASSAR 2026');
        $home->assertSee(route('kkn.undipa'));

        $kknPage = $this->get(route('kkn.undipa'));
        $kknPage->assertStatus(200);
        $kknPage->assertSee('KKN TEMATIK UNIVERSITAS UNDIPA MAKASSAR 2026');
    }
}
