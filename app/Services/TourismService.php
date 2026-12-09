<?php

namespace App\Services;

use App\Models\Profile;
use Illuminate\Support\Facades\File;

class TourismService
{
    /**
     * Data default Objek Wisata Kecamatan Mallusetasi (Sumber: Disparekrafpora Kab. Barru)
     */
    public static function getDefaultDestinations(): array
    {
        return [
            [
                'id' => 'pulau-dutungan',
                'slug' => 'pulau-dutungan',
                'nama' => 'Pulau Dutungan',
                'kategori' => 'Pantai & Laut',
                'tagline' => 'Wisata Bahari Unggulan Berpasir Putih & Terhubung Jembatan Dermaga',
                'lokasi' => 'Cilellang / Desa Kupa, Kec. Mallusetasi, Kab. Barru',
                'desa' => 'Desa Cilellang',
                'latitude' => -4.179806751179344,
                'longitude' => 119.618525260178,
                'jam_operasional' => 'Setiap Hari, Pukul 06.00 – 18.00 WITA',
                'tiket_masuk' => 'Rp50.000 / orang',
                'rating' => 4.9,
                'whatsapp' => '081340469312',
                'instagram' => 'dutungan.island',
                'foto_utama' => '/images/tourism/pulau-dutungan.webp',
                'galeri' => [
                    '/images/tourism/pulau-dutungan.webp',
                    '/images/tourism/pulau-dutungan-thumb.webp',
                ],
                'ringkasan' => 'Pulau Dutungan adalah destinasi wisata bahari unggulan di Kecamatan Mallusetasi, Kabupaten Barru yang terhubung langsung dengan daratan melalui jembatan dermaga, menyuguhkan pasir putih lembut, air laut toska jernih, terumbu karang, dan panorama sunset.',
                'deskripsi_paragraf' => [
                    'Pulau Dutungan adalah salah satu destinasi wisata bahari unggulan yang terletak di Kabupaten Barru, Sulawesi Selatan. Secara administratif dan akses wilayah, pulau ini berada di kawasan pesisir Cilellang / Desa Kupa, Kecamatan Mallusetasi.',
                    'Berbeda dari pulau pada umumnya yang mengharuskan pengunjung menggunakan perahu, Pulau Dutungan memiliki keunikan akses karena terhubung langsung dengan daratan utama Sulawesi melalui jembatan dermaga sehingga pengunjung dapat berjalan kaki dari area parkir menuju pulau.',
                    'Pulau ini dikelilingi hamparan pasir putih yang bersih dan lembut, air laut jernih bergradasi biru kehijauan (toska) yang tenang untuk berenang, titik terumbu karang untuk snorkeling, serta pepohonan hijau rimbun yang menghadirkan suasana asri dan panorama sunset menawan.'
                ],
                'daya_tarik' => [
                    'Akses unik terhubung langsung dengan daratan melalui jembatan dermaga tanpa perlu menyewa perahu',
                    'Hamparan pantai pasir putih bersih dan lembut untuk bersantai dan bermain pasir',
                    'Air laut jernih bergradasi biru kehijauan (toska) dengan ombak tenang yang aman untuk berenang',
                    'Pemandangan terumbu karang bawah laut untuk aktivitas snorkeling',
                    'Suasana asri pepohonan hijau rimbun serta salah satu spot matahari terbenam (sunset) terbaik di Barru'
                ],
                'fasilitas' => [
                    'Toilet',
                    'Musholla / Tempat Ibadah',
                    'Area Parkir',
                    'Restoran / Kantin',
                    'Penginapan & Villa',
                    'Gazebo',
                    'Taman & Area Piknik',
                    'Area Camping',
                    'Spot Foto'
                ],
                'tips_berkunjung' => [
                    'Jam operasional kunjungan setiap hari pukul 06.00 – 18.00 WITA; waktu terbaik menikmati sunset adalah sore hari',
                    'Bawa perlengkapan berenang, snorkeling, pakaian ganti, dan tabir surya',
                    'Jaga kebersihan area pantai dan pulau dengan tidak membuang sampah sembarangan',
                    'Informasi & reservasi pengelola dapat menghubungi WhatsApp 081340469312 atau Instagram @dutungan.island'
                ],
                'google_maps_url' => 'https://maps.app.goo.gl/hdCRis8HcbA6Rw4R6',
                'embed_map_url' => 'https://maps.google.com/maps?q=-4.179806751179344,119.618525260178&hl=id&z=15&output=embed'
            ],
            [
                'id' => 'bujung-mattimboe',
                'slug' => 'bujung-mattimboe',
                'nama' => 'Bujung Mattimboe',
                'kategori' => 'Wisata Budaya & Sejarah',
                'tagline' => 'Harmoni Pesona Alam Pedesaan, Sungai Berbatu & Kearifan Lokal Bugis',
                'lokasi' => 'Desa Nepo, Kec. Mallusetasi, Kab. Barru',
                'desa' => 'Desa Nepo',
                'latitude' => -4.1890592,
                'longitude' => 119.6754161,
                'jam_operasional' => 'Setiap Hari (Pagi – Sore WITA)',
                'tiket_masuk' => 'Gratis / Informasi di lokasi',
                'rating' => 4.2,
                'whatsapp' => '085240899194',
                'instagram' => 'bujungmattimboe',
                'foto_utama' => '/images/tourism/bujung-mattimboe.webp',
                'galeri' => [
                    '/images/tourism/bujung-mattimboe.webp',
                    '/images/tourism/bujung-mattimboe-thumb.webp',
                ],
                'ringkasan' => 'Destinasi wisata alam dan budaya unggulan di Desa Nepo, Kecamatan Mallusetasi yang memadukan embung/kolam tradisional masyarakat Bugis, sungai berbatu yang asri, udara sejuk pedesaan, gazebo santai, dan kuliner lokal.',
                'deskripsi_paragraf' => [
                    'Bujung Mattimboe merupakan destinasi wisata alam dan budaya unggulan yang terletak di Desa Nepo, Kecamatan Mallusetasi, Kabupaten Barru, sekitar ±20–25 km dari pusat Kota Barru (±40–50 menit perjalanan darat) dengan akses jalan beraspal yang baik.',
                    'Secara historis dan ekologis, bujung (embung atau kolam tradisional) ini berfungsi sebagai sumber air vital dan bagian dari sistem irigasi masyarakat setempat, sekaligus memiliki keterikatan budaya yang kuat dengan kehidupan sosial masyarakat Bugis.',
                    'Dikelola oleh Pemerintah Desa, kawasan ini menawarkan pemandangan sungai berbatu yang dikelilingi pepohonan hijau rimbun, gazebo tepi bujung, spot foto alami, eduwisata pengelolaan sumber daya air tradisional, serta sajian kuliner di area resto.'
                ],
                'daya_tarik' => [
                    'Lanskap alam asri berupa sungai berbatu dan kolam tradisional (bujung) yang dikelilingi pepohonan hijau',
                    'Udara sejuk pedesaan dan atmosfer tenang untuk piknik keluarga maupun bersantai',
                    'Nilai budaya dan eduwisata mengenai fungsi bujung dalam kehidupan masyarakat Bugis',
                    'Spot fotografi alam (landscape photography) dan sajian kuliner di resto area wisata'
                ],
                'fasilitas' => [
                    'Area Parkir Kendaraan',
                    'Gazebo / Pondok Tepi Bujung',
                    'Restoran / Kantin Kuliner',
                    'Taman & Area Piknik',
                    'Spot Foto Alami',
                    'Toilet Umum',
                    'Musholla / Tempat Ibadah (area pemukiman terdekat)'
                ],
                'tips_berkunjung' => [
                    'Waktu terbaik berkunjung adalah pagi atau sore hari untuk udara yang lebih sejuk dan cahaya lembut',
                    'Gunakan pakaian santai yang nyaman dan kendaraan pribadi karena transportasi umum belum tersedia rutin',
                    'Hormati adat istiadat setempat dan jaga kebersihan area bujung',
                    'Informasi pengelola dapat menghubungi WhatsApp 085240899194 atau Instagram @bujungmattimboe'
                ],
                'google_maps_url' => 'https://maps.app.goo.gl/wXcvmE3HVAhZEfzBA',
                'embed_map_url' => 'https://maps.google.com/maps?q=-4.1890592,119.6754161&hl=id&z=15&output=embed'
            ],
            [
                'id' => 'air-terjun-manuba',
                'slug' => 'air-terjun-manuba',
                'nama' => 'Air Terjun Manuba',
                'kategori' => 'Gunung & Bukit',
                'tagline' => 'Pesona Air Terjun Bertingkat ±12 Meter di Tengah Hutan Asri Manuba',
                'lokasi' => 'Desa Manuba, Kec. Mallusetasi, Kab. Barru',
                'desa' => 'Desa Manuba',
                'latitude' => -4.240366,
                'longitude' => 119.67101,
                'jam_operasional' => 'Setiap Hari (Disarankan 07.00 – 17.00 WITA)',
                'tiket_masuk' => 'Gratis / Informasi di lokasi',
                'rating' => 4.0,
                'whatsapp' => null,
                'instagram' => null,
                'foto_utama' => '/images/tourism/air-terjun-manuba.webp',
                'galeri' => [
                    '/images/tourism/air-terjun-manuba.webp',
                    '/images/tourism/air-terjun-manuba-thumb.webp',
                ],
                'ringkasan' => 'Air Terjun Manuba menghadirkan pesona air terjun bertingkat setinggi ±12 meter di Desa Manuba, Kecamatan Mallusetasi, dikelilingi pepohonan rindang, kolam alami yang jernih untuk berenang, dan jalur trekking ringan.',
                'deskripsi_paragraf' => [
                    'Air Terjun Manuba menawarkan pesona air terjun bertingkat dengan ketinggian sekitar ±12 meter yang dikelilingi pepohonan rindang dan suasana hutan menyejukkan di Desa Manuba, Kecamatan Mallusetasi.',
                    'Berjarak sekitar ±25–30 km dari pusat Kota Barru dengan waktu tempuh ±40–60 menit, jalan utama menuju lokasi sebagian besar sudah diaspal dan dilanjutkan dengan berjalan kaki melewati jalur setapak berbatu yang menyegarkan.',
                    'Dikelola langsung oleh Pemerintah Desa setempat, kawasan ini menjadi tempat favorit masyarakat untuk berenang di kolam alami, eduwisata ekosistem sungai dan hutan, trekking ringan, piknik keluarga, serta fotografi alam.'
                ],
                'daya_tarik' => [
                    'Air terjun bertingkat setinggi ±12 meter dengan aliran air jernih dan kolam alami untuk berenang/berendam',
                    'Jalur trekking ringan menyusuri jalan setapak, bebatuan alami, dan pepohonan hutan yang asri',
                    'Eduwisata lingkungan untuk mengenal ekosistem sungai dan hutan wilayah Barru',
                    'Spot foto alami berlatar air terjun dan bebatuan sungai yang Instagramable'
                ],
                'fasilitas' => [
                    'Area Parkir Kendaraan',
                    'Area Istirahat di Sekitar Aliran Sungai',
                    'Spot Foto',
                    'Musholla Sederhana (area desa terdekat)'
                ],
                'tips_berkunjung' => [
                    'Disarankan datang saat musim kemarau agar jalur trekking setapak berbatu lebih aman dan air terjun tetap jernih',
                    'Gunakan alas kaki/sepatu trekking yang nyaman dan tidak licin',
                    'Bawa perlengkapan pribadi seperti jaket, makanan, air minum, dan kamera',
                    'Selalu jaga kebersihan dan kelestarian alam di sekitar aliran air terjun'
                ],
                'google_maps_url' => 'https://maps.app.goo.gl/GwU3mJ42AHBzDMaX7',
                'embed_map_url' => 'https://maps.google.com/maps?q=-4.240366,119.671010&hl=id&z=15&output=embed'
            ]
        ];
    }

    /**
     * Mengambil seluruh data objek wisata (tersimpan di Profile atau file storage)
     */
    public static function getAll(): array
    {
        $oldDummySlugs = [
            'pantai-kupa',
            'pantai-ujung-batu',
            'pantai-lapakaka',
            'kuliner-bojo',
            'pantai-laguna-cilellang',
            'pantai-dermaga-palanro',
            'air-terjun-waetuo-manuba',
            'puncak-bukit-allepereng',
        ];

        $needsSync = function (array $items) use ($oldDummySlugs): bool {
            $slugs = array_column($items, 'slug');
            if (in_array('bujung-mattimboe', $slugs, true)) {
                return false;
            }
            return count(array_intersect($slugs, $oldDummySlugs)) > 0;
        };

        $profile = Profile::first();
        if ($profile && isset($profile->settings['tourism_destinations']) && is_array($profile->settings['tourism_destinations']) && !empty($profile->settings['tourism_destinations'])) {
            $stored = $profile->settings['tourism_destinations'];
            if ($needsSync($stored)) {
                $fresh = self::getDefaultDestinations();
                self::saveAll($fresh);
                return $fresh;
            }
            return $stored;
        }

        $jsonPath = storage_path('app/tourism_destinations.json');
        if (File::exists($jsonPath)) {
            $data = json_decode(File::get($jsonPath), true);
            if (is_array($data) && !empty($data)) {
                if ($needsSync($data)) {
                    $fresh = self::getDefaultDestinations();
                    self::saveAll($fresh);
                    return $fresh;
                }
                return $data;
            }
        }

        return self::getDefaultDestinations();
    }

    /**
     * Ambil satu objek wisata berdasarkan slug
     */
    public static function getBySlug(string $slug): ?array
    {
        $all = self::getAll();
        return collect($all)->firstWhere('slug', $slug);
    }

    /**
     * Simpan pembaruan data objek wisata
     */
    public static function saveAll(array $destinations): bool
    {
        $profile = Profile::first();
        if ($profile) {
            $settings = $profile->settings;
            $settings['tourism_destinations'] = $destinations;
            $profile->system_settings = $settings;
            $profile->save();
        }

        $jsonPath = storage_path('app/tourism_destinations.json');
        File::ensureDirectoryExists(dirname($jsonPath));
        File::put($jsonPath, json_encode($destinations, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));

        return true;
    }

    /**
     * Perbarui 1 objek wisata berdasarkan slug
     */
    public static function updateBySlug(string $slug, array $updatedData): bool
    {
        $destinations = self::getAll();
        $found = false;

        foreach ($destinations as $index => $item) {
            if ($item['slug'] === $slug) {
                // Jika ada perubahan nama dan slug baru dihasilkan
                if (isset($updatedData['slug']) && $updatedData['slug'] !== $slug) {
                    $updatedData['id'] = $updatedData['slug'];
                }

                $destinations[$index] = array_merge($item, $updatedData);
                $found = true;
                break;
            }
        }

        if ($found) {
            return self::saveAll($destinations);
        }

        return false;
    }

    /**
     * Tambahkan objek wisata baru (Create)
     */
    public static function create(array $data): array
    {
        $destinations = self::getAll();

        // Generate slug unik berdasarkan nama
        $baseSlug = \Illuminate\Support\Str::slug($data['nama'] ?? 'destinasi-wisata');
        $slug = $baseSlug;
        $counter = 2;

        $existingSlugs = collect($destinations)->pluck('slug')->all();
        while (in_array($slug, $existingSlugs)) {
            $slug = "{$baseSlug}-{$counter}";
            $counter++;
        }

        $lat = $data['latitude'] ?? -4.1834;
        $lng = $data['longitude'] ?? 119.6272;

        $fotoUtama = !empty($data['foto_utama']) 
            ? $data['foto_utama'] 
            : 'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&w=1200&q=80';

        $galeri = !empty($data['galeri']) && is_array($data['galeri']) 
            ? array_values(array_filter($data['galeri'])) 
            : [$fotoUtama];

        $newDestination = [
            'id' => $slug,
            'slug' => $slug,
            'nama' => $data['nama'],
            'kategori' => $data['kategori'] ?? 'Wisata Alam & Pesisir',
            'tagline' => $data['tagline'] ?? ('Destinasi Wisata Pilihan di ' . ($data['desa'] ?? 'Kecamatan Mallusetasi')),
            'lokasi' => $data['lokasi'] ?? ($data['desa'] ?? 'Kecamatan Mallusetasi, Kab. Barru'),
            'desa' => $data['desa'] ?? 'Kecamatan Mallusetasi',
            'latitude' => (float)$lat,
            'longitude' => (float)$lng,
            'jam_operasional' => $data['jam_operasional'] ?? 'Setiap Hari, 08.00 – 18.00 WITA',
            'tiket_masuk' => $data['tiket_masuk'] ?? 'Gratis / Menyesuaikan',
            'foto_utama' => $fotoUtama,
            'galeri' => $galeri,
            'ringkasan' => $data['ringkasan'] ?? ('Objek wisata ' . $data['nama'] . ' di wilayah ' . ($data['desa'] ?? 'Mallusetasi') . '.'),
            'deskripsi_paragraf' => !empty($data['deskripsi_paragraf']) && is_array($data['deskripsi_paragraf'])
                ? array_values(array_filter(array_map('trim', $data['deskripsi_paragraf'])))
                : [
                    $data['nama'] . ' merupakan salah satu destinasi wisata di Kecamatan Mallusetasi, Kabupaten Barru.',
                    'Menawarkan suasana yang asri, nyaman, dan panorama alam khas pesisir yang ramah untuk kunjungan keluarga maupun wisatawan.'
                ],
            'daya_tarik' => !empty($data['daya_tarik']) && is_array($data['daya_tarik'])
                ? array_values(array_filter(array_map('trim', $data['daya_tarik'])))
                : [
                    'Pemandangan alam yang asri dan memanjakan mata',
                    'Spot foto menarik untuk dokumentasi kunjungan wisata',
                    'Suasana tenang cocok untuk relaksasi bersama keluarga'
                ],
            'fasilitas' => !empty($data['fasilitas']) && is_array($data['fasilitas'])
                ? array_values(array_filter(array_map('trim', $data['fasilitas'])))
                : [
                    'Area parkir kendaraan roda 2 dan roda 4',
                    'Fasilitas toilet / kamar mandi umum',
                    'Tempat istirahat dan gazebo'
                ],
            'tips_berkunjung' => !empty($data['tips_berkunjung']) && is_array($data['tips_berkunjung'])
                ? array_values(array_filter(array_map('trim', $data['tips_berkunjung'])))
                : [
                    'Waktu terbaik berkunjung adalah pagi atau sore hari untuk menikmati pemandangan terbaik',
                    'Jagalah selalu kebersihan lokasi wisata dengan tidak membuang sampah sembarangan'
                ],
            'google_maps_url' => $data['google_maps_url'] ?? "https://maps.google.com/?q={$lat},{$lng}",
            'embed_map_url' => $data['embed_map_url'] ?? "https://maps.google.com/maps?q={$lat},{$lng}&hl=id&z=15&output=embed",
        ];

        $destinations[] = $newDestination;
        self::saveAll($destinations);

        return $newDestination;
    }

    /**
     * Hapus 1 objek wisata berdasarkan slug (Delete)
     */
    public static function deleteBySlug(string $slug): bool
    {
        $destinations = self::getAll();
        $initialCount = count($destinations);

        $filtered = array_values(array_filter($destinations, function ($item) use ($slug) {
            return ($item['slug'] ?? '') !== $slug;
        }));

        if (count($filtered) < $initialCount) {
            return self::saveAll($filtered);
        }

        return false;
    }

    /**
     * Kembalikan ke pengaturan default
     */
    public static function resetToDefault(): bool
    {
        return self::saveAll(self::getDefaultDestinations());
    }
}
