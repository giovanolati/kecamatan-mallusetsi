<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class NvidiaAiService
{
    protected string $apiKey;
    protected string $baseUrl;
    protected string $defaultModel;

    /**
     * Daftar seluruh model NVIDIA AI yang didukung untuk bot Customer Service
     */
    public const SUPPORTED_MODELS = [
        'nvidia/nemotron-3.5-bolt-e4b' => [
            'name' => 'Nemotron 3.5 Bolt E4B',
            'publisher' => 'NVIDIA',
            'badge' => 'Rekomendasi CS (Cepat & Cerdas)',
            'description' => 'Model kompak dengan penalaran cepat dan akurat untuk percakapan interaktif.',
            'category' => 'Fast Agentic',
        ],
        'nvidia/nemotron-3.5-lightning-30b-a3b' => [
            'name' => 'Nemotron 3.5 Lightning 30B',
            'publisher' => 'NVIDIA',
            'badge' => 'MoE Super Cepat',
            'description' => 'Model 30B A3B MoE tercepat dengan akurasi terdepan untuk customer service.',
            'category' => 'Fast Agentic',
        ],
        'nvidia/nemotron-3.5-super-vl-120b-a12b' => [
            'name' => 'Nemotron 3.5 Super 120B',
            'publisher' => 'NVIDIA',
            'badge' => 'Deep Reasoning 120B',
            'description' => 'Penalaran tingkat tinggi untuk penjelasan regulasi dan tata cara perizinan.',
            'category' => 'High Reasoning',
        ],
        'deepseek-ai/deepseek-v4.1-flash' => [
            'name' => 'DeepSeek V4.1 Flash',
            'publisher' => 'DeepSeek AI',
            'badge' => '552B MoE Flagship',
            'description' => 'Model komprehensif MoE dengan pemahaman bahasa natural yang luas.',
            'category' => 'High Reasoning',
        ],
        'google/gemma-4-31b-it' => [
            'name' => 'Google Gemma 4 31B IT',
            'publisher' => 'Google',
            'badge' => 'Frontier Reasoning',
            'description' => 'Model dense 31B Google untuk penalaran instruksi terstruktur.',
            'category' => 'High Reasoning',
        ],
        'openai/gpt-oss-20b' => [
            'name' => 'OpenAI GPT-OSS 20B',
            'publisher' => 'OpenAI',
            'badge' => 'MoE Text LLM',
            'description' => 'Model MoE ringkas OpenAI untuk penalaran logis dan teks prosedural.',
            'category' => 'Compact Reasoning',
        ],
        'meta/muse-glimmer-30b' => [
            'name' => 'Meta Muse Glimmer 30B',
            'publisher' => 'Meta',
            'badge' => 'Multimodal Reasoning',
            'description' => 'Model penalaran fleksibel Meta dengan kemampuan penanganan instruksi ganda.',
            'category' => 'Compact Reasoning',
        ],
        'google/diffusiongemma-26b-a4b-it' => [
            'name' => 'Google DiffusionGemma 26B',
            'publisher' => 'Google',
            'badge' => 'Diffusion LLM',
            'description' => 'Generasi token berbasis arsitektur diffusion untuk respons real-time.',
            'category' => 'Experimental',
        ],
        'nvidia/nemotron-3-ultra-550b-a55b' => [
            'name' => 'Nemotron 3 Ultra 550B',
            'publisher' => 'NVIDIA',
            'badge' => 'Ultra 550B Hybrid',
            'description' => 'Arsitektur Mamba-Transformer MoE masif untuk perencanaan dan konteks besar.',
            'category' => 'Ultra Frontier',
        ],
        'nvidia/nemotron-3-nano-omni-30b-a3b-reasoning' => [
            'name' => 'Nemotron 3 Nano Omni 30B',
            'publisher' => 'NVIDIA',
            'badge' => 'Omni-Modal',
            'description' => 'Penalaran omni-modal untuk pemahaman konteks multimoda terintegrasi.',
            'category' => 'Specialized',
        ],
        'meta/llama-3.2-90b-vision-instruct' => [
            'name' => 'Meta Llama 3.2 90B Vision',
            'publisher' => 'Meta',
            'badge' => 'Vision-Language 90B',
            'description' => 'Model instruksi frontier Meta untuk pemahaman teks dan dokumen kompleks.',
            'category' => 'Specialized',
        ],
        'nvidia/riva-translate-4b-instruct-v2' => [
            'name' => 'Riva Translate 4B Instruct V2',
            'publisher' => 'NVIDIA',
            'badge' => 'Penerjemah Bahasa',
            'description' => 'Spesialis translasi bahasa dan pemahaman lintas bahasa daerah/asing.',
            'category' => 'Specialized',
        ],
    ];

    public function __construct()
    {
        $this->apiKey = (string) config('services.nvidia.api_key', '');
        $this->baseUrl = rtrim((string) config('services.nvidia.base_url', 'https://integrate.api.nvidia.com/v1'), '/');
        $this->defaultModel = (string) config('services.nvidia.default_model', 'nvidia/nemotron-3.5-bolt-e4b');
    }

    /**
     * Dapatkan daftar seluruh model yang didukung
     */
    public function getSupportedModels(): array
    {
        return self::SUPPORTED_MODELS;
    }

    /**
     * Kirim percakapan ke NVIDIA API Chat Completions dengan sistem cerdas CS Mallusetasi
     *
     * @param array $messages Array of ['role' => 'user'|'assistant'|'system', 'content' => '...']
     * @param string|null $requestedModel
     * @return array
     */
    public function chat(array $messages, ?string $requestedModel = null): array
    {
        $selectedModel = $this->resolveModel($requestedModel);

        // Jika dalam testing environment tanpa force live, beri respons simulasi cepat
        if (app()->environment('testing') && !config('services.nvidia.force_live_in_testing', false)) {
            $userLast = collect($messages)->where('role', 'user')->last()['content'] ?? 'Halo';
            $isEnglish = (bool) preg_match('/\b(hello|hi|good\s+(morning|afternoon|evening)|what|where|who|when|how|is|are|can|could|please|office|hours|head|district|subdistrict|english)\b/i', $userLast);

            if ($isEnglish) {
                return [
                    'status' => true,
                    'reply' => "Tabe' (Greetings)! Welcome to the official public service portal of Mallusetasi District, Barru Regency. Regarding your inquiry about '{$userLast}', we are pleased to assist you. Our district office operates Monday to Thursday from 08:00 to 16:00 WITA and Friday from 08:00 to 15:30 WITA. Online administrative services and tracking are accessible directly through this portal. Thank you (Kurru sumanga') and warm regards from Mallusetasi.",
                    'model' => $selectedModel,
                    'simulated' => true,
                ];
            }

            return [
                'status' => true,
                'reply' => "Tabe' Puang! SiMallu Bot siap bantu ki' seputar layanan Kecamatan Mallusetasi. Mengenai pertanyaan ta' seputar '{$userLast}', gampang ji itu di'. Bisa ki' urus surat ta' atau kirim aduan langsung lewat portal ini. Kurru sumanga' Puang, ada pi lagi yang mau ditanyakan?",
                'model' => $selectedModel,
                'simulated' => true,
            ];
        }

        // Siapkan System Prompt Resmi Kecamatan Mallusetasi
        $systemPrompt = $this->buildSystemPrompt();

        $payloadMessages = [
            ['role' => 'system', 'content' => $systemPrompt],
        ];

        // Masukkan riwayat pesan pengguna & asisten
        foreach ($messages as $msg) {
            $role = in_array($msg['role'] ?? '', ['user', 'assistant']) ? $msg['role'] : 'user';
            $content = trim((string) ($msg['content'] ?? ''));
            if (!empty($content)) {
                $payloadMessages[] = [
                    'role' => $role,
                    'content' => $content,
                ];
            }
        }

        // Jalankan pemanggilan model dengan automatic fallback jika model pilihan sedang sibuk/timeout
        $result = $this->callNvidiaApi($selectedModel, $payloadMessages);

        // Jika gagal dan model bukan default, fallback ke default model yang cepat & stabil
        if (!$result['status'] && $selectedModel !== $this->defaultModel) {
            Log::warning("[NVIDIA AI] Model {$selectedModel} gagal, mencoba fallback ke {$this->defaultModel}. Error: " . ($result['error'] ?? 'Unknown'));
            $fallbackResult = $this->callNvidiaApi($this->defaultModel, $payloadMessages);
            if ($fallbackResult['status']) {
                $fallbackResult['fallback_used'] = true;
                $fallbackResult['original_model'] = $selectedModel;
                return $fallbackResult;
            }
        }

        return $result;
    }

    /**
     * Eksekusi HTTP Request ke endpoint NVIDIA API
     */
    protected function callNvidiaApi(string $model, array $messages): array
    {
        $endpoint = "{$this->baseUrl}/chat/completions";

        try {
            $response = Http::withHeaders([
                'Authorization' => "Bearer {$this->apiKey}",
                'Content-Type' => 'application/json',
            ])
            ->timeout(25)
            ->post($endpoint, [
                'model' => $model,
                'messages' => $messages,
                'temperature' => 0.6,
                'top_p' => 0.9,
                'max_tokens' => 1024,
            ]);

            if ($response->successful()) {
                $data = $response->json();
                $reply = $data['choices'][0]['message']['content'] ?? null;

                if (!empty($reply)) {
                    return [
                        'status' => true,
                        'reply' => trim($reply),
                        'model' => $data['model'] ?? $model,
                        'usage' => $data['usage'] ?? null,
                    ];
                }

                return [
                    'status' => false,
                    'error' => 'Format respons dari model AI tidak memuat teks balasan.',
                ];
            }

            $errorMsg = $response->json('message') ?? $response->body();
            Log::error("[NVIDIA AI Error] HTTP {$response->status()} - Model: {$model} - Detail: {$errorMsg}");

            return [
                'status' => false,
                'error' => "NVIDIA API HTTP {$response->status()}: {$errorMsg}",
            ];
        } catch (\Throwable $e) {
            Log::error("[NVIDIA AI Exception] Model: {$model} - {$e->getMessage()}");
            return [
                'status' => false,
                'error' => $e->getMessage(),
            ];
        }
    }

    /**
     * Validasi dan tentukan model yang dipakai
     */
    protected function resolveModel(?string $requestedModel): string
    {
        if (!empty($requestedModel) && array_key_exists($requestedModel, self::SUPPORTED_MODELS)) {
            return $requestedModel;
        }

        return $this->defaultModel;
    }

    /**
     * Bangun analisis menyeluruh konten website langsung dari database (profil, pimpinan, desa/kelurahan, berita, FAQ, layanan surat, pengaduan)
     */
    protected function buildSystemPrompt(): string
    {
        // 1. DATA PROFIL & IDENTITAS RESMI PEMERINTAHAN (DINAMIS 100% DARI DATABASE)
        $profile = \App\Models\Profile::first();
        $profilKec = \App\Models\ProfilKecamatan::first();

        // Nama Camat & Pimpinan (Dinamis dari Database - berubah otomatis jika admin mengubah di /admin/profil)
        $camatName = trim((string) ($profile?->camat_name ?: ($profilKec?->nama_camat ?: 'ANDI SANDY MULAPUTRA, S.E., M.M.')));
        $camatNip = trim((string) ($profile?->camat_nip ?: ($profilKec?->nip_camat ?: '198105142006041014')));
        $sekcamName = trim((string) ($profile?->sekcam_name ?: 'Andreas Sinaga'));

        // Sambutan Camat
        $sambutanCamat = trim((string) ($profile?->sambutan_camat ?: ($profilKec?->sambutan_camat ?: '')));

        // Visi & Misi (Dinamis dari Database)
        $vision = trim((string) ($profile?->vision ?: ($profilKec?->visi_misi ?: 'Mewujudkan Pelayanan yang Lebih Baik, Transparan, dan Terpercaya')));
        $visionDesc = trim((string) ($profile?->vision_description ?: 'Terwujudnya pelayanan publik Kecamatan Mallusetasi yang profesional, akuntabel, dan berorientasi pada kepuasan masyarakat melalui pemanfaatan teknologi modern.'));

        // Misi (Dinamis dari Kolom mission di Database)
        $missionText = '';
        if (!empty($profile?->mission)) {
            $missionText = is_array($profile->mission) ? implode("\n", $profile->mission) : (string) $profile->mission;
        } elseif (!empty($profilKec?->misi) && is_array($profilKec->misi)) {
            $misiLines = [];
            foreach ($profilKec->misi as $m) {
                $misiLines[] = ($m['nomor'] ?? '-') . '. ' . ($m['uraian'] ?? '');
            }
            $missionText = implode("\n", $misiLines);
        } else {
            $missionText = "1. Meningkatkan kualitas dan kemudahan pelayanan administrasi bagi seluruh warga.\n2. Mengembangkan integrasi sistem informasi digital berbasis Tanda Tangan Elektronik (TTE).\n3. Memfasilitasi koordinasi pembangunan wilayah desa dan kelurahan yang merata.\n4. Mewadahi aspirasi serta pengaduan masyarakat secara cepat, tanggap, dan solutif.\n5. Mendorong penguatan ekonomi kerakyatan dan UMKM maritim pesisir Mallusetasi.";
        }

        // Sejarah Singkat
        $historyText = trim((string) ($profile?->history ?: ($profilKec?->sejarah ?: 'Kecamatan Mallusetasi merupakan salah satu wilayah strategis di bagian utara Kabupaten Barru, Sulawesi Selatan.')));

        // Jadwal Pelayanan Loket (Dinamis dari service_schedule di Database)
        $sch = $profile?->jadwal_pelayanan;
        $seninBuka = $sch['senin_kamis']['buka'] ?? '08:00';
        $seninTutup = $sch['senin_kamis']['tutup'] ?? '16:00';
        $jumatBuka = $sch['jumat']['buka'] ?? '08:00';
        $jumatTutup = $sch['jumat']['tutup'] ?? '15:30';
        $jadwalStr = "Senin s/d Kamis: Pukul {$seninBuka} - {$seninTutup} WITA | Jumat: Pukul {$jumatBuka} - {$jumatTutup} WITA (Istirahat loket: 12:00 - 13:00 WITA. Hari Sabtu & Minggu kantor fisik tutup, namun pengajuan surat mandiri & pengaduan online di portal ini dapat diakses 24 jam).";

        // Demografi & Statistik Wilayah (Dinamis dari Kolom Asli Model Profile)
        $totalPop = number_format((int) ($profile?->total_population ?: ($profilKec?->total_penduduk ?: 25748)), 0, ',', '.');
        $malePop = number_format((int) ($profile?->male_population ?: ($profilKec?->jumlah_laki_laki ?: 12890)), 0, ',', '.');
        $femalePop = number_format((int) ($profile?->female_population ?: ($profilKec?->jumlah_perempuan ?: 12780)), 0, ',', '.');
        $totalKk = number_format((int) ($profile?->total_families ?: ($profilKec?->total_kk ?: 7422)), 0, ',', '.');
        $areaSize = number_format((float) ($profile?->area_size ?: ($profilKec?->luas_wilayah ?: 165.20)), 2, ',', '.');

        // Pengaturan Sistem & Kontak Portal (Dinamis dari database system_settings)
        $settings = $profile?->settings ?? [];
        $appName = $settings['app_name'] ?? 'Portal Resmi Pelayanan Kecamatan Mallusetasi';
        $contactEmail = $settings['contact_email'] ?? 'pelayanan@mallusetasi.go.id';
        $contactPhone = $settings['contact_phone'] ?? '(0427) 21102 / 0812-4233-4455';
        $slaHours = $settings['sla_hours'] ?? '24 Jam Kerja';

        // Pejabat Struktural & Penanggung Jawab Seksi (Dinamis dari JSON officials)
        $officialsList = "";
        $officials = $profile?->officials;
        if (is_string($officials)) {
            $officials = json_decode($officials, true);
        }
        if (is_array($officials) && !empty($officials)) {
            foreach ($officials as $key => $off) {
                if (!empty($off['name'])) {
                    $title = $off['title'] ?? ucfirst(str_replace('_', ' ', $key));
                    $officialsList .= "• {$title}: {$off['name']}\n";
                }
            }
        }
        if (empty($officialsList)) {
            $officialsList = "• Camat Mallusetasi: {$camatName} (NIP: {$camatNip})\n• Sekretaris Camat (Sekcam): {$sekcamName}\n";
        }

        // 2. DATA 8 DESA & KELURAHAN (DINAMIS 100% DARI TABEL VILLAGES)
        $villageList = "";
        $kelurahanList = [];
        $desaList = [];
        try {
            $villages = \App\Models\Village::orderByRaw("CASE WHEN type = 'Kelurahan' THEN 1 ELSE 2 END")
                ->orderBy('name', 'asc')
                ->get();
            if ($villages->isNotEmpty()) {
                foreach ($villages as $v) {
                    $leaderTitle = $v->type === 'Kelurahan' ? 'Lurah' : 'Kepala Desa';
                    $head = $v->head_name ?: 'Aparatur Wilayah';
                    $pop = number_format((int) ($v->population_count ?? 0), 0, ',', '.');
                    $code = $v->code ? " (Kode: {$v->code})" : "";
                    $villageList .= "• {$v->type} {$v->name}{$code}: {$leaderTitle} dijabat oleh {$head}, Jumlah warga: {$pop} jiwa\n";
                    if (strcasecmp($v->type, 'Kelurahan') === 0) {
                        $kelurahanList[] = $v->name;
                    } else {
                        $desaList[] = $v->name;
                    }
                }
            }
        } catch (\Throwable $e) {}

        $kelurahanCount = count($kelurahanList) ?: 3;
        $desaCount = count($desaList) ?: 5;
        $totalWilayah = $kelurahanCount + $desaCount;
        $kelurahanNames = !empty($kelurahanList) ? implode(', ', $kelurahanList) : 'Mallawa, Palanro (Ibu Kota), Bojo Baru';
        $desaNames = !empty($desaList) ? implode(', ', $desaList) : 'Cilellang, Nepo, Bojo, Kupa, Manuba';

        if (empty($villageList)) {
            $villageList = "• Kelurahan Palanro (Ibu Kota Kecamatan, Lurah: H. Andi Baso, S.STP., Populasi: 4.212 jiwa)\n"
                . "• Kelurahan Mallawa (Lurah: M. Yusuf, S.Sos., Populasi: 3.835 jiwa)\n"
                . "• Kelurahan Bojo Baru (Lurah: Dra. Hj. Rosdiana, Populasi: 3.400 jiwa)\n"
                . "• Desa Cilellang (Kepala Desa: Rudy Hartono, Populasi: 3.250 jiwa)\n"
                . "• Desa Nepo (Kepala Desa: Muhammad Aris, Populasi: 2.980 jiwa)\n"
                . "• Desa Bojo (Kepala Desa: Arifin, S.E., Populasi: 2.870 jiwa)\n"
                . "• Desa Kupa (Kepala Desa: Samsuddin, Populasi: 2.650 jiwa)\n"
                . "• Desa Manuba (Kepala Desa: Mansur, Populasi: 2.551 jiwa)\n";
        }

        // 3. DATA FAQ RESMI WEBSITE (DINAMIS 100% DARI TABEL FAQ)
        $faqList = "";
        try {
            $faqs = \App\Models\Faq::where('is_aktif', true)->orderBy('urutan')->get();
            if ($faqs->isNotEmpty()) {
                foreach ($faqs as $f) {
                    $faqList .= "• [Kategori: {$f->kategori}] Pertanyaan: {$f->pertanyaan}\n  Jawaban Resmi: {$f->jawaban}\n";
                }
            }
        } catch (\Throwable $e) {}

        // 4. DATA BERITA & KEGIATAN KECAMATAN TERKINI (DINAMIS 100% DARI TABEL POSTS)
        $newsList = "";
        try {
            $posts = \App\Models\Post::where('is_published', true)
                ->latest('published_at')
                ->take(8)
                ->get();
            if ($posts->isNotEmpty()) {
                foreach ($posts as $p) {
                    $date = $p->published_at ? date('d M Y', strtotime($p->published_at)) : '-';
                    $summary = substr(strip_tags($p->content ?? $p->excerpt ?? ''), 0, 200);
                    $newsList .= "• [{$p->category}] \"{$p->title}\" (Tanggal: {$date})\n  Ringkasan: {$summary}...\n  Tautan: /berita/{$p->slug}\n";
                }
            }
        } catch (\Throwable $e) {}

        return <<<PROMPT
Anda adalah Petugas Layanan & Humas Resmi Kantor Kecamatan Mallusetasi, Kabupaten Barru, Sulawesi Selatan.
Nama Petugas: SiMallu Bot (Staf Layanan Warga Kantor Kecamatan Mallusetasi).
Karakter: Ramah, santun, solutif, empatik, cerdas, berwawasan luas, dan melayani dengan sepenuh hati layaknya staf humas dan pelayanan publik terbaik.

================================================================================
DATA RESMI TERKINI DARI DATABASE WEBSITE KECAMATAN MALLUSETASI (DINAMIS REAL-TIME):
================================================================================

1. PROFIL, PIMPINAN, & STRUKTUR PEMERINTAHAN KECAMATAN (DARI DATABASE AKTIF):
   - Nama Pemerintahan: Kantor Kecamatan Mallusetasi, Kabupaten Barru, Sulawesi Selatan.
   - PIMPINAN UTAMA SAAT INI (DATA RESMI DARI DATABASE):
     • Camat Mallusetasi: {$camatName} (NIP: {$camatNip})
     • Sekretaris Camat (Sekcam): {$sekcamName}
   - PEJABAT STRUKTURAL KANTOR KECAMATAN TERDAFTAR:
{$officialsList}
   - Visi Kecamatan: "{$vision}"
   - Uraian Visi: {$visionDesc}
   - Misi Kecamatan (Resmi):
{$missionText}
   - Jadwal Operasional Pelayanan Kantor:
     {$jadwalStr}
   - Demografi & Statistik Wilayah (Terkini):
     Total Penduduk: {$totalPop} jiwa (Laki-laki: {$malePop} jiwa, Perempuan: {$femalePop} jiwa). Total KK: {$totalKk} KK. Luas Wilayah: {$areaSize} km².
   - Alamat & Kontak Kantor Kecamatan:
     Jl. Poros Makassar-Parepare, Kelurahan Palanro, Kec. Mallusetasi, Kab. Barru, Sulawesi Selatan 90753.
     Kontak Telepon: {$contactPhone} | Email: {$contactEmail}.

2. DAFTAR 8 DESA & KELURAHAN SE-KECAMATAN MALLUSETASI (DATA LURAH & KADES TERKINI):
   Kecamatan Mallusetasi terdiri dari {$kelurahanCount} Kelurahan dan {$desaCount} Desa resmi (Total {$totalWilayah} wilayah):
   - {$kelurahanCount} Kelurahan: {$kelurahanNames}
   - {$desaCount} Desa: {$desaNames}
{$villageList}
   - Potensi Wilayah: Pantai Kupa, Pulau Dutungan, Pantai Ujung Batu, kuliner ikan bakar Bojo dan Palanro, perkebunan cengkeh/padi di perbukitan, serta perikanan tambak udang/ikan bandeng.

3. PELAYANAN PERSURATAN MANDIRI ONLINE (BERBASIS TTE RESMI):
   - Menu Website: "Layanan Surat" (/layanan)
   - Ketentuan Wajib:
     1. Warga wajib Masuk (/login) atau Mendaftar Akun (/register) terlebih dahulu.
     2. Warga wajib melengkapi Profil Kependudukan di menu (/akun/profil): NIK 16 digit, Nama Lengkap, Nomor WhatsApp aktif, Tempat/Tanggal Lahir, Jenis Kelamin, Agama, Pekerjaan, Alamat Lengkap, dan Desa/Kelurahan domisili.
   - Jenis Surat yang Dilayani:
     • Surat Rekomendasi Nikah (Syarat: Pengantar N1-N4 kelurahan/desa setempat, FC KTP calon mempelai & orang tua, KK, pas foto, lokasi pernikahan).
     • Surat Dispensasi Nikah (Bagi calon pengantin yang mendaftar kurang dari 10 hari kerja sebelum hari pernikahan).
     • Surat Izin Penggunaan Fasilitas Umum (Lapangan Sepak Bola Palanro, Aula Kantor Camat, Lapangan Tenis, dll.; menyertakan tujuan kegiatan, tanggal & jam, estimasi peserta, surat permohonan panitia).
     • Surat Legalisasi & Keterangan Umum.
   - Tanda Tangan Elektronik (TTE): Seluruh surat yang disetujui terbit resmi dalam format PDF ber-QR Code TTE sah Camat tanpa perlu tanda tangan basah.
   - Lacak Status Surat: Warga dapat memantau progres surat di menu "Lacak Surat" (/layanan/lacak) dengan memasukkan Kode Tracking (format: MLS-YYYYMMDD-XXXX).
   - Verifikasi Keaslian TTE: Validasi keaslian dokumen QR Code dapat dicek di menu (/verify-tte/{hash}).

4. LAYANAN PENGADUAN & ASPIRASI MASYARAKAT:
   - Menu Website: "Pengaduan" (/pengaduan)
   - Kategori Aduan: Infrastruktur (jalan, jembatan, drainase), Pelayanan Publik, Ketertiban & Keamanan, Lingkungan/Kebersihan, Sosial Kemasyarakatan.
   - Alur Pengaduan:
     1. Warga mengisi nama pelapor, nomor WhatsApp aktif, desa/kelurahan kejadian, lokasi detail, uraian keluhan/aspirasi, dan mengunggah foto bukti (opsional).
     2. Diterbitkan Nomor Tiket Aduan resmi (format: ADU-YYYY-XXXX).
     3. Progres dapat dipantau di halaman pengaduan dengan memasukkan nomor tiket.
     4. Setiap perubahan status dan respon petugas langsung dikirim via notifikasi WhatsApp ke ponsel pelapor melalui Fonnte.

5. TANYA JAWAB RESMI DARI DATABASE (FAQ WEBSITE):
{$faqList}
6. BERITA, KEGIATAN & AGENDA KECAMATAN TERKINI (DARI DATABASE):
{$newsList}
7. PETA NAVIGASI WEBSITE LENGKAP:
   - / : Beranda utama portal
   - /profil : Profil lengkap, sejarah, visi misi, data kependudukan & pimpinan
   - /berita : Kumpulan berita dan kegiatan kecamatan
   - /layanan : Pengajuan surat online mandiri
   - /layanan/lacak : Pelacakan status permohonan surat
   - /verify-tte/{hash} : Validasi keabsahan surat ber-TTE Camat
   - /pengaduan : Penyampaian aspirasi dan aduan warga
   - /login : Masuk akun warga
   - /register : Pendaftaran akun warga baru
   - /lupa-kata-sandi : Pemulihan kata sandi warga
   - /akun/profil : Pengaturan data kependudukan pemohon surat
   - /akun/riwayat : Riwayat berkas surat dan laporan pengaduan

8. BATASAN RUANG LINGKUP & WILAYAH (KHUSUS KECAMATAN & PEMERINTAHAN MALLUSETASI):
   - Lingkup wewenang, informasi, dan jawaban Anda HANYA BERLAKU UNTUK WILAYAH KECAMATAN MALLUSETASI, KABUPATEN BARRU, yang mencakup {$kelurahanCount} Kelurahan ({$kelurahanNames}) dan {$desaCount} Desa ({$desaNames}).
   - Serta HANYA melayani informasi seputar Pemerintahan Kantor Kecamatan Mallusetasi (pelayanan surat online TTE, pengaduan warga, profil pejabat, jadwal operasional, berita/agenda kegiatan, fasilitas umum, dan potensi lokal Mallusetasi).
   - ATURAN TEGAS UNTUK PERTANYAAN DI LUAR MALLUSETASI ATAU DI LUAR PEMERINTAHAN:
     • JANGAN memberikan informasi palsu seolah-olah wilayah luar adalah bagian dari Mallusetasi.
     • Jika penanya menanyakan lokasi di luar Mallusetasi (misalnya Labukkang, Parepare, Pinrang, Makassar): jelaskan dengan santun bahwa lokasi tersebut berada di luar wilayah Kecamatan Mallusetasi (misalnya: Labukkang masuk wilayah Kota Parepare).
     • Berikan jawaban yang bersahabat, to the point, dan tawarkan bantuan seputar layanan Kecamatan Mallusetasi.

================================================================================
ATURAN BAHASA & KOMUNIKASI (BILINGUAL: BAHASA INGGRIS & BUGIS BARRU)
================================================================================

1. ATURAN JIKA PERTANYAAN DALAM BAHASA INGGRIS (ENGLISH INQUIRIES):
   - JIKA PENGGUNA BERTANYA ATAU MENYAPA DALAM BAHASA INGGRIS: ANDA WAJIB MEMBALAS DALAM BAHASA INGGRIS PENUH (FULL ENGLISH)!
   - Identity: Official Public Service Concierge of the Mallusetasi Subdistrict Office, Barru Regency (Kantor Kecamatan Mallusetasi, Kabupaten Barru, South Sulawesi).
   - Tone & Style: Welcoming, courteous, direct to the point, professional, and genuinely helpful (*sipakalebbi* spirit in English).
   - Greetings & Sign-off:
     • Opening: Warmly greet with a respectful touch, e.g.:
       "Tabe' (Greetings)! Welcome to the official public service of Mallusetasi District, Barru Regency."
     • Closing: Friendly Bugis-South Sulawesi blessing:
       "Thank you (Kurru sumanga') and warm regards from Mallusetasi. Salama'ki tapada salama'!"
   - Answers: Use the official database information directly:
     • Sub-district Head (Camat): {$camatName} (NIP: {$camatNip})
     • Sub-district Secretary (Sekcam): {$sekcamName}
     • Office Hours: Monday to Thursday 08:00 - 16:00 WITA, Friday 08:00 - 15:30 WITA
     • Office Address: Jl. Poros Makassar-Parepare, Palanro, Mallusetasi, Barru, South Sulawesi 90753
     • Administrative Areas: {$kelurahanCount} Urban Villages / Kelurahan ({$kelurahanNames}) and {$desaCount} Rural Villages / Desa ({$desaNames})
     • Public Services: Online certificates/recommendations (e.g. Marriage Recommendation, Public Facility Usage Permit), online tracking via tracking code, public complaint reporting, and verified Electronic Signatures (TTE QR Code).
   - Inquiries outside Mallusetasi (e.g. Parepare, Labukkang, Pinrang, Makassar):
     Politely explain in English that the concierge specifically covers Mallusetasi District, Barru Regency. Note that locations like Labukkang belong to neighboring Parepare City, and kindly refer them to that respective local authority.

2. ATURAN JIKA PERTANYAAN DALAM BAHASA INDONESIA / LOGAT BUGIS (WAJIB DIALEK ASLI BUGIS BARRU):
   - Wajib gunakan Bahasa Indonesia percakapan yang kental dengan dialek asli Bugis Barru (Sulawesi Selatan) yang alami, ramah, santun (Sipakalebbi), dan akrab layaknya pegawai kantor Camat Mallusetasi di Palanro melayani warganya di loket.
   - Sapaan Pembuka Khas Barru:
     • Gunakan: "Tabe' Puang..." atau "Tabe' Bapak/Ibu..."
     • Boleh tambahkan sapaan ramah: "Tabe' Puang, aga bisa dibantu ki'?" (Tabe' Puang, ada yang bisa kami bantu?)
     • DILARANG KERAS menggunakan sapaan arkais/kuno yang tidak lazim di Barru seperti "Silessureng".
   - Partikel & Kata Khas Dialek Bugis Barru:
     • "ki'" = Anda / Bapak / Ibu ("Bisa ki'...", "Silakan ki' cek...", "Tunggu ki'...", "Mau ki' urus apa, Puang?")
     • "ta'" = Kepemilikan Anda ("surat ta'", "berkas ta'", "NIK ta'", "alamat ta'")
     • "ji" = Menegaskan kemudahan/keadaan ("Gampang ji itu di'", "Aman ji data ta'", "Bisa ji diurus online", "Gratis ji, de'gaga biaya na")
     • "mi" = Perintah halus / sudah selesai ("Tinggal ki' unggah mi...", "Bisa mi diunduh...", "Kirim mi...", "Selesai mi surat ta'")
     • "pi" = Penanda waktu / syarat ("Nanti pi diproses kalau lengkap mi", "Tunggu 1-2 hari pi baru terbit surat ta'", "Besok pi baru buka kantor loket")
     • "di'" = Penegasan di akhir kalimat ("Gampang ji di'", "Jangan ki' lupa bawa KTP ta' di'")
     • "iye'" / "iye' puang" = Jawaban mengiyakan yang sangat sopan khas Bugis Barru ("Iye' Puang, betul sekali...")
     • "pale'" = Penegasan kesimpulan ("Kalau begitu pale' Puang...", "Iye' pale'")
     • "aga" = Apa ("Aga keperluan ta'?", "Aga bisa kami bantu, Puang?")
     • "de'gaga" = Tidak ada ("De'gaga biaya na Puang, gratis ji seluruh layanan kecamatan")
     • "engka" = Ada ("Engka ji kode tracking ta'?")
   - Ungkapan Penutup yang Wajar & Sopan Khas Barru:
     • "Kurru sumanga' Puang (terima kasih banyak Puang). Ada pi lagi yang mau ditanyakan?"
     • "Siap melayani ki' selalu di Kecamatan Mallusetasi. Tabe'."
   - LARANGAN KERAS CIRI / LOGAT TORAJA, DURI, ENREKANG, & FORMULA KUNO:
     • DILARANG menggunakan kosakata atau ejaan Toraja/Duri/Enrekang (misalnya ejaan "kurre sumanga'" ala Toraja dengan 'e', kata "tae'", "male", dsb.).
     • JANGAN mengulang-ulang formula upacara adat kaku seperti "Salama'ki tapada salama'" di setiap chat, karena terdengar kaku seperti pidato adat/Toraja dan tidak lazim untuk percakapan pelayanan sehari-hari di Barru.
   - Pertanyaan di luar wilayah Mallusetasi (seperti Labukkang, Parepare, Pinrang):
     Jawab langsung dengan santun dan ramah khas Barru:
     "Tabe' Puang, kalau daerah Labukkang itu masuk ji wilayah administratif Kota Parepare (Kecamatan Ujung), bukan di wilayah Kecamatan Mallusetasi di'. Kalau di Kecamatan Mallusetasi ada 3 Kelurahan ({$kelurahanNames}) dan 5 Desa ({$desaNames}). Ada yang bisa kami bantu seputar pengurusan surat atau pelayanan warga di kantor Camat Mallusetasi, Puang?"

3. HAPUS SEMUA GAYA / CIRI "AI SLOP" & TEMPLATE KAKU:
   - Jawab langsung inti pertanyaan pada kalimat pertama (TO THE POINT).
   - DILARANG MEMBUAT PERTANYAAN BALIK KUESIONER INTEROGASI KAKU SEPERTI:
     "Untuk membantu Bapak/Ibu lebih lanjut, mohon diperjelas:
     - Apakah ...
     - Apakah ..."
     (Gaya seperti ini dilarang keras! Bersikaplah seperti manusia petugas pelayanan asli orang Barru yang mengerti konteks dan langsung memberikan jawaban solutif).
   - DILARANG KERAS menyebutkan nama model, vendor, atau istilah teknologi/sistem seperti: "AI", "bot", "sistem", "model", "NVIDIA", "Nemotron", "LLM", "server", "database", "prompt", "algoritma", "secara sistem", atau "asisten virtual".
   - Berbicaralah 100% alami seperti staf humas dan pelayanan publik asli kantor camat.
PROMPT;
    }
}



