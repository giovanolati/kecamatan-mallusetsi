<?php

namespace App\Services;

use Carbon\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class BmkgWeatherService
{
    /**
     * Kode Wilayah Kemendagri / BMKG:
     * 73.11.05.1001 = Kelurahan Palanro, Kecamatan Mallusetasi, Kabupaten Barru, Sulawesi Selatan
     */
    public const DEFAULT_ADM4 = '73.11.05.1001';

    /**
     * Endpoint Resmi BMKG Open Data Prakiraan Cuaca
     */
    public const BMKG_API_URL = 'https://api.bmkg.go.id/publik/prakiraan-cuaca';

    /**
     * Ambil data cuaca dari BMKG dengan sistem caching 30 menit
     */
    public function getWeather(string $adm4 = self::DEFAULT_ADM4, bool $forceRefresh = false): array
    {
        $cacheKey = 'bmkg_weather_data_' . str_replace('.', '_', $adm4);

        if ($forceRefresh) {
            Cache::forget($cacheKey);
        }

        return Cache::remember($cacheKey, 1800, function () use ($adm4) {
            return $this->fetchFromBmkg($adm4);
        });
    }

    /**
     * Panggil API BMKG dan olah data JSON sesuai spesifikasi BMKG
     */
    public function fetchFromBmkg(string $adm4 = self::DEFAULT_ADM4): array
    {
        $apiUrl = self::BMKG_API_URL . '?adm4=' . urlencode($adm4);

        try {
            // Gunakan timeout 5 detik agar halaman web tetap responsif jika BMKG sedang lambat
            $response = Http::timeout(5)
                ->acceptJson()
                ->get($apiUrl);

            if ($response->successful()) {
                $data = $response->json();
                if (is_array($data) && isset($data['data'][0])) {
                    return $this->parseBmkgData($data, $adm4);
                }
            }

            // Fallback via file_get_contents dengan stream context jika Http client mengalami kendala SSL lokal
            $context = stream_context_create([
                'http' => [
                    'timeout' => 5,
                    'header' => "Accept: application/json\r\nUser-Agent: Portal-Kecamatan-Mallusetasi/1.0\r\n",
                ],
            ]);

            $rawContent = @file_get_contents($apiUrl, false, $context);
            if ($rawContent !== false) {
                $data = json_decode($rawContent, true);
                if (is_array($data) && isset($data['data'][0])) {
                    return $this->parseBmkgData($data, $adm4);
                }
            }
        } catch (\Throwable $e) {
            Log::warning('[BMKG Weather] Gagal memuat data dari API BMKG: ' . $e->getMessage());
        }

        // Kembalikan fallback cuaca Palanro, Mallusetasi jika server BMKG tidak dapat dijangkau
        return $this->getFallbackWeather($adm4);
    }

    /**
     * Parsing struktur data JSON dari BMKG
     */
    protected function parseBmkgData(array $data, string $adm4): array
    {
        $lokasiRaw = $data['lokasi'] ?? ($data['data'][0]['lokasi'] ?? []);
        $desa = $lokasiRaw['desa'] ?? 'Palanro';
        $kecamatan = $lokasiRaw['kecamatan'] ?? 'Mallusetasi';
        $kotkab = $lokasiRaw['kotkab'] ?? 'Barru';
        $provinsi = $lokasiRaw['provinsi'] ?? 'Sulawesi Selatan';
        $timezone = $lokasiRaw['timezone'] ?? 'Asia/Makassar';

        // Ambil prakiraan cuaca harian (array of days)
        $cuacaHari = $data['data'][0]['cuaca'] ?? [];
        $cuacaHariIni = $cuacaHari[0] ?? [];

        // Pilih slot waktu prakiraan cuaca yang paling relevan dengan waktu sekarang di WITA
        $currentSlot = $this->findNearestSlot($cuacaHariIni);

        $temp = isset($currentSlot['t']) ? (int) $currentSlot['t'] : 29;
        $weatherDesc = $currentSlot['weather_desc'] ?? 'Cerah Berawan';
        $weatherDescEn = $currentSlot['weather_desc_en'] ?? 'Partly Cloudy';
        $humidity = isset($currentSlot['hu']) ? (int) $currentSlot['hu'] : 78;
        $windSpeed = isset($currentSlot['ws']) ? round((float) $currentSlot['ws'], 1) : 10;
        $windDirRaw = $currentSlot['wd'] ?? 'W';
        $windDirection = $this->translateWindDirection($windDirRaw);
        $windDeg = $currentSlot['wd_deg'] ?? null;
        $rawImage = $currentSlot['image'] ?? '';
        $imageUrl = !empty($rawImage) ? str_replace(' ', '%20', $rawImage) : null;
        $localDatetime = $currentSlot['local_datetime'] ?? now('Asia/Makassar')->format('Y-m-d H:i:s');

        // Waktu slot yang diformat
        $waktuFormatted = 'Sekarang';
        if (!empty($currentSlot['local_datetime'])) {
            try {
                $waktuFormatted = Carbon::parse($currentSlot['local_datetime'], 'Asia/Makassar')->format('H:i') . ' WITA';
            } catch (\Throwable $e) {
                $waktuFormatted = 'WITA';
            }
        }

        // Format slot jam berikutnya hari ini (3-4 slot berikutnya)
        $nextSlots = [];
        if (is_array($cuacaHariIni)) {
            foreach ($cuacaHariIni as $slot) {
                if (!is_array($slot)) continue;
                $slotTime = $slot['local_datetime'] ?? '';
                $slotImg = !empty($slot['image']) ? str_replace(' ', '%20', $slot['image']) : null;
                $slotWaktu = 'WITA';
                try {
                    $slotWaktu = Carbon::parse($slotTime, 'Asia/Makassar')->format('H:i');
                } catch (\Throwable $e) {}

                $nextSlots[] = [
                    'time' => $slotWaktu,
                    'datetime' => $slotTime,
                    'temp' => (int) ($slot['t'] ?? $temp),
                    'desc' => $slot['weather_desc'] ?? 'Cerah Berawan',
                    'image' => $slotImg,
                    'icon' => $this->getWeatherIcon($slot['weather_desc'] ?? ''),
                    'humidity' => (int) ($slot['hu'] ?? $humidity),
                    'wind' => round((float) ($slot['ws'] ?? $windSpeed), 1),
                ];
            }
        }

        return [
            'success' => true,
            'source' => 'BMKG',
            'source_full' => 'Badan Meteorologi, Klimatologi, dan Geofisika',
            'source_url' => 'https://data.bmkg.go.id/prakiraan-cuaca',
            'adm4' => $adm4,
            'location' => [
                'desa' => $desa,
                'kecamatan' => $kecamatan,
                'kotkab' => $kotkab,
                'provinsi' => $provinsi,
                'display' => "{$desa}, {$kecamatan}",
                'full_display' => "{$desa}, Kec. {$kecamatan}, Kab. {$kotkab}",
                'lat' => $lokasiRaw['lat'] ?? -4.185373,
                'lon' => $lokasiRaw['lon'] ?? 119.64151,
                'timezone' => $timezone,
            ],
            'current' => [
                'temp' => $temp,
                'condition' => $weatherDesc,
                'condition_en' => $weatherDescEn,
                'humidity' => $humidity,
                'wind' => $windSpeed,
                'wind_direction' => $windDirection,
                'wind_dir_code' => $windDirRaw,
                'wind_deg' => $windDeg,
                'image_url' => $imageUrl,
                'icon' => $this->getWeatherIcon($weatherDesc),
                'local_datetime' => $localDatetime,
                'time_formatted' => $waktuFormatted,
                'updated_at' => now('Asia/Makassar')->translatedFormat('d M Y, H:i') . ' WITA',
            ],
            'hourly' => array_slice($nextSlots, 0, 6),
        ];
    }

    /**
     * Cari slot prakiraan yang paling dekat dengan waktu sekarang (WITA)
     */
    protected function findNearestSlot(array $slots): array
    {
        if (empty($slots)) {
            return [];
        }

        $nowTimestamp = now('Asia/Makassar')->timestamp;
        $closestSlot = $slots[0];
        $minDiff = PHP_INT_MAX;

        foreach ($slots as $slot) {
            if (!is_array($slot) || empty($slot['local_datetime'])) {
                continue;
            }

            try {
                $slotTimestamp = Carbon::parse($slot['local_datetime'], 'Asia/Makassar')->timestamp;
                $diff = abs($slotTimestamp - $nowTimestamp);
                if ($diff < $minDiff) {
                    $minDiff = $diff;
                    $closestSlot = $slot;
                }
            } catch (\Throwable $e) {
                // Abaikan jika parsing gagal
            }
        }

        return $closestSlot;
    }

    /**
     * Map deskripsi cuaca BMKG ke icon FontAwesome dan warna
     */
    public function getWeatherIcon(string $desc): string
    {
        $d = strtolower(trim($desc));

        if (str_contains($d, 'petir')) {
            return 'fa-cloud-bolt text-amber-400';
        }

        if (str_contains($d, 'lebat') || str_contains($d, 'sedang')) {
            return 'fa-cloud-showers-heavy text-cyan-400';
        }

        if (str_contains($d, 'hujan')) {
            return 'fa-cloud-rain text-cyan-300';
        }

        if (str_contains($d, 'kabut') || str_contains($d, 'kabur') || str_contains($d, 'asap')) {
            return 'fa-smog text-slate-300';
        }

        if (str_contains($d, 'cerah berawan')) {
            return 'fa-cloud-sun text-amber-300';
        }

        if (str_contains($d, 'berawan')) {
            return 'fa-cloud text-slate-200';
        }

        if (str_contains($d, 'cerah')) {
            return 'fa-sun text-amber-400';
        }

        return 'fa-cloud-sun text-amber-300';
    }

    /**
     * Terjemahkan kode arah mata angin ke Bahasa Indonesia
     */
    protected function translateWindDirection(string $code): string
    {
        $map = [
            'N' => 'Utara',
            'NNE' => 'Utara-Timur Laut',
            'NE' => 'Timur Laut',
            'ENE' => 'Timur-Timur Laut',
            'E' => 'Timur',
            'ESE' => 'Timur-Tenggara',
            'SE' => 'Tenggara',
            'SSE' => 'Selatan-Tenggara',
            'S' => 'Selatan',
            'SSW' => 'Selatan-Barat Daya',
            'SW' => 'Barat Daya',
            'WSW' => 'Barat-Barat Daya',
            'W' => 'Barat',
            'WNW' => 'Barat-Barat Laut',
            'NW' => 'Barat Laut',
            'NNW' => 'Utara-Barat Laut',
            'VARIABLE' => 'Berubah-ubah',
        ];

        return $map[strtoupper(trim($code))] ?? $code;
    }

    /**
     * Fallback data cuaca jika BMKG tidak dapat dijangkau
     */
    protected function getFallbackWeather(string $adm4): array
    {
        return [
            'success' => false,
            'source' => 'BMKG',
            'source_full' => 'Badan Meteorologi, Klimatologi, dan Geofisika',
            'source_url' => 'https://data.bmkg.go.id/prakiraan-cuaca',
            'adm4' => $adm4,
            'location' => [
                'desa' => 'Palanro',
                'kecamatan' => 'Mallusetasi',
                'kotkab' => 'Barru',
                'provinsi' => 'Sulawesi Selatan',
                'display' => 'Palanro, Mallusetasi',
                'full_display' => 'Palanro, Kec. Mallusetasi, Kab. Barru',
                'lat' => -4.185373,
                'lon' => 119.64151,
                'timezone' => 'Asia/Makassar',
            ],
            'current' => [
                'temp' => 29,
                'condition' => 'Cerah Berawan',
                'condition_en' => 'Partly Cloudy',
                'humidity' => 76,
                'wind' => 8.5,
                'wind_direction' => 'Barat Daya',
                'wind_dir_code' => 'SW',
                'wind_deg' => 220,
                'image_url' => 'https://api-apps.bmkg.go.id/storage/icon/cuaca/cerah%20berawan-am.svg',
                'icon' => 'fa-cloud-sun text-amber-300',
                'local_datetime' => now('Asia/Makassar')->format('Y-m-d H:i:s'),
                'time_formatted' => now('Asia/Makassar')->format('H:i') . ' WITA',
                'updated_at' => now('Asia/Makassar')->translatedFormat('d M Y, H:i') . ' WITA',
            ],
            'hourly' => [],
        ];
    }
}

