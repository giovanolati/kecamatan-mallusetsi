<?php

use App\Models\Profile;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    /**
     * Memperbarui uraian tugas pokok (desc) masing-masing jabatan pada struktur organisasi kecamatan.
     */
    public function up(): void
    {
        $officialDuties = [
            'camat' => 'Membantu Bupati dalam memimpin dan melaksanakan urusan pemerintahan umum yang menjadi kewenangan daerah dan tugas pembantuan yang ditugaskan kepada Pemerintah Daerah berdasarkan peraturan yang ada untuk kelancaran tugas.',
            'sekcam' => 'Memimpin dan melaksanakan penyiapan bahan dalam rangka penyelenggaraan dan koordinasi pelaksanaan subbagian perencanaan dan kepegawaian, umum dan keuangan serta memberikan pelayanan administrasi dan fungsional kepada semua unsur dalam lingkungan Kecamatan berdasarkan pedoman yang ada untuk kelancaran tugas.',
            'seksi_pemerintahan' => 'Memimpin dan melaksanakan perumusan kebijakan teknis, memberikan dukungan atas penyelenggaraan urusan pemerintahan daerah, membina, mengoordinasikan, dan melaksanakan program dan kegiatan di Seksi Tata Pemerintahan berdasarkan pedoman yang berlaku untuk kelancaran tugas.',
            'seksi_pmd' => 'Memimpin dan melaksanakan penyiapan bahan penyusunan kebijakan teknis, membina, mengoordinasikan, dan melaksanakan program dan kegiatan di Seksi Pemberdayaan Masyarakat dan Desa berdasarkan pedoman yang ada untuk kelancaran tugas.',
            'seksi_ekbang' => 'Memimpin dan melaksanakan penyiapan bahan penyusunan kebijakan teknis, membina, mengoordinasikan, dan melaksanakan program dan kegiatan di Seksi Perekonomian dan Pembangunan berdasarkan pedoman yang berlaku untuk kelancaran tugas.',
            'seksi_trantibum' => 'Memimpin dan melaksanakan penyiapan bahan penyusunan kebijakan teknis, membina, mengoordinasikan, dan melaksanakan program dan kegiatan di Seksi Ketenteraman dan Ketertiban.',
            'subag_program' => 'Memimpin dan melaksanakan penyiapan bahan, menghimpun, mengelola, dan melaksanakan administrasi urusan program, melakukan pembinaan, pengendalian, dan evaluasi pelaksanaan program dan pelaporan berdasarkan pedoman yang ada untuk kelancaran tugas.',
            'subag_umum' => 'Memimpin dan melaksanakan penyiapan bahan, menghimpun, mengelola, dan melaksanakan administrasi urusan ketatausahaan Kecamatan meliputi pengelolaan urusan rumah tangga, surat-menyurat, kearsipan, protokol, perjalanan dinas, tata laksana, perlengkapan, kepegawaian, dan tugas umum lainnya berdasarkan pedoman yang ada untuk kelancaran tugas.',
            'subag_keuangan' => 'Memimpin dan melaksanakan administrasi keuangan atau penatausahaan keuangan meliputi pengelolaan urusan penyusunan anggaran, verifikasi, perbendaharaan, pembukuan, dan pelaporan keuangan berdasarkan peraturan yang ada untuk kelancaran tugas.',
        ];

        $profiles = Profile::all();
        foreach ($profiles as $profile) {
            $officials = $profile->officials_data;
            if (!is_array($officials)) {
                $officials = [];
            }

            foreach ($officialDuties as $key => $desc) {
                if (!isset($officials[$key]) || !is_array($officials[$key])) {
                    $officials[$key] = [];
                }
                $officials[$key]['desc'] = $desc;
            }

            $profile->officials = $officials;
            $profile->save();
        }
    }

    public function down(): void
    {
        // Tidak membalikkan teks uraian tugas pokok resmi.
    }
};
