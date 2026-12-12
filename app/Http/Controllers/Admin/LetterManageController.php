<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LetterRequest;
use App\Models\Profile;
use App\Models\Village;
use App\Services\PdfLetterGeneratorService;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class LetterManageController extends Controller
{
    /**
     * Cari surat berdasarkan ID numerik atau Tracking Code / Slug
     */
    private function findLetter(string $id): LetterRequest
    {
        return LetterRequest::with('village')
            ->where('id_letter_request', $id)
            ->orWhere('tracking_code', $id)
            ->firstOrFail();
    }

    /**
     * Tampilkan antrean permohonan surat masuk di admin dashboard.
     */
    public function index(Request $request): View
    {
        $counts = [
            'total' => LetterRequest::count(),
            'pending' => LetterRequest::where('status', 'pending')->count(),
            'processing' => LetterRequest::where('status', 'processing')->count(),
            'completed' => LetterRequest::where('status', 'completed')->count(),
            'rejected' => LetterRequest::where('status', 'rejected')->count(),
        ];

        $query = LetterRequest::with('village')->orderBy('created_at', 'desc');

        if ($request->filled('status') && $request->status !== 'all') {
            $query->where('status', $request->status);
        }

        if ($request->filled('service_type') && $request->service_type !== 'all') {
            $query->where('service_type', $request->service_type);
        }

        if ($request->filled('period')) {
            if ($request->period === '7d') {
                $query->where('created_at', '>=', now()->subDays(7));
            } elseif ($request->period === '30d') {
                $query->where('created_at', '>=', now()->subDays(30));
            } elseif ($request->period === 'this_month') {
                $query->whereMonth('created_at', now()->month)->whereYear('created_at', now()->year);
            }
        }

        if ($request->filled('q')) {
            $search = trim($request->q);
            $slugSearch = str_replace(' ', '_', strtolower($search));
            $query->where(function ($q) use ($search, $slugSearch) {
                $q->where('applicant_name', 'like', "%{$search}%")
                    ->orWhere('tracking_code', 'like', "%{$search}%")
                    ->orWhere('nik', 'like', "%{$search}%")
                    ->orWhere('letter_number', 'like', "%{$search}%")
                    ->orWhere('service_type', 'like', "%{$slugSearch}%")
                    ->orWhere('purpose_description', 'like', "%{$search}%")
                    ->orWhere('sub_type_note', 'like', "%{$search}%");
            });
        }

        $letters = $query->paginate(12)->withQueryString();

        return view('admin.letters.index', compact('letters', 'counts'));
    }

    /**
     * Form tambah permohonan surat melalui loket pelayanan tatap muka kecamatan
     * (Melayani pendampingan pendaftaran langsung bagi masyarakat di kantor kecamatan).
     */
    public function create(): View
    {
        $villages = Village::orderByRaw("CASE WHEN type = 'Kelurahan' THEN 1 ELSE 2 END")
            ->orderBy('name')
            ->get();

        return view('admin.letters.create', compact('villages'));
    }

    /**
     * Simpan permohonan surat offline loket ke database (format tersinkronisasi dengan portal publik).
     */
    public function store(Request $request): RedirectResponse
    {
        $serviceType = $request->input('service_type');

        // Resolusi village_id jika dikirimkan sebagai kode wilayah Kemendagri dari select
        $villageInput = $request->input('village_id');
        if ($villageInput && strlen((string)$villageInput) > 5) {
            $matchedVillage = Village::where('code', (string)$villageInput)->first();
            if ($matchedVillage) {
                $request->merge(['village_id' => $matchedVillage->id_village]);
            }
        }

        $messages = [
            'service_type.required' => 'Jenis layanan permohonan surat wajib dipilih.',
            'service_type.in' => 'Jenis layanan permohonan surat yang dipilih tidak valid.',
            'applicant_name.required' => 'Nama lengkap pemohon wajib diisi.',
            'applicant_name.max' => 'Nama lengkap pemohon maksimal 150 karakter.',
            'nik.required' => 'Nomor Induk Kependudukan (NIK) pemohon wajib diisi (16 digit).',
            'nik.numeric' => 'NIK harus berupa angka.',
            'nik.digits' => 'NIK harus tepat berjumlah 16 digit angka.',
            'nik.max' => 'NIK pemohon maksimal 16 digit.',
            'birth_place.required' => 'Tempat lahir pemohon wajib diisi.',
            'birth_date.required' => 'Tanggal lahir pemohon wajib diisi.',
            'birth_date.date' => 'Format tanggal lahir tidak valid.',
            'address.required' => 'Alamat domisili/KTP pemohon wajib diisi.',
            'village_id.required' => 'Asal kelurahan atau desa warga wajib dipilih.',
            'village_id.exists' => 'Asal kelurahan atau desa yang dipilih tidak terdaftar di sistem.',
            'marriage_location.required' => 'Tempat/lokasi pernikahan wajib diisi.',
            'phone_number.required' => 'Nomor WhatsApp atau HP warga/keluarga wajib diisi.',
            'facility_type.required' => 'Jenis fasilitas yang ingin digunakan wajib diisi.',
            'usage_date.required' => 'Hari/tanggal penggunaan fasilitas wajib diisi.',
            'usage_time.required' => 'Waktu penggunaan fasilitas wajib diisi.',
            'facility_location.required' => 'Tempat/lokasi fasilitas wajib diisi.',
            'purpose_description.required' => 'Uraian keperluan penggunaan fasilitas wajib diisi.',
            'attachment.max' => 'Ukuran berkas lampiran maksimal 5 MB.',
            'attachment.mimes' => 'Format berkas lampiran harus berupa PDF, JPG, JPEG, atau PNG.',
        ];

        if ($serviceType === 'rekomendasi_nikah') {
            $validated = $request->validate([
                'service_type' => 'required|in:rekomendasi_nikah,izin_fasilitas_umum',
                'applicant_name' => 'required|string|max:150',
                'nik' => 'required|numeric|digits:16',
                'birth_place' => 'required|string|max:100',
                'birth_date' => 'required|date',
                'religion' => 'nullable|string|max:50',
                'job' => 'nullable|string|max:100',
                'address' => 'required|string|max:500',
                'village_id' => 'required|exists:villages,id_village',
                'marriage_location' => 'required|string|max:200',
                'phone_number' => 'required|string|max:20',
                'sub_type_note' => 'nullable|string|max:500',
                'attachment' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
            ], $messages);
            $validated['religion'] = $validated['religion'] ?? 'Islam';
            $validated['job'] = $validated['job'] ?? 'Wiraswasta';
            $validated['sub_type_note'] = $validated['sub_type_note'] ?? 'Permohonan Rekomendasi Nikah (Loket Offline)';
        } elseif ($serviceType === 'izin_fasilitas_umum') {
            $validated = $request->validate([
                'service_type' => 'required|in:rekomendasi_nikah,izin_fasilitas_umum',
                'applicant_name' => 'required|string|max:150',
                'nik' => 'nullable|numeric|digits:16',
                'village_id' => 'required|exists:villages,id_village',
                'facility_type' => 'required|string|max:150',
                'usage_date' => 'required|string|max:100',
                'usage_time' => 'required|string|max:100',
                'facility_location' => 'required|string|max:200',
                'purpose_description' => 'required|string|max:1000',
                'phone_number' => 'required|string|max:20',
                'address' => 'nullable|string|max:500',
                'reference_number' => 'nullable|string|max:100',
                'reference_date' => 'nullable|string|max:50',
                'sub_type_note' => 'nullable|string|max:500',
                'attachment' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
            ], $messages);
            if (empty($validated['address'])) {
                $validated['address'] = $validated['facility_location'] ?? 'Kecamatan Mallusetasi';
            }
            $validated['sub_type_note'] = $validated['sub_type_note'] ?? $validated['purpose_description'];
        } else {
            $validated = $request->validate([
                'service_type' => 'required|in:rekomendasi_nikah,izin_fasilitas_umum',
            ], $messages);
        }

        // Generate kode tracking unik: MLS-YYYYMMDD-XXXX
        $datePart = date('Ymd');
        $randomPart = strtoupper(substr(bin2hex(random_bytes(2)), 0, 4));
        $trackingCode = "MLS-{$datePart}-{$randomPart}";

        while (LetterRequest::where('tracking_code', $trackingCode)->exists()) {
            $randomPart = strtoupper(substr(bin2hex(random_bytes(2)), 0, 4));
            $trackingCode = "MLS-{$datePart}-{$randomPart}";
        }

        $photoPath = null;
        if ($request->hasFile('attachment')) {
            $photoPath = $request->file('attachment')->store('letter_attachments', 'public');
            $validated['pdf_file_path'] = $photoPath;
        }

        $validated['tracking_code'] = $trackingCode;
        $validated['status'] = 'pending';
        $formData = $request->except(['_token', 'attachment']);
        if ($photoPath) {
            $formData['attachment_path'] = $photoPath;
        }
        $validated['form_data'] = $formData;

        $letter = LetterRequest::create($validated);

        // Kirim notifikasi WhatsApp via Fonnte
        try {
            app(\App\Services\FonnteWhatsappService::class)->sendLetterSubmitted($letter);
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::warning('[Fonnte WA] Gagal kirim notifikasi surat diajukan: ' . $e->getMessage());
        }

        return redirect()->route('admin.letters.index')
            ->with('success', "Permohonan surat warga berhasil didaftarkan di loket pelayanan! Kode Tracking: {$letter->tracking_code}.");
    }

    /**
     * Tampilkan detail permohonan surat untuk diverifikasi atau di-approve.
     * Menerima parameter ID numerik atau Tracking Code / Slug.
     */
    public function show(string $id): View
    {
        $letter = $this->findLetter($id);
        $profile = Profile::first();

        return view('admin.letters.show', compact('letter', 'profile'));
    }

    /**
     * Tampilkan form edit data permohonan surat di admin dashboard.
     */
    public function edit(string $id): View
    {
        $letter = $this->findLetter($id);
        $villages = Village::orderByRaw("CASE WHEN type = 'Kelurahan' THEN 1 ELSE 2 END")
            ->orderBy('name')
            ->get();

        return view('admin.letters.edit', compact('letter', 'villages'));
    }

    /**
     * Simpan pembaruan data permohonan surat oleh admin.
     */
    public function update(Request $request, string $id): RedirectResponse
    {
        $letter = $this->findLetter($id);

        $rules = [
            'applicant_name' => 'required|string|max:150',
            'phone_number' => 'required|string|max:20',
            'village_id' => 'required|exists:villages,id_village',
            'status' => 'nullable|in:pending,processing,rejected,completed',
            'admin_notes' => 'nullable|string|max:1000',
            'rejection_reason' => 'nullable|string|max:1000',
            'revision_notes' => 'nullable|string|max:1000',
            'attachment' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
        ];

        if ($letter->service_type === 'rekomendasi_nikah') {
            $rules['nik'] = 'required|numeric|digits:16';
            $rules['birth_place'] = 'required|string|max:100';
            $rules['birth_date'] = 'required|date';
            $rules['religion'] = 'nullable|string|max:50';
            $rules['job'] = 'nullable|string|max:100';
            $rules['address'] = 'required|string|max:500';
            $rules['marriage_location'] = 'nullable|string|max:200';
            $rules['sub_type_note'] = 'nullable|string|max:255';
        } elseif ($letter->service_type === 'izin_fasilitas_umum') {
            $rules['nik'] = 'nullable|numeric|digits:16';
            $rules['birth_place'] = 'nullable|string|max:100';
            $rules['birth_date'] = 'nullable|date';
            $rules['address'] = 'nullable|string|max:500';
            $rules['facility_type'] = 'required|string|max:150';
            $rules['usage_date'] = 'required|string|max:100';
            $rules['usage_time'] = 'required|string|max:100';
            $rules['facility_location'] = 'required|string|max:200';
            $rules['purpose_description'] = 'required|string|max:1000';
            $rules['reference_number'] = 'nullable|string|max:100';
            $rules['reference_date'] = 'nullable|string|max:50';
            $rules['sub_type_note'] = 'nullable|string|max:255';
        }

        $validated = $request->validate($rules);

        if ($request->hasFile('attachment')) {
            $photoPath = $request->file('attachment')->store('letter_attachments', 'public');
            $formData = $letter->form_data ?? [];
            $formData['attachment_path'] = $photoPath;
            $letter->form_data = $formData;
        }

        if ($letter->isGenerated() && $request->filled('status') && $request->input('status') !== $letter->status) {
            return back()->with('error', 'Status surat tidak dapat diubah lagi karena dokumen resmi sudah di-generate.');
        }

        $letter->fill($validated);
        if ($request->filled('status')) {
            $letter->status = $request->status;
            if ($request->status === 'rejected') {
                $rejection = $request->input('rejection_reason') ?: $request->input('admin_notes');
                if ($rejection) {
                    $letter->rejection_reason = $rejection;
                }
                if ($request->filled('admin_notes') && $request->input('admin_notes') !== $rejection) {
                    $letter->admin_notes = $request->input('admin_notes');
                } elseif (!$request->filled('admin_notes')) {
                    $letter->admin_notes = null;
                }
            } elseif ($request->filled('rejection_reason')) {
                $letter->rejection_reason = $request->input('rejection_reason');
            }
        }
        $letter->save();

        return redirect()->route('admin.letters.show', $letter->tracking_code ?? $letter->id)
            ->with('success', 'Data permohonan surat berhasil diperbarui oleh admin.');
    }

    /**
     * Update status verifikasi surat secara manual.
     */
    public function updateStatus(Request $request, string $id, PdfLetterGeneratorService $pdfGenerator): RedirectResponse
    {
        $letter = $this->findLetter($id);

        if ($letter->isGenerated()) {
            return back()->with('error', 'Status surat tidak dapat diubah lagi karena dokumen resmi sudah di-generate.');
        }

        $validatedStatus = $request->validate([
            'status' => ['required', 'string', 'in:pending,processing,rejected,completed'],
        ]);

        $status = $validatedStatus['status'];

        if ($status === 'completed') {
            $profile = Profile::first();
            $enteredPin = (string) $request->input('tte_pin');
            if (! Profile::checkTtePin($profile, $enteredPin)) {
                return back()->with('error', 'PIN Otorisasi TTE Camat salah atau belum diisi. Penandatanganan naskah dinas dibatalkan demi keamanan.');
            }

            $letterNumber = $request->input('letter_number');
            $adminNotes = $request->input('admin_notes');
            $letter = $pdfGenerator->generate($letter, $letterNumber, $adminNotes);

            try {
                app(\App\Services\GoogleDriveService::class)->uploadLetterPdf($letter);
            } catch (\Throwable $e) {
                \Illuminate\Support\Facades\Log::warning('[Google Drive] Gagal simpan PDF TTE ke Drive warga: ' . $e->getMessage());
            }

            try {
                app(\App\Services\FonnteWhatsappService::class)->sendLetterApproved($letter);
            } catch (\Throwable $e) {
                \Illuminate\Support\Facades\Log::warning('[Fonnte WA] Gagal kirim notifikasi surat disetujui: ' . $e->getMessage());
            }

            return redirect()->route('admin.letters.show', $letter->tracking_code ?? $letter->id)
                ->with('success', 'Surat berhasil disetujui, ditandatangani secara elektronik (TTE), dan dokumen PDF resmi telah diterbitkan.');
        }

        $letter->status = $status;

        // Pisahkan penanganan Alasan Penolakan dengan Catatan Disposisi
        if ($status === 'rejected') {
            $rejection = $request->input('rejection_reason') ?: $request->input('admin_notes');
            if ($rejection) {
                $letter->rejection_reason = $rejection;
            }
            if ($request->filled('admin_notes') && $request->input('admin_notes') !== $rejection) {
                $letter->admin_notes = $request->input('admin_notes');
            } elseif (!$request->filled('admin_notes')) {
                $letter->admin_notes = null;
            }
        } else {
            if ($request->has('admin_notes')) {
                $letter->admin_notes = $request->input('admin_notes');
            }
            if ($request->filled('rejection_reason')) {
                $letter->rejection_reason = $request->input('rejection_reason');
            }
        }

        $letter->save();

        // Kirim notifikasi WhatsApp pembaruan status surat
        try {
            $notesForNotification = ($status === 'rejected') 
                ? ($letter->rejection_reason ?: $letter->admin_notes)
                : $letter->admin_notes;

            app(\App\Services\FonnteWhatsappService::class)->sendLetterStatusUpdated($letter, $status, $notesForNotification);
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::warning('[Fonnte WA] Gagal kirim notifikasi update status surat: ' . $e->getMessage());
        }

        $label = match($status) {
            'pending' => 'Menunggu Verifikasi',
            'processing' => 'Sedang Diproses',
            'completed' => 'Selesai (TTE)',
            'rejected' => 'Ditolak',
            default => 'Diperbarui'
        };

        return back()->with('success', "Status permohonan berhasil diperbarui menjadi {$label}.");
    }

    /**
     * Setujui permohonan, terbitkan nomor surat resmi dan generate TTE (PDF).
     */
    public function approveAndGenerate(Request $request, string $id, PdfLetterGeneratorService $pdfGenerator): RedirectResponse
    {
        $letter = $this->findLetter($id);

        $profile = Profile::first();
        $enteredPin = (string) $request->input('tte_pin');

        if (! Profile::checkTtePin($profile, $enteredPin)) {
            return back()->with('error', 'PIN Otorisasi TTE Camat salah atau belum diisi. Penandatanganan naskah dinas dibatalkan demi keamanan.');
        }

        $letterNumber = $request->input('letter_number');
        $adminNotes = $request->input('admin_notes');

        // Selalu setujui dan generate dokumen resmi PDF dengan QR Code TTE dan TTD Camat
        $letter = $pdfGenerator->generate($letter, $letterNumber, $adminNotes);

        try {
            app(\App\Services\GoogleDriveService::class)->uploadLetterPdf($letter);
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::warning('[Google Drive] Gagal simpan PDF TTE ke Drive warga: ' . $e->getMessage());
        }

        try {
            app(\App\Services\FonnteWhatsappService::class)->sendLetterApproved($letter);
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::warning('[Fonnte WA] Gagal kirim notifikasi surat disetujui: ' . $e->getMessage());
        }

        return redirect()->route('admin.letters.show', $id)
            ->with('success', 'Surat berhasil disetujui, ditandatangani secara elektronik (TTE), dan dokumen PDF resmi telah diterbitkan.');
    }

    /**
     * Unduh file PDF dokumen resmi bersertifikat TTE.
     */
    public function downloadPdf(string $id, PdfLetterGeneratorService $pdfGenerator): BinaryFileResponse|RedirectResponse
    {
        $letter = $this->findLetter($id);

        if ($letter->status !== 'completed' || ! $letter->pdf_file_path || ! Storage::disk('public')->exists($letter->pdf_file_path)) {
            return back()->with('error', 'Dokumen resmi belum disetujui atau berkas PDF TTE belum tersedia.');
        }

        $filePath = Storage::disk('public')->path($letter->pdf_file_path);
        $fileName = "Surat_{$letter->tracking_code}.pdf";

        return response()->download($filePath, $fileName);
    }
}
