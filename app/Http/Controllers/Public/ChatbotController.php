<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Services\NvidiaAiService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ChatbotController extends Controller
{
    protected NvidiaAiService $aiService;

    public function __construct(NvidiaAiService $aiService)
    {
        $this->aiService = $aiService;
    }

    /**
     * Dapatkan daftar seluruh model NVIDIA AI yang didukung untuk selector di widget
     */
    public function models(): JsonResponse
    {
        return response()->json([
            'status' => true,
            'models' => $this->aiService->getSupportedModels(),
            'default' => config('services.nvidia.default_model', 'nvidia/nemotron-3.5-bolt-e4b'),
        ]);
    }

    /**
     * Kirim percakapan ke bot Customer Service NVIDIA AI
     */
    public function chat(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'messages' => ['required', 'array', 'min:1'],
            'messages.*.role' => ['required', 'string', 'in:user,assistant,system'],
            'messages.*.content' => ['required', 'string', 'max:4000'],
            'model' => ['nullable', 'string', 'max:150'],
        ]);

        $requestedModel = $validated['model'] ?? null;
        $result = $this->aiService->chat($validated['messages'], $requestedModel);

        if (! $result['status']) {
            \Illuminate\Support\Facades\Log::warning('[Chatbot AI Error] ' . ($result['error'] ?? 'Service unavailable'));
            return response()->json([
                'status' => false,
                'message' => 'Mohon maaf, layanan sedang ramai atau terjadi gangguan koneksi. Silakan coba beberapa saat lagi atau hubungi kontak kantor kecamatan.',
            ], 503);
        }

        $allModels = $this->aiService->getSupportedModels();
        $usedModel = $result['model'] ?? $requestedModel;
        $modelMeta = $allModels[$usedModel] ?? [
            'name' => $usedModel,
            'badge' => 'NVIDIA AI',
        ];

        // Deteksi aksi navigasi otomatis berdasarkan konteks pesan warga
        $lastUserMsg = collect($validated['messages'])->where('role', 'user')->last()['content'] ?? '';
        $action = $this->detectAction($lastUserMsg, $result['reply'] ?? '');

        return response()->json([
            'status' => true,
            'reply' => $result['reply'],
            'action' => $action,
            'model' => $usedModel,
            'model_info' => $modelMeta,
            'fallback_used' => $result['fallback_used'] ?? false,
        ]);
    }

    /**
     * Analisis intent pengguna untuk menawarkan tombol aksi navigasi cepat atau auto-redirect ke halaman terkait
     */
    protected function detectAction(string $userPrompt, string $botReply): ?array
    {
        $promptLower = strtolower($userPrompt);
        $replyLower = strtolower($botReply);
        $combined = $promptLower . ' ' . $replyLower;

        // Cek apakah warga meminta diantarkan / diarahkan / dibuka halamannya langsung
        $explicitRedirect = (bool) preg_match('/\b(buka|bukakan|antar|antarkan|arahkan|bawa|ke halaman|tampilkan|pergi ke|tuju|open|navigate|redirect|go to)\b/i', $userPrompt);

        // 1. Permohonan Surat Online
        if (preg_match('/\b(surat|rekomendasi\s*nikah|dispensasi|fasilitas|permohonan|pengajuan|urus\s*surat|buat\s*surat)\b/i', $promptLower) && !preg_match('/\b(lacak|status|tracking)\b/i', $promptLower)) {
            return [
                'type' => 'navigate',
                'url' => route('services.index'),
                'label' => 'Buka Layanan Surat Mandiri',
                'icon' => 'fa-solid fa-file-signature',
                'auto_redirect' => $explicitRedirect,
                'description' => 'Ajukan rekomendasi nikah, dispensasi, dan perizinan fasilitas umum secara online.'
            ];
        }

        // 2. Lacak Status Permohonan Surat
        if (preg_match('/\b(lacak|tracking|status\s*surat|cek\s*surat|kode\s*tracking|track)\b/i', $combined)) {
            return [
                'type' => 'navigate',
                'url' => route('services.track'),
                'label' => 'Lacak Status Surat',
                'icon' => 'fa-solid fa-magnifying-glass',
                'auto_redirect' => $explicitRedirect,
                'description' => 'Cek progres pengerjaan berkas surat menggunakan kode tracking resmi MLS.'
            ];
        }

        // 3. Layanan Pengaduan & Aspirasi Warga
        if (preg_match('/\b(aduan|pengaduan|keluhan|aspirasi|lapor|laporkan|jalan\s*rusak|lampu\s*mati|sampah)\b/i', $combined)) {
            return [
                'type' => 'navigate',
                'url' => route('complaints.index'),
                'label' => 'Buka Layanan Pengaduan',
                'icon' => 'fa-solid fa-bullhorn',
                'auto_redirect' => $explicitRedirect,
                'description' => 'Sampaikan keluhan dan laporan warga seputar fasilitas umum & pelayanan.'
            ];
        }

        // 4. Profil & Data Wilayah Kecamatan
        if (preg_match('/\b(profil|sejarah|visi|misi|demografi|tentang\s*mallusetasi|data\s*wilayah|struktur|camat)\b/i', $promptLower)) {
            return [
                'type' => 'navigate',
                'url' => route('profile.index'),
                'label' => 'Lihat Profil Kecamatan',
                'icon' => 'fa-solid fa-building-columns',
                'auto_redirect' => $explicitRedirect,
                'description' => 'Profil lengkap, pimpinan Camat, visi-misi, sejarah, dan data desa/kelurahan.'
            ];
        }

        // 5. Berita & Agenda Terkini
        if (preg_match('/\b(berita|kegiatan|agenda|pengumuman|kabar|artikel|liputan)\b/i', $promptLower)) {
            return [
                'type' => 'navigate',
                'url' => route('news.index'),
                'label' => 'Buka Berita & Agenda',
                'icon' => 'fa-solid fa-newspaper',
                'auto_redirect' => $explicitRedirect,
                'description' => 'Informasi liputan kegiatan dinas dan kabar terkini seputar Mallusetasi.'
            ];
        }

        // 6. Pendaftaran Akun Warga Baru
        if (preg_match('/\b(daftar\s*akun|register|buat\s*akun|bikin\s*akun|registrasi)\b/i', $promptLower)) {
            return [
                'type' => 'navigate',
                'url' => route('register'),
                'label' => 'Buka Pendaftaran Akun',
                'icon' => 'fa-solid fa-user-plus',
                'auto_redirect' => $explicitRedirect,
                'description' => 'Daftar akun kependudukan warga untuk pengajuan surat mandiri online.'
            ];
        }

        // 7. Masuk Akun Portal
        if (preg_match('/\b(login|masuk\s*akun|masuk\s*portal|sign\s*in)\b/i', $promptLower)) {
            return [
                'type' => 'navigate',
                'url' => route('login'),
                'label' => 'Buka Halaman Masuk Akun',
                'icon' => 'fa-solid fa-right-to-bracket',
                'auto_redirect' => $explicitRedirect,
                'description' => 'Masuk ke portal pelayanan warga terpadu Kecamatan Mallusetasi.'
            ];
        }

        return null;
    }
}

