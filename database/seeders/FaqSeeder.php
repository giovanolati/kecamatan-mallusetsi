<?php

namespace Database\Seeders;

use App\Models\Faq;
use Illuminate\Database\Seeder;

class FaqSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $faqs = [
            [
                'pertanyaan' => 'Bagaimana cara mengajukan surat secara online di portal Kecamatan Mallusetasi?',
                'jawaban' => 'Warga wajib mendaftar dan masuk ke akun terlebih dahulu, melengkapi profil kependudukan, lalu membuka menu Layanan Surat. Pilih jenis surat (Rekomendasi Nikah atau Izin Fasilitas Umum), isi formulir dan unggah berkas persyaratan. Setelah dikirim, kode tracking otomatis diterbitkan untuk memantau status berkas.',
                'kategori' => 'Persuratan',
                'urutan' => 1,
                'is_aktif' => true,
            ],
            [
                'pertanyaan' => 'Apakah surat dengan Tanda Tangan Elektronik (TTE) Camat sah secara hukum?',
                'jawaban' => 'Ya, sangat sah secara hukum sesuai UU ITE. Setiap surat resmi yang diterbitkan oleh Camat Mallusetasi dilengkapi QR Code TTE yang tersertifikasi secara digital dan keasliannya dapat divalidasi langsung melalui menu verifikasi keaslian dokumen.',
                'kategori' => 'Tanda Tangan Elektronik (TTE)',
                'urutan' => 2,
                'is_aktif' => true,
            ],
            [
                'pertanyaan' => 'Berapa lama estimasi waktu pemrosesan pengajuan surat mandiri?',
                'jawaban' => 'Rata-rata proses verifikasi berkas hingga penerbitan surat resmi memerlukan waktu 1 hingga 2 hari kerja setelah dokumen persyaratan diperiksa dan disetujui oleh admin kecamatan.',
                'kategori' => 'Persuratan',
                'urutan' => 3,
                'is_aktif' => true,
            ],
            [
                'pertanyaan' => 'Bagaimana cara memverifikasi keaslian lembar surat ber-QR Code TTE?',
                'jawaban' => 'Pindai QR Code yang tertera pada lembar dokumen surat, atau kunjungi tautan verifikasi resmi di /verify-tte/{hash} pada portal Kecamatan Mallusetasi. Sistem akan menampilkan identitas dokumen dan status keabsahan penandatanganan Camat.',
                'kategori' => 'Tanda Tangan Elektronik (TTE)',
                'urutan' => 4,
                'is_aktif' => true,
            ],
            [
                'pertanyaan' => 'Bagaimana alur penyampaian pengaduan dan aspirasi masyarakat?',
                'jawaban' => 'Warga dapat membuka menu Pengaduan, mengisi nama pelapor, nomor WhatsApp aktif, memilih desa/kelurahan kejadian, lokasi detail, uraian keluhan, dan mengunggah foto bukti (opsional). Setelah dikirim, Anda akan menerima nomor tiket pengaduan resmi (ADU-YYYY-XXXX).',
                'kategori' => 'Pengaduan',
                'urutan' => 5,
                'is_aktif' => true,
            ],
            [
                'pertanyaan' => 'Apakah pembaruan status pengaduan warga dikirim via WhatsApp?',
                'jawaban' => 'Ya. Setiap tindak lanjut dan respon dari petugas admin kecamatan akan dikirimkan notifikasi pembaruan secara real-time langsung ke nomor WhatsApp pelapor melalui gateway resmi Fonnte.',
                'kategori' => 'Pengaduan',
                'urutan' => 6,
                'is_aktif' => true,
            ],
            [
                'pertanyaan' => 'Dokumen apa saja yang wajib disiapkan untuk Surat Rekomendasi Nikah?',
                'jawaban' => 'Dokumen yang disyaratkan meliputi: Surat Pengantar N1-N4 dari Desa/Kelurahan domisili setempat, fotokopi KTP calon mempelai dan orang tua, fotokopi Kartu Keluarga (KK), dan pas foto. Setelah terbit rekomendasi dari Camat, pengurusan buku nikah dilanjutkan ke Kantor KUA Mallusetasi.',
                'kategori' => 'Persuratan',
                'urutan' => 7,
                'is_aktif' => true,
            ],
            [
                'pertanyaan' => 'Kapan jam operasional pelayanan kantor Kecamatan Mallusetasi?',
                'jawaban' => 'Pelayanan tatap muka di kantor kecamatan beroperasi hari Senin s/d Kamis pukul 08:00 - 16:00 WITA, dan Jumat pukul 08:00 - 15:30 WITA (Istirahat 12:00 - 13:00 WITA). Layanan permohonan surat online dan pelaporan pengaduan di website dapat diakses 24 jam.',
                'kategori' => 'Umum',
                'urutan' => 8,
                'is_aktif' => true,
            ],
            [
                'pertanyaan' => 'Dokumen apa saja yang wajib dibawa saat verifikasi fisik ke kantor?',
                'jawaban' => 'Warga cukup membawa Kartu Tanda Penduduk (KTP) asli, Kartu Keluarga (KK), dan dokumen pendukung sesuai permohonan (misal surat pengantar dari desa/kelurahan setempat).',
                'kategori' => 'Persyaratan',
                'urutan' => 9,
                'is_aktif' => true,
            ],
            [
                'pertanyaan' => 'Apakah layanan digital portal kecamatan dapat diakses setiap saat?',
                'jawaban' => 'Ya, sistem pengajuan surat mandiri dan pelaporan pengaduan online dapat diakses 24 jam setiap hari. Pemeriksaan dan verifikasi berkas oleh petugas dilakukan pada hari dan jam kerja dinas.',
                'kategori' => 'Aksesibilitas',
                'urutan' => 10,
                'is_aktif' => true,
            ],
        ];

        // Hapus FAQ lama/duplikat yang tidak terdaftar di daftar resmi
        Faq::whereNotIn('pertanyaan', array_column($faqs, 'pertanyaan'))->delete();

        foreach ($faqs as $item) {
            Faq::updateOrCreate(
                ['pertanyaan' => $item['pertanyaan']],
                $item
            );
        }
    }
}
