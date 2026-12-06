<?php

namespace Tests\Feature;

use App\Models\LetterRequest;
use App\Models\Profile;
use App\Models\User;
use App\Models\Village;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminComponentsTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;
    protected Village $village;

    protected function setUp(): void
    {
        parent::setUp();

        $this->village = Village::create([
            'name' => 'Palanro',
            'type' => 'Kelurahan',
            'population_count' => 5000,
            'head_name' => 'Lurah Palanro',
        ]);

        $this->admin = User::create([
            'name' => 'Admin Mallusetasi',
            'email' => 'admin@mallusetasi.go.id',
            'role' => 'admin',
            'password' => Hash::make('password123'),
        ]);

        Profile::create([
            'history' => 'Sejarah Mallusetasi',
            'vision' => 'Visi Mallusetasi',
            'mission' => 'Misi Mallusetasi',
            'camat_name' => 'ANDI SANDY MULAPUTRA,S.E.,M.M',
            'camat_nip' => '198105142006041014',
        ]);
    }

    public function test_admin_layout_renders_global_confirm_modal_and_loading_screen(): void
    {
        $response = $this->actingAs($this->admin)->get(route('admin.dashboard'));
        $response->assertOk();

        // 1. Global confirmation modal is present
        $response->assertSee('open-confirm-modal', false);
        $response->assertSee('window.showConfirmModal', false);
        // 2. Fullscreen loading screen is present
        $response->assertSee('show-loading-screen', false);
        $response->assertSee('window.showLoadingScreen', false);
    }

    public function test_alert_component_displays_flash_messages(): void
    {
        $response = $this->actingAs($this->admin)
            ->withSession(['success' => 'Operasi data berhasil disimpan ke database!'])
            ->get(route('admin.citizens'));

        $response->assertOk();
        $response->assertSee('x-data="{ show: true }"', false);
        $response->assertSee('Operasi data berhasil disimpan ke database!');
        $response->assertSee('fa-circle-check', false);
    }

    public function test_letter_izin_fasilitas_matches_official_template_and_yth_is_flush_left(): void
    {
        $letter = LetterRequest::create([
            'tracking_code' => 'MLS-202611-TEST',
            'service_type' => 'izin_fasilitas_umum',
            'applicant_name' => 'Asap Rocky',
            'facility_type' => 'Lapangan Sepak Bola Palanro',
            'facility_location' => 'Kelurahan Palanro',
            'usage_date' => '2026-11-20',
            'usage_time' => '08:00 - 12:00',
            'purpose_description' => 'Konser Musik dan Pembinaan Seni Pemuda',
            'village_id' => $this->village->id,
            'phone_number' => '081234567890',
            'status' => 'pending',
            'letter_number' => '000.1.4 /......./Kec. Mallusetasi',
        ]);

        $renderedHtml = view('pdf.izin_fasilitas', [
            'letter' => $letter,
            'logoBase64' => '',
            'printedDateMonthYear' => 'Oktober 2026',
            'formattedUsageDate' => 'Jumat, 20 November 2026',
            'camatName' => 'ANDI SANDY MULAPUTRA,S.E.,M.M',
            'camatNip' => '198105142006041014',
            'camatPangkat' => 'Pembina Tk. I',
            'referenceNumber' => '',
            'referenceDate' => '',
        ])->render();

        // 1. Font Times New Roman & Justify
        $this->assertStringContainsString("font-family: 'Times New Roman'", $renderedHtml);
        $this->assertStringContainsString('text-align: justify;', $renderedHtml);

        // 2. Kop Surat: Instansi & No. Telp
        $this->assertStringContainsString('PEMERINTAH KABUPATEN BARRU', $renderedHtml);
        $this->assertStringContainsString('KECAMATAN MALLUSETASI', $renderedHtml);
        $this->assertStringContainsString('Jl. Sultan Hasanuddin No. 10 &nbsp;Tlp. 0427 – 2324868', $renderedHtml);

        // 3. Garis Kop: Garis Besar dan Garis Kecil (Double Line) & KodePos 90753
        $this->assertStringContainsString('border-top: 3.5px solid #000', $renderedHtml);
        $this->assertStringContainsString('border-bottom: 1px solid #000', $renderedHtml);
        $this->assertStringContainsString('KodePos 90753', $renderedHtml);

        // 4. Tanggal kanan atas: Palanro,     Oktober 2026
        $this->assertStringContainsString('Palanro, &nbsp;&nbsp;&nbsp;&nbsp;Oktober 2026', $renderedHtml);

        // 5. Yth. RATA KIRI (flush-left) tanpa indentasi berundak
        $this->assertStringContainsString('<div class="recipient-section">', $renderedHtml);
        $this->assertStringContainsString('<div>Yth.</div>', $renderedHtml);
        $this->assertStringContainsString('<div>Asap Rocky</div>', $renderedHtml);
        $this->assertStringContainsString('<div>di –</div>', $renderedHtml);
        $this->assertStringContainsString('<div>Tempat</div>', $renderedHtml);

        // Tidak boleh ada padding berundak pada recipient section
        $this->assertStringNotContainsString('pl-4', $renderedHtml);
        $this->assertStringNotContainsString('pl-8', $renderedHtml);

        // 6. Tanda tangan Camat
        $this->assertStringContainsString('CAMAT MALLUSETASI,', $renderedHtml);
        $this->assertStringContainsString('ANDI SANDY MULAPUTRA,S.E.,M.M', $renderedHtml);
        $this->assertStringContainsString('Pangkat : Pembina Tk. I', $renderedHtml);
        $this->assertStringContainsString('NIP. 198105142006041014', $renderedHtml);
    }

    public function test_admin_news_and_citizens_use_confirm_modal_and_empty_state(): void
    {
        $citizensResponse = $this->actingAs($this->admin)->get(route('admin.citizens', ['q' => 'NamaTidakMungkinAdaXYZ123']));
        $citizensResponse->assertOk();
        $citizensResponse->assertSee('showConfirmModal', false);
        $citizensResponse->assertSee('Tidak Ada Data Warga Ditemukan');

        $newsResponse = $this->actingAs($this->admin)->get(route('admin.news.index', ['q' => 'BeritaTidakMungkinAdaXYZ123']));
        $newsResponse->assertOk();
        $newsResponse->assertSee('showConfirmModal', false);
        $newsResponse->assertSee('Belum Ada Berita yang Sesuai');
    }
}
