<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use App\Models\Profile;
use App\Models\Village;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProfileManageController extends Controller
{
    public function edit(): View
    {
        $profile = Profile::first();
        if (!$profile) {
            $profile = Profile::create([
                'camat_name' => 'ANDI SANDY MULAPUTRA, S.E., M.M.',
                'camat_nip' => '19810620 200604 1 009',
                'sekcam_name' => 'SYARIFUDDIN, S.T., M.M.',
                'sambutan_camat' => 'Pemerintah Kecamatan Mallusetasi berkomitmen menghadirkan inovasi digital yang memudahkan urusan warga tanpa mengabaikan nilai keramahan lokal. Setiap warga berhak mendapatkan perlakuan yang setara, cepat, dan transparan.',
                'total_population' => 25670,
                'male_population' => 12890,
                'female_population' => 12780,
                'total_families' => 7420,
                'area_size' => 165.20,
                'history' => "Kecamatan Mallusetasi merupakan salah satu wilayah strategis di bagian utara Kabupaten Barru, Sulawesi Selatan, yang berbatasan langsung dengan Kota Parepare. Secara historis, kawasan ini dikenal dengan pesona maritim Selat Makassar serta tanah subur di lereng perbukitan.\n\nNama Mallusetasi memiliki akar filosofis yang berkaitan erat dengan kehidupan masyarakat pesisir yang bersahaja, ulet, dan menghargai nilai persatuan gotong royong.",
                'vision' => 'Mewujudkan Pelayanan yang Lebih Baik, Transparan, dan Terpercaya',
                'vision_description' => 'Terwujudnya pelayanan publik Kecamatan Mallusetasi yang profesional, akuntabel, dan berorientasi pada kepuasan masyarakat melalui pemanfaatan teknologi modern.',
                'mission' => "1. Meningkatkan kualitas dan kemudahan pelayanan administrasi bagi seluruh warga.\n2. Mengembangkan integrasi sistem informasi digital berbasis Tanda Tangan Elektronik (TTE).\n3. Memfasilitasi koordinasi pembangunan wilayah desa dan kelurahan yang merata.\n4. Mewadahi aspirasi serta pengaduan masyarakat secara cepat, tanggap, dan solutif.",
            ]);
        }

        $villages = Village::orderByRaw("CASE WHEN type = 'Kelurahan' THEN 1 ELSE 2 END")
            ->orderByDesc('population_count')
            ->get();

        $officials = $profile->officials_data ?? [];
        $contactMessages = ContactMessage::latest()->take(15)->get();
        $unreadContactMessages = ContactMessage::where('is_read', false)->count();

        return view('admin.profile.edit', compact('profile', 'villages', 'officials', 'contactMessages', 'unreadContactMessages'));
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'office_name' => ['nullable', 'string', 'max:255'],
            'office_tagline' => ['nullable', 'string', 'max:255'],
            'administrative_area' => ['nullable', 'string', 'max:255'],
            'office_address' => ['nullable', 'string'],
            'office_phone' => ['nullable', 'string', 'max:100'],
            'office_email' => ['nullable', 'email', 'max:100'],
            'camat_name' => ['nullable', 'string', 'max:255'],
            'camat_nip' => ['nullable', 'string', 'max:50'],
            'camat_photo' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:5120'],
            'camat_original_photo' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:5120'],
            'sekcam_name' => ['nullable', 'string', 'max:255'],
            'sambutan_camat' => ['nullable', 'string'],
            'vision' => ['nullable', 'string'],
            'vision_description' => ['nullable', 'string'],
            'mission' => ['nullable', 'string'],
            'mission_items' => ['nullable', 'array'],
            'mission_items.*' => ['nullable', 'string'],
            'history' => ['nullable', 'string'],
            'history_image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:5120'],
            'delete_history_image' => ['nullable'],
            'total_population' => ['nullable', 'integer'],
            'male_population' => ['nullable', 'integer'],
            'female_population' => ['nullable', 'integer'],
            'total_families' => ['nullable', 'integer'],
            'area_size' => ['nullable', 'numeric'],
            'villages' => ['nullable', 'array'],
            'villages.*.id' => ['required_with:villages', 'exists:villages,id_village'],
            'villages.*.head_name' => ['nullable', 'string', 'max:255'],
            'villages.*.population_count' => ['nullable', 'integer'],
            'officials' => ['nullable', 'array'],
            'official_photos.*' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:5120'],
            'official_original_photos.*' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:5120'],
            'bupati_nama' => ['nullable', 'string', 'max:255'],
            'bupati_jabatan' => ['nullable', 'string', 'max:255'],
            'bupati_foto' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:5120'],
            'delete_bupati_foto' => ['nullable'],
            'wakil_bupati_nama' => ['nullable', 'string', 'max:255'],
            'wakil_bupati_jabatan' => ['nullable', 'string', 'max:255'],
            'wakil_bupati_foto' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:5120'],
            'delete_wakil_bupati_foto' => ['nullable'],
        ]);

        $profile = Profile::first();
        if (!$profile) {
            $profile = new Profile();
        }

        $oldCamatName = $profile->camat_name;
        $oldSekcamName = $profile->sekcam_name;

        $missionText = $validated['mission'] ?? $profile->mission;
        if ($request->has('mission_items') && is_array($request->input('mission_items'))) {
            $filtered = array_filter(array_map('trim', $request->input('mission_items')));
            if (!empty($filtered)) {
                $lines = [];
                $counter = 1;
                foreach ($filtered as $item) {
                    $cleanedItem = preg_replace('/^\d+[\.\)]\s*/', '', $item);
                    if (!empty($cleanedItem)) {
                        $lines[] = $counter++ . '. ' . $cleanedItem;
                    }
                }
                if (!empty($lines)) {
                    $missionText = implode("\n", $lines);
                }
            }
        }

        $profile->fill([
            'office_name' => $validated['office_name'] ?? $profile->office_name,
            'office_tagline' => $validated['office_tagline'] ?? $profile->office_tagline,
            'administrative_area' => $validated['administrative_area'] ?? $profile->administrative_area,
            'office_address' => $validated['office_address'] ?? $profile->office_address,
            'office_phone' => $validated['office_phone'] ?? $profile->office_phone,
            'office_email' => $validated['office_email'] ?? $profile->office_email,
            'camat_name' => $validated['camat_name'] ?? $profile->camat_name,
            'camat_nip' => $validated['camat_nip'] ?? $profile->camat_nip,
            'sekcam_name' => $validated['sekcam_name'] ?? $profile->sekcam_name,
            'sambutan_camat' => $validated['sambutan_camat'] ?? $profile->sambutan_camat,
            'vision' => $validated['vision'] ?? $profile->vision,
            'vision_description' => $validated['vision_description'] ?? $profile->vision_description,
            'mission' => $missionText,
            'history' => $validated['history'] ?? $profile->history,
            'total_population' => $validated['total_population'] ?? $profile->total_population,
            'male_population' => $validated['male_population'] ?? $profile->male_population,
            'female_population' => $validated['female_population'] ?? $profile->female_population,
            'total_families' => $validated['total_families'] ?? $profile->total_families,
            'area_size' => $validated['area_size'] ?? $profile->area_size,
        ]);

        // Handle delete history image
        if ($request->boolean('delete_history_image') || $request->input('delete_history_image') == '1') {
            if (!empty($profile->history_image) && file_exists(public_path($profile->history_image))) {
                @unlink(public_path($profile->history_image));
            }
            $profile->history_image = null;
        }

        // Handle upload / edit new history image
        if ($request->hasFile('history_image')) {
            $histFile = $request->file('history_image');
            if ($histFile && $histFile->isValid()) {
                if (!empty($profile->history_image) && file_exists(public_path($profile->history_image))) {
                    @unlink(public_path($profile->history_image));
                }

                $histDestPath = public_path('uploads/history');
                if (!file_exists($histDestPath)) {
                    mkdir($histDestPath, 0755, true);
                }

                $histFilename = 'sejarah_' . time() . '_' . uniqid() . '.' . $histFile->getClientOriginalExtension();
                try {
                    $histFile->move($histDestPath, $histFilename);
                } catch (\Throwable $e) {
                    copy($histFile->getRealPath(), $histDestPath . DIRECTORY_SEPARATOR . $histFilename);
                }
                $profile->history_image = 'uploads/history/' . $histFilename;
            }
        }

        // Process officials data
        $currentOfficials = $profile->officials_data ?? [];
        if ($request->has('officials') && is_array($request->input('officials'))) {
            foreach ($request->input('officials') as $key => $offData) {
                if (!isset($currentOfficials[$key])) {
                    $currentOfficials[$key] = [];
                }
                $currentOfficials[$key]['name'] = $offData['name'] ?? ($currentOfficials[$key]['name'] ?? '');
                $currentOfficials[$key]['title'] = $offData['title'] ?? ($currentOfficials[$key]['title'] ?? '');
                $currentOfficials[$key]['role'] = $offData['role'] ?? ($currentOfficials[$key]['role'] ?? '');
                $currentOfficials[$key]['desc'] = $offData['desc'] ?? ($currentOfficials[$key]['desc'] ?? '');

                if (isset($offData['duties_text'])) {
                    $lines = preg_split('/\r\n|\r|\n/', trim($offData['duties_text']));
                    $currentOfficials[$key]['duties'] = array_values(array_filter(array_map('trim', $lines)));
                }

                if ($key === 'camat') {
                    if (!empty($validated['camat_name']) && $validated['camat_name'] !== $oldCamatName) {
                        $currentOfficials['camat']['name'] = $validated['camat_name'];
                        $profile->camat_name = $validated['camat_name'];
                    } elseif (!empty($offData['name'])) {
                        $profile->camat_name = $offData['name'];
                    }
                }
                if ($key === 'sekcam') {
                    if (!empty($validated['sekcam_name']) && $validated['sekcam_name'] !== $oldSekcamName) {
                        $currentOfficials['sekcam']['name'] = $validated['sekcam_name'];
                        $profile->sekcam_name = $validated['sekcam_name'];
                    } elseif (!empty($offData['name'])) {
                        $profile->sekcam_name = $offData['name'];
                    }
                }
            }
        }

        // Hapus foto pejabat SOTK jika ditandai dihapus oleh admin (menjadi foto anonymous)
        $deleteOfficialPhotos = $request->input('delete_official_photos', []);
        if (is_array($deleteOfficialPhotos)) {
            foreach ($deleteOfficialPhotos as $key => $flag) {
                if ((string) $flag === '1') {
                    $oldImg = $currentOfficials[$key]['image'] ?? null;
                    if (!empty($oldImg) && !str_starts_with($oldImg, 'http') && file_exists(public_path($oldImg))) {
                        @unlink(public_path($oldImg));
                    }
                    $oldOrig = $currentOfficials[$key]['original_image'] ?? null;
                    if (!empty($oldOrig) && !str_starts_with($oldOrig, 'http') && file_exists(public_path($oldOrig))) {
                        @unlink(public_path($oldOrig));
                    }
                    if (!isset($currentOfficials[$key])) {
                        $currentOfficials[$key] = [];
                    }
                    $currentOfficials[$key]['image'] = null;
                    $currentOfficials[$key]['original_image'] = null;
                    $currentOfficials[$key]['photo_deleted'] = true;
                    if ($key === 'camat') {
                        if (!empty($profile->camat_photo) && file_exists(public_path($profile->camat_photo))) {
                            @unlink(public_path($profile->camat_photo));
                        }
                        $profile->camat_photo = null;
                    }
                }
            }
        }

        // Process uploaded photos for officials
        if ($request->hasFile('official_photos')) {
            $destinationPath = public_path('uploads/officials');
            if (!file_exists($destinationPath)) {
                mkdir($destinationPath, 0755, true);
            }

            foreach ($request->file('official_photos') as $key => $file) {
                $safeKey = preg_replace('/[^a-zA-Z0-9_-]/', '', (string) $key);
                if ($safeKey !== '' && $file && $file->isValid()) {
                    $filename = $safeKey . '_' . time() . '.' . $file->extension();
                    $file->move($destinationPath, $filename);
                    $webPath = 'uploads/officials/' . $filename;
                    if (!isset($currentOfficials[$safeKey])) {
                        $currentOfficials[$safeKey] = [];
                    }
                    $currentOfficials[$safeKey]['image'] = $webPath;
                    $currentOfficials[$safeKey]['photo_deleted'] = false;
                }
            }
        }

        // Process original (uncropped) photos for officials (used in Daftar Pejabat)
        if ($request->hasFile('official_original_photos')) {
            $destinationPath = public_path('uploads/officials');
            if (!file_exists($destinationPath)) {
                mkdir($destinationPath, 0755, true);
            }

            foreach ($request->file('official_original_photos') as $key => $file) {
                $safeKey = preg_replace('/[^a-zA-Z0-9_-]/', '', (string) $key);
                if ($safeKey !== '' && $file && $file->isValid()) {
                    $filename = $safeKey . '_orig_' . time() . '.' . $file->extension();
                    $file->move($destinationPath, $filename);
                    $webPath = 'uploads/officials/' . $filename;
                    if (!isset($currentOfficials[$safeKey])) {
                        $currentOfficials[$safeKey] = [];
                    }
                    $currentOfficials[$safeKey]['original_image'] = $webPath;
                    $currentOfficials[$safeKey]['photo_deleted'] = false;
                }
            }
        }

        // Handle upload foto resmi camat
        if ($request->hasFile('camat_photo')) {
            $camatFile = $request->file('camat_photo');
            if ($camatFile && $camatFile->isValid()) {
                if (!empty($profile->camat_photo) && file_exists(public_path($profile->camat_photo))) {
                    @unlink(public_path($profile->camat_photo));
                }
                $camatDestPath = public_path('uploads/camat');
                if (!file_exists($camatDestPath)) {
                    mkdir($camatDestPath, 0755, true);
                }
                $camatFilename = 'camat_' . time() . '.' . $camatFile->getClientOriginalExtension();
                $camatFile->move($camatDestPath, $camatFilename);
                $profile->camat_photo = 'uploads/camat/' . $camatFilename;

                if (!isset($currentOfficials['camat'])) {
                    $currentOfficials['camat'] = [];
                }
                $currentOfficials['camat']['image'] = $profile->camat_photo;
                $currentOfficials['camat']['photo_deleted'] = false;
            }
        }

        // Handle upload foto asli (tanpa crop) resmi camat untuk Daftar Pejabat
        if ($request->hasFile('camat_original_photo')) {
            $camatOrigFile = $request->file('camat_original_photo');
            if ($camatOrigFile && $camatOrigFile->isValid()) {
                $camatDestPath = public_path('uploads/camat');
                if (!file_exists($camatDestPath)) {
                    mkdir($camatDestPath, 0755, true);
                }
                $origFilename = 'camat_orig_' . time() . '.' . $camatOrigFile->extension();
                $camatOrigFile->move($camatDestPath, $origFilename);
                if (!isset($currentOfficials['camat'])) {
                    $currentOfficials['camat'] = [];
                }
                $currentOfficials['camat']['original_image'] = 'uploads/camat/' . $origFilename;
                $currentOfficials['camat']['photo_deleted'] = false;
            }
        }

        // Sinkronisasi dengan System Settings & Data Bupati/Wakil Bupati Barru
        $settings = $profile->settings;
        if (!empty($validated['office_name'])) {
            $settings['app_name'] = $validated['office_name'];
        }
        if (!empty($validated['office_phone'])) {
            $settings['contact_phone'] = $validated['office_phone'];
        }
        if (!empty($validated['office_email'])) {
            $settings['contact_email'] = $validated['office_email'];
        }
        if ($request->has('bupati_nama')) {
            $settings['bupati_nama'] = trim((string) ($validated['bupati_nama'] ?? '')) ?: 'Andi Ina Kartika Sari, S.H., M.Si.';
        }
        if ($request->has('bupati_jabatan')) {
            $settings['bupati_jabatan'] = trim((string) ($validated['bupati_jabatan'] ?? '')) ?: 'Bupati Barru';
        }
        if ($request->has('wakil_bupati_nama')) {
            $settings['wakil_bupati_nama'] = trim((string) ($validated['wakil_bupati_nama'] ?? '')) ?: 'Dr. Ir. Abustan Andi Bintang, M.Si.';
        }
        if ($request->has('wakil_bupati_jabatan')) {
            $settings['wakil_bupati_jabatan'] = trim((string) ($validated['wakil_bupati_jabatan'] ?? '')) ?: 'Wakil Bupati Barru';
        }

        if ($request->input('delete_bupati_foto') == '1') {
            if (!empty($settings['bupati_foto']) && \Illuminate\Support\Facades\Storage::disk('public')->exists($settings['bupati_foto'])) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($settings['bupati_foto']);
            }
            $settings['bupati_foto'] = null;
        }
        if ($request->hasFile('bupati_foto')) {
            $bupatiFile = $request->file('bupati_foto');
            if ($bupatiFile && $bupatiFile->isValid()) {
                if (!empty($settings['bupati_foto']) && \Illuminate\Support\Facades\Storage::disk('public')->exists($settings['bupati_foto'])) {
                    \Illuminate\Support\Facades\Storage::disk('public')->delete($settings['bupati_foto']);
                }
                $settings['bupati_foto'] = $bupatiFile->store('bupati', 'public');
            }
        }

        if ($request->input('delete_wakil_bupati_foto') == '1') {
            if (!empty($settings['wakil_bupati_foto']) && \Illuminate\Support\Facades\Storage::disk('public')->exists($settings['wakil_bupati_foto'])) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($settings['wakil_bupati_foto']);
            }
            $settings['wakil_bupati_foto'] = null;
        }
        if ($request->hasFile('wakil_bupati_foto')) {
            $wakilFile = $request->file('wakil_bupati_foto');
            if ($wakilFile && $wakilFile->isValid()) {
                if (!empty($settings['wakil_bupati_foto']) && \Illuminate\Support\Facades\Storage::disk('public')->exists($settings['wakil_bupati_foto'])) {
                    \Illuminate\Support\Facades\Storage::disk('public')->delete($settings['wakil_bupati_foto']);
                }
                $settings['wakil_bupati_foto'] = $wakilFile->store('bupati', 'public');
            }
        }

        $profile->system_settings = $settings;

        $profile->officials = $currentOfficials;
        $profile->save();

        if (!empty($validated['villages'])) {
            $sumPop = 0;
            foreach ($validated['villages'] as $vItem) {
                $pop = (int) ($vItem['population_count'] ?? 0);
                $sumPop += $pop;
                Village::where('id_village', $vItem['id'])->update([
                    'head_name' => $vItem['head_name'] ?? '',
                    'population_count' => $pop,
                ]);
            }
            if ($sumPop > 0) {
                $profile->total_population = $sumPop;
                $profile->save();
            }
        }

        return back()->with('success', 'Data Profil, Visi Misi & Struktur Organisasi Kecamatan berhasil disinkronkan dan diperbarui.');
    }

    /**
     * Hapus Foto Dokumentasi Sejarah Kecamatan
     */
    public function deleteHistoryImage(): RedirectResponse
    {
        $profile = Profile::first();
        if ($profile && !empty($profile->history_image)) {
            if (file_exists(public_path($profile->history_image))) {
                @unlink(public_path($profile->history_image));
            }
            $profile->history_image = null;
            $profile->save();
        }

        return back()->with('success', 'Foto dokumentasi sejarah berhasil dihapus.');
    }

    /**
     * Tandai pesan kontak warga sebagai telah dibaca
     */
    public function markContactMessageAsRead(string $id): RedirectResponse
    {
        $message = ContactMessage::findOrFail($id);
        $message->update(['is_read' => true]);

        return back()->with('success', 'Status pesan warga berhasil ditandai sebagai telah dibaca.');
    }

    /**
     * Hapus pesan kontak warga
     */
    public function deleteContactMessage(string $id): RedirectResponse
    {
        $message = ContactMessage::findOrFail($id);
        $message->delete();

        return back()->with('success', 'Pesan kontak warga berhasil dihapus.');
    }
}
