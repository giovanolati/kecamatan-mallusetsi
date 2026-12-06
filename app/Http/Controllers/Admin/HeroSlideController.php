<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Profile;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\View\View;

class HeroSlideController extends Controller
{
    /**
     * Tampilkan halaman kelola slider hero beranda
     */
    public function index(): View
    {
        $profile = Profile::first();
        if (!$profile) {
            $profile = Profile::create([
                'camat_name' => 'ANDI SANDY MULAPUTRA, S.E., M.M.',
                'history' => 'Kecamatan Mallusetasi adalah salah satu kecamatan di Kabupaten Barru.',
            ]);
        }

        $slides = $profile->hero_slides_data;
        $rotationSpeed = $profile->hero_rotation_speed;

        return view('admin.hero.index', compact('profile', 'slides', 'rotationSpeed'));
    }

    /**
     * Simpan pembaruan slide hero
     */
    public function update(Request $request): RedirectResponse
    {
        $profile = Profile::first();
        if (!$profile) {
            $profile = Profile::create([
                'camat_name' => 'ANDI SANDY MULAPUTRA, S.E., M.M.',
                'history' => 'Kecamatan Mallusetasi adalah salah satu kecamatan di Kabupaten Barru.',
            ]);
        }

        $request->validate([
            'slides' => ['required', 'array', 'min:1'],
            'slides.*.image_file' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:5120'],
            'slides.*.image_mobile_file' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:5120'],
        ]);

        $rawSlides = $request->input('slides', []);
        $uploadedFiles = $request->file('slides', []);

        if (!is_array($rawSlides) || empty($rawSlides)) {
            return back()->with('error', 'Minimal harus ada 1 slide hero beranda.');
        }

        $existingSlides = $profile->hero_slides_data;
        $updatedSlides = [];

        foreach ($rawSlides as $index => $slideData) {
            $title = trim($slideData['title'] ?? '');
            if (empty($title)) {
                continue; // Lewati jika tanpa judul
            }

            // Dapatkan gambar desktop lama jika ada
            $imagePath = $slideData['image'] ?? ($existingSlides[$index]['image'] ?? 'images/hero/kantor-camat.jpg');

            // Cek jika ada unggahan file desktop baru untuk slide ini
            if (isset($uploadedFiles[$index]['image_file']) && $uploadedFiles[$index]['image_file']->isValid()) {
                $file = $uploadedFiles[$index]['image_file'];
                $filename = 'hero_' . time() . '_' . $index . '.' . $file->extension();
                $destination = public_path('uploads/hero');

                if (!File::isDirectory($destination)) {
                    File::makeDirectory($destination, 0755, true);
                }

                $file->move($destination, $filename);
                $imagePath = 'uploads/hero/' . $filename;
            }

            // Dapatkan gambar mobile lama jika ada
            $imageMobilePath = $slideData['image_mobile'] ?? ($existingSlides[$index]['image_mobile'] ?? null);

            // Cek jika ada unggahan file khusus mobile baru untuk slide ini
            if (isset($uploadedFiles[$index]['image_mobile_file']) && $uploadedFiles[$index]['image_mobile_file']->isValid()) {
                $mobileFile = $uploadedFiles[$index]['image_mobile_file'];
                $mobileFilename = 'hero_mobile_' . time() . '_' . $index . '.' . $mobileFile->extension();
                $destination = public_path('uploads/hero');

                if (!File::isDirectory($destination)) {
                    File::makeDirectory($destination, 0755, true);
                }

                $mobileFile->move($destination, $mobileFilename);
                $imageMobilePath = 'uploads/hero/' . $mobileFilename;
            }

            $slideItem = [
                'image' => $imagePath,
                'image_mobile' => !empty($imageMobilePath) ? $imageMobilePath : null,
                'kicker' => trim($slideData['kicker'] ?? 'KECAMATAN MALLUSETASI'),
                'icon' => trim($slideData['icon'] ?? 'fa-landmark-flag'),
                'badge' => trim($slideData['badge'] ?? 'Kantor Camat Mallusetasi'),
                'title' => $title,
                'desc' => trim($slideData['desc'] ?? ''),
                'btnPrimaryText' => trim($slideData['btnPrimaryText'] ?? 'Jelajahi Layanan →'),
                'btnPrimaryUrl' => trim($slideData['btnPrimaryUrl'] ?? route('services.index')),
                'btnSecondaryText' => trim($slideData['btnSecondaryText'] ?? 'Profil Wilayah'),
                'btnSecondaryUrl' => trim($slideData['btnSecondaryUrl'] ?? route('profile')),
            ];

            $updatedSlides[] = $slideItem;
        }

        if (empty($updatedSlides)) {
            return back()->with('error', 'Gagal memperbarui: Semua slide kosong.');
        }

        // Simpan durasi rotasi banner otomatis jika dikirim
        $rotationSpeed = (int) $request->input('hero_rotation_speed', $profile->hero_rotation_speed);
        if ($rotationSpeed < 2) $rotationSpeed = 2;
        if ($rotationSpeed > 30) $rotationSpeed = 30;

        $settings = $profile->settings;
        $settings['hero_rotation_speed'] = $rotationSpeed;
        $profile->system_settings = $settings;

        $profile->hero_slides = $updatedSlides;
        $profile->save();

        return redirect()->route('admin.hero.index')->with('success', 'Slide Hero Beranda berhasil diperbarui dan tersinkronisasi ke halaman publik.');
    }

    /**
     * Kembalikan ke susunan slide bawaan (default)
     */
    public function reset(): RedirectResponse
    {
        $profile = Profile::first();
        if ($profile) {
            $profile->hero_slides = null;
            $profile->save();
        }

        return redirect()->route('admin.hero.index')->with('success', 'Slide Hero Beranda berhasil dikembalikan ke pengaturan default.');
    }
}

