<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Profile extends Model
{
    use HasFactory, HasUuids;

    protected $primaryKey = 'id_profile';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'id_profile',
        'office_name',
        'office_tagline',
        'administrative_area',
        'office_address',
        'office_phone',
        'office_email',
        'history',
        'history_image',
        'vision',
        'vision_description',
        'mission',
        'total_population',
        'male_population',
        'female_population',
        'total_families',
        'area_size',
        'camat_name',
        'camat_nip',
        'camat_photo',
        'sekcam_name',
        'sambutan_camat',
        'tte_signature_image',
        'officials',
        'service_schedule',
        'hero_slides',
        'system_settings',
    ];

    protected static function booted(): void
    {
        static::creating(function (Profile $profile) {
            $profile->history ??= 'Kecamatan Mallusetasi merupakan salah satu wilayah strategis di Kabupaten Barru, Sulawesi Selatan.';
            $profile->vision ??= 'Mewujudkan Pelayanan yang Lebih Baik, Transparan, dan Terpercaya';
            $profile->mission ??= 'Meningkatkan kualitas dan kemudahan pelayanan administrasi bagi seluruh warga.';
            $profile->camat_name ??= 'ANDI SANDY MULAPUTRA, S.E., M.M.';
            $profile->camat_nip ??= '19810620 200604 1 009';
        });
    }

    public function getIdAttribute(): ?string
    {
        return $this->attributes['id_profile'] ?? null;
    }

    public function setIdAttribute($value): void
    {
        $this->attributes['id_profile'] = $value;
    }

    protected function casts(): array
    {
        return [
            'total_population' => 'integer',
            'male_population' => 'integer',
            'female_population' => 'integer',
            'total_families' => 'integer',
            'area_size' => 'decimal:2',
            'officials' => 'array',
            'service_schedule' => 'array',
            'hero_slides' => 'array',
            'system_settings' => 'array',
        ];
    }

    public static function checkTtePin(?self $profile, ?string $enteredPin): bool
    {
        if (empty($enteredPin)) {
            return false;
        }

        if ($profile) {
            return $profile->verifyTtePin($enteredPin);
        }

        if (app()->environment('testing')) {
            return hash_equals('123456', $enteredPin);
        }

        return false;
    }

    public function verifyTtePin(?string $enteredPin): bool
    {
        if (empty($enteredPin)) {
            return false;
        }

        $storedPin = (string) ($this->system_settings['tte_pin'] ?? '');
        if ($storedPin === '') {
            if (app()->environment('testing')) {
                return hash_equals('123456', $enteredPin);
            }
            return false;
        }

        if (str_starts_with($storedPin, '$2y$') || str_starts_with($storedPin, '$2a$') || str_starts_with($storedPin, '$argon2')) {
            return \Illuminate\Support\Facades\Hash::check($enteredPin, $storedPin);
        }

        return hash_equals($storedPin, $enteredPin);
    }

    public function getSettingsAttribute(): array
    {
        $default = [
            'app_name' => 'Portal Resmi Pelayanan Kecamatan Mallusetasi',
            'contact_email' => 'pelayanan@mallusetasi.go.id',
            'contact_phone' => '0421-91234',
            'operating_hours' => 'Senin - Jumat: 08.00 - 15.30 WITA',
            'sla_hours' => '24 Jam Kerja',
            'maintenance_mode' => '0',
            'bsre_api_url' => 'https://esign-api.barrukab.go.id/v1/sign/pdf',
            'bsre_cert_id' => 'CERT-MALLU-2026-092',
            'qr_layout' => 'qr_text',
            'tte_provider' => 'Pemerintah Kabupaten Barru',
            'tte_issuer' => 'Kecamatan Mallusetasi',
            'tte_auto_stamp' => true,
            'tte_passphrase_required' => true,
            'tte_pin' => null,
            'whatsapp_provider' => 'Fonnte',
            'whatsapp_sender' => '+62 821-9988-7700',
            'whatsapp_token' => '',
            'whatsapp_template' => 'Halo {nama_pemohon}, permohonan surat {jenis_surat} dengan nomor referensi {nomor_surat} telah selesai diverifikasi dan disahkan oleh Camat Mallusetasi. Dokumen digital dengan Tanda Tangan Elektronik (TTE) resmi dapat diunduh pada tautan berikut: {link_unduh}. Terima kasih.',
            'whatsapp_enabled' => true,
            'whatsapp_admin_phone' => '081242334455',
            'news_image_ratio' => '16:9',
            'session_lifetime' => '60',
            'max_login_attempts' => '5',
            'citizen_idle_logout_enabled' => true,
            'citizen_idle_timeout_minutes' => 15,
            'google_drive_enabled' => true,
            'google_drive_client_id' => '',
            'google_drive_client_secret_enc' => '',
            'google_drive_api_key_enc' => '',
            'google_drive_folder_name' => 'Surat TTE Kecamatan Mallusetasi',
            'hero_rotation_speed' => 6,
            'village_urls' => [
                'palanro' => 'https://palanro.barrukab.go.id',
                'mallawa' => 'https://mallawa.barrukab.go.id',
                'bojo_baru' => 'https://bojobaru.barrukab.go.id',
                'cilellang' => 'https://desa-cilellang.barrukab.go.id',
                'nepo' => 'https://desa-nepo.barrukab.go.id',
                'bojo' => 'https://desa-bojo.barrukab.go.id',
                'kupa' => 'https://desa-kupa.barrukab.go.id',
                'manuba' => 'https://desa-manuba.barrukab.go.id',
            ],
        ];

        $saved = $this->system_settings;
        if (is_string($saved)) {
            $saved = json_decode($saved, true);
        }

        return is_array($saved) ? array_replace_recursive($default, $saved) : $default;
    }

    public function getHeroRotationSpeedAttribute(): int
    {
        $speed = (int) ($this->settings['hero_rotation_speed'] ?? 6);
        return $speed > 0 ? $speed : 6;
    }

    public function getJadwalPelayananAttribute(): array
    {
        $default = [
            'senin_kamis' => [
                'buka' => '08:00',
                'tutup' => '16:00',
            ],
            'jumat' => [
                'buka' => '08:00',
                'tutup' => '15:30',
            ],
        ];

        if (empty($this->service_schedule)) {
            return $default;
        }

        $schedule = $this->service_schedule;
        if (is_string($schedule)) {
            $schedule = json_decode($schedule, true);
        }

        return is_array($schedule) ? array_replace_recursive($default, $schedule) : $default;
    }

    /**
     * Cek status operasional pelayanan loket kantor berdasarkan waktu WITA (Asia/Makassar).
     */
    public function checkServiceStatus($time = null): array
    {
        $now = $time 
            ? (is_a($time, Carbon::class) ? $time->copy()->setTimezone('Asia/Makassar') : Carbon::parse($time, 'Asia/Makassar'))
            : Carbon::now('Asia/Makassar');

        $schedule = $this->jadwal_pelayanan;
        $dayOfWeek = (int) $now->dayOfWeek; // 0 = Minggu, 1 = Senin, ..., 5 = Jumat, 6 = Sabtu
        $currentTime = $now->format('H:i');

        $seninKamisBuka = $schedule['senin_kamis']['buka'] ?? '08:00';
        $seninKamisTutup = $schedule['senin_kamis']['tutup'] ?? '16:00';
        $jumatBuka = $schedule['jumat']['buka'] ?? '08:00';
        $jumatTutup = $schedule['jumat']['tutup'] ?? '15:30';

        $isOpen = false;
        $statusLabel = 'Pelayanan Tutup';
        $statusDetail = '';
        $todayHours = null;

        if ($dayOfWeek >= 1 && $dayOfWeek <= 4) { // Senin - Kamis
            $todayHours = ['buka' => $seninKamisBuka, 'tutup' => $seninKamisTutup];
            if ($currentTime >= $seninKamisBuka && $currentTime < $seninKamisTutup) {
                $isOpen = true;
                $statusLabel = 'Pelayanan Buka';
                $statusDetail = 'Buka s/d ' . $seninKamisTutup . ' WITA';
            } elseif ($currentTime < $seninKamisBuka) {
                $isOpen = false;
                $statusLabel = 'Pelayanan Tutup';
                $statusDetail = 'Buka hari ini pukul ' . $seninKamisBuka . ' WITA';
            } else {
                $isOpen = false;
                $statusLabel = 'Pelayanan Tutup';
                $nextBuka = ($dayOfWeek === 4) ? $jumatBuka : $seninKamisBuka;
                $nextDay = ($dayOfWeek === 4) ? 'Jumat' : 'besok';
                $statusDetail = 'Buka ' . $nextDay . ' pukul ' . $nextBuka . ' WITA';
            }
        } elseif ($dayOfWeek === 5) { // Jumat
            $todayHours = ['buka' => $jumatBuka, 'tutup' => $jumatTutup];
            if ($currentTime >= $jumatBuka && $currentTime < $jumatTutup) {
                $isOpen = true;
                $statusLabel = 'Pelayanan Buka';
                $statusDetail = 'Buka s/d ' . $jumatTutup . ' WITA';
            } elseif ($currentTime < $jumatBuka) {
                $isOpen = false;
                $statusLabel = 'Pelayanan Tutup';
                $statusDetail = 'Buka hari ini pukul ' . $jumatBuka . ' WITA';
            } else {
                $isOpen = false;
                $statusLabel = 'Pelayanan Tutup';
                $statusDetail = 'Buka kembali Senin pukul ' . $seninKamisBuka . ' WITA';
            }
        } else { // Sabtu (6) atau Minggu (0)
            $todayHours = null;
            $isOpen = false;
            $statusLabel = 'Pelayanan Tutup';
            $statusDetail = 'Libur Akhir Pekan (Buka Senin ' . $seninKamisBuka . ' WITA)';
        }

        return [
            'is_open' => $isOpen,
            'status_label' => $statusLabel,
            'status_detail' => $statusDetail,
            'current_time' => $currentTime,
            'day_of_week' => $dayOfWeek,
            'today_hours' => $todayHours,
            'senin_kamis' => [
                'buka' => $seninKamisBuka,
                'tutup' => $seninKamisTutup,
            ],
            'jumat' => [
                'buka' => $jumatBuka,
                'tutup' => $jumatTutup,
            ],
        ];
    }

    public function getServiceStatusAttribute(): array
    {
        return $this->checkServiceStatus();
    }

    public function getTotalPendudukAttribute(): int
    {
        return $this->total_population ?? 25670;
    }

    public function getJumlahLakiLakiAttribute(): int
    {
        return $this->male_population ?? 12890;
    }

    public function getJumlahPerempuanAttribute(): int
    {
        return $this->female_population ?? 12780;
    }

    public function getTotalKkAttribute(): int
    {
        return $this->total_families ?? 7420;
    }

    public function getLuasWilayahAttribute(): float
    {
        return (float) ($this->area_size ?? 165.20);
    }

    public function getNamaCamatAttribute(): string
    {
        return $this->camat_name ?? 'ANDI SANDY MULAPUTRA, S.E., M.M.';
    }

    public function getNamaKantorAttribute(): string
    {
        return $this->office_name ?: ($this->settings['app_name'] ?? 'Kantor Kecamatan Mallusetasi');
    }

    public function getTaglineKantorAttribute(): string
    {
        return $this->office_tagline ?: 'Komitmen kami adalah melayani masyarakat dengan sepenuh hati.';
    }

    public function getWilayahAdministratifAttribute(): string
    {
        return $this->administrative_area ?: 'Kecamatan Mallusetasi, Kabupaten Barru';
    }

    public function getAlamatKantorAttribute(): string
    {
        return $this->office_address ?: 'Palanro, Mallusetasi, Barru, Sulawesi Selatan 90753';
    }

    public function getTeleponKantorAttribute(): string
    {
        return $this->office_phone ?: ($this->settings['contact_phone'] ?? '(0421) 91234 / 0812-4233-4455');
    }

    public function getEmailKantorAttribute(): string
    {
        return $this->office_email ?: ($this->settings['contact_email'] ?? 'info@mallusetasi.go.id');
    }

    public function getFotoCamatUrlAttribute(): string
    {
        if (!empty($this->camat_photo)) {
            if (str_starts_with($this->camat_photo, 'http://') || str_starts_with($this->camat_photo, 'https://')) {
                return $this->camat_photo;
            }
            return asset($this->camat_photo);
        }
        $camatOfficial = $this->officials_data['camat'] ?? [];
        if (!empty($camatOfficial['image'])) {
            $img = $camatOfficial['image'];
            if (str_starts_with($img, 'http://') || str_starts_with($img, 'https://')) {
                return $img;
            }
            return asset($img);
        }
        return asset('images/camat.png');
    }

    public function getCamatPangkatAttribute(): string
    {
        return 'Pembina Tk. I';
    }

    public function getSejarahAttribute(): ?string
    {
        return $this->history;
    }

    public function getFotoSejarahUrlAttribute(): string
    {
        if (!empty($this->history_image)) {
            if (str_starts_with($this->history_image, 'http://') || str_starts_with($this->history_image, 'https://')) {
                return $this->history_image;
            }
            return asset($this->history_image);
        }
        return 'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&w=700&q=80';
    }

    public function getHasCustomHistoryImageAttribute(): bool
    {
        return !empty($this->history_image);
    }

    public function getVisiMisiAttribute(): ?string
    {
        return $this->vision;
    }

    public function getUraianVisiAttribute(): string
    {
        return $this->vision_description ?? 'Terwujudnya pelayanan publik Kecamatan Mallusetasi yang profesional, akuntabel, dan berorientasi pada kepuasan masyarakat melalui pemanfaatan teknologi modern.';
    }

    public function getOfficialsDataAttribute(): array
    {
        $officials = $this->officials;
        if (is_string($officials)) {
            $officials = json_decode($officials, true);
        }
        return is_array($officials) ? $officials : [];
    }

    public function getMisiAttribute(): array
    {
        if (empty($this->mission)) {
            return [];
        }

        $lines = preg_split('/\r\n|\r|\n/', trim($this->mission));
        $result = [];
        $counter = 1;

        foreach ($lines as $line) {
            $line = trim($line);
            if (empty($line)) continue;

            $cleaned = preg_replace('/^\d+[\.\)]\s*/', '', $line);
            $result[] = [
                'nomor' => sprintf('%02d', $counter++),
                'uraian' => $cleaned,
            ];
        }

        return $result;
    }

    public function getHeroSlidesDataAttribute(): array
    {
        $slides = $this->hero_slides;
        if (is_string($slides)) {
            $slides = json_decode($slides, true);
        }

        if (!is_array($slides) || empty($slides)) {
            $slides = [
                [
                    'image' => 'images/hero/kantor-camat.jpg',
                    'kicker' => 'KECAMATAN MALLUSETASI',
                    'icon' => 'fa-landmark-flag',
                    'badge' => 'Kantor Camat Mallusetasi',
                    'title' => 'Membangun Mallusetasi yang Maju, Melayani, dan Menginspirasi.',
                    'desc' => 'Pemerintahan kecamatan hadir untuk memberikan pelayanan yang transparan, mudah, dan terpercaya bagi seluruh lapisan masyarakat.',
                    'btnPrimaryText' => 'Jelajahi Layanan →',
                    'btnPrimaryUrl' => route('services.index'),
                    'btnSecondaryText' => 'Profil Wilayah',
                    'btnSecondaryUrl' => route('profile'),
                ],
                [
                    'image' => 'https://images.unsplash.com/photo-1497366216548-37526070297c?auto=format&fit=crop&w=1920&q=80',
                    'kicker' => 'LAYANAN ADMINISTRASI DIGITAL',
                    'icon' => 'fa-file-shield',
                    'badge' => 'Administrasi Kependudukan',
                    'title' => 'Pelayanan Surat Cepat, Akurat, dan Terintegrasi TTE Sah.',
                    'desc' => 'Pengurusan rekomendasi nikah dan izin pemakaian fasilitas umum dapat diajukan secara daring maupun melalui loket pelayanan langsung kantor kecamatan.',
                    'btnPrimaryText' => 'Ajukan Surat Online →',
                    'btnPrimaryUrl' => route('services.index'),
                    'btnSecondaryText' => 'Lacak Status Surat',
                    'btnSecondaryUrl' => route('services.track'),
                ],
                [
                    'image' => 'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&w=1920&q=80',
                    'kicker' => 'GERBANG UTARA KABUPATEN BARRU',
                    'icon' => 'fa-map-location-dot',
                    'badge' => 'Kawasan Pesisir & Maritim',
                    'title' => 'Harmoni Kemajuan 8 Desa dan Kelurahan Pesisir Mallusetasi.',
                    'desc' => 'Mewujudkan tata kelola wilayah yang inklusif untuk kesejahteraan warga Palanro, Mallawa, Bojo, Bojo Baru, Cilellang, Nepo, Kupa, dan Manuba.',
                    'btnPrimaryText' => 'Kenali 8 Wilayah →',
                    'btnPrimaryUrl' => route('profile') . '#peta-wilayah',
                    'btnSecondaryText' => 'Kirim Pengaduan',
                    'btnSecondaryUrl' => route('complaints.index'),
                ],
            ];
        }

        $normalizeHostUrl = static function (?string $rawUrl, string $fallback): string {
            $val = trim((string) $rawUrl);
            if ($val === '') {
                return $fallback;
            }
            if (str_starts_with($val, '#')) {
                return $val;
            }
            if (preg_match('#^https?://(127\.0\.0\.1|localhost)(:\d+)?(/.*)?$#i', $val, $m)) {
                $path = $m[3] ?? '/';
                return url($path);
            }
            if (str_starts_with($val, 'http://') || str_starts_with($val, 'https://')) {
                return $val;
            }
            return url('/' . ltrim($val, '/'));
        };

        foreach ($slides as &$slide) {
            $slide['btnPrimaryUrl'] = $normalizeHostUrl($slide['btnPrimaryUrl'] ?? null, route('services.index'));
            $slide['btnSecondaryUrl'] = $normalizeHostUrl($slide['btnSecondaryUrl'] ?? null, route('profile'));

            if (str_contains(strtolower((string) ($slide['btnPrimaryText'] ?? '')), 'kenali 8 wilayah')) {
                $primaryPath = parse_url($slide['btnPrimaryUrl'], PHP_URL_PATH) ?: '';
                if (rtrim($primaryPath, '/') === '/profil' && !str_contains($slide['btnPrimaryUrl'], '#')) {
                    $slide['btnPrimaryUrl'] = route('profile') . '#peta-wilayah';
                }
            }

            $img = $slide['image'] ?? 'images/hero/kantor-camat.jpg';
            if (preg_match('#^https?://(127\.0\.0\.1|localhost)(:\d+)?(/.*)?$#i', $img, $m)) {
                $slide['image_url'] = asset(ltrim($m[3] ?? '', '/'));
            } elseif (str_starts_with($img, 'http://') || str_starts_with($img, 'https://')) {
                $slide['image_url'] = $img;
            } elseif (str_starts_with($img, 'storage/')) {
                $slide['image_url'] = asset($img);
            } else {
                $slide['image_url'] = asset($img);
            }

            // URL foto khusus mobile (jika ada, otomatis fallback ke desktop)
            $imgMobile = $slide['image_mobile'] ?? null;
            if (!empty($imgMobile)) {
                if (preg_match('#^https?://(127\.0\.0\.1|localhost)(:\d+)?(/.*)?$#i', $imgMobile, $m)) {
                    $slide['image_mobile_url'] = asset(ltrim($m[3] ?? '', '/'));
                } elseif (str_starts_with($imgMobile, 'http://') || str_starts_with($imgMobile, 'https://')) {
                    $slide['image_mobile_url'] = $imgMobile;
                } elseif (str_starts_with($imgMobile, 'storage/')) {
                    $slide['image_mobile_url'] = asset($imgMobile);
                } else {
                    $slide['image_mobile_url'] = asset($imgMobile);
                }
            } else {
                $slide['image_mobile_url'] = $slide['image_url'];
            }
        }

        return $slides;
    }

    public static function newsImageRatioClass(?string $ratio = null): string
    {
        $activeRatio = $ratio ?? (static::first()?->settings['news_image_ratio'] ?? '16:9');

        return match ($activeRatio) {
            '4:3' => 'aspect-[4/3]',
            '3:2' => 'aspect-[3/2]',
            '1:1' => 'aspect-square',
            '21:9' => 'aspect-[21/9]',
            default => 'aspect-video',
        };
    }
}
