<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ElectronicSignature;
use App\Models\Profile;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class TteManageController extends Controller
{
    /**
     * Tampilkan halaman utama Manajemen Tanda Tangan Elektronik (TTE)
     */
    public function index(Request $request): View
    {
        $query = ElectronicSignature::with('letterRequest')->orderBy('signed_at', 'desc');

        if ($request->filled('q')) {
            $search = trim($request->q);
            $query->where(function ($q) use ($search) {
                $q->where('letter_number', 'like', "%{$search}%")
                    ->orWhere('letter_title', 'like', "%{$search}%")
                    ->orWhere('applicant_name', 'like', "%{$search}%")
                    ->orWhere('tte_id', 'like', "%{$search}%")
                    ->orWhere('sha256_hash', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status') && $request->status !== 'all') {
            $query->where('status', $request->status);
        }

        $signatures = $query->paginate(12)->withQueryString();

        $counts = [
            'total' => ElectronicSignature::count(),
            'valid' => ElectronicSignature::where('status', 'valid')->count(),
            'revoked' => ElectronicSignature::where('status', 'revoked')->count(),
            'this_month' => ElectronicSignature::whereMonth('signed_at', now()->month)
                ->whereYear('signed_at', now()->year)
                ->count(),
        ];

        $profile = Profile::first();
        $defaultSignerName = $profile?->camat_name ?: 'Cakke, S.Kom';
        $defaultSignerNip = $profile?->camat_nip ?: '198105142006041014';

        $justUnlocked = (bool) session()->pull('tte_access_just_unlocked', false);
        $unlockedAt = (int) session('tte_access_unlocked_at', 0);
        $referer = (string) $request->headers->get('referer', '');
        $isAjaxFromTte = $request->ajax() && str_contains($referer, '/admin/tte');
        $isInPageFilter = ($request->hasAny(['q', 'status', 'page']) || $isAjaxFromTte)
            && str_contains($referer, '/admin/tte')
            && $unlockedAt > 0
            && (now()->timestamp - $unlockedAt) <= 1800;

        $isTteUnlocked = $justUnlocked || $isInPageFilter;
        if (! $isTteUnlocked) {
            session()->forget(['tte_access_unlocked', 'tte_access_unlocked_at']);
            $signatures = new \Illuminate\Pagination\LengthAwarePaginator([], 0, 10);
        }

        return view('admin.tte.index', compact('signatures', 'counts', 'profile', 'defaultSignerName', 'defaultSignerNip', 'isTteUnlocked'));
    }

    /**
     * Verifikasi 6 digit PIN otorisasi TTE untuk membuka halaman Manajemen TTE
     */
    public function verifyAccess(Request $request): RedirectResponse
    {
        $request->validate([
            'tte_pin' => 'required|string|digits:6',
        ], [
            'tte_pin.required' => 'PIN otorisasi TTE wajib diisi.',
            'tte_pin.digits' => 'PIN otorisasi TTE harus 6 digit angka.',
        ]);

        $profile = Profile::first();
        $enteredPin = (string) $request->input('tte_pin');

        if (! Profile::checkTtePin($profile, $enteredPin)) {
            return back()->with('tte_access_error', 'PIN Otorisasi TTE Camat salah. Silakan masukkan 6 digit PIN yang benar.');
        }

        session([
            'tte_access_unlocked' => true,
            'tte_access_unlocked_at' => now()->timestamp,
            'tte_access_just_unlocked' => true,
        ]);

        return redirect()->route('admin.tte.index')
            ->with('success', 'Otorisasi PIN TTE berhasil. Selamat datang di Manajemen Tanda Tangan Elektronik.');
    }

    /**
     * Simpan & tanda tangani dokumen baru dengan QR Code TTE resmi
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'letter_number' => 'required|string|max:150',
            'letter_title' => 'required|string|max:255',
            'applicant_name' => 'nullable|string|max:150',
            'applicant_nik' => 'nullable|string|max:20',
            'signer_name' => 'nullable|string|max:150',
            'signer_nip' => 'nullable|string|max:50',
            'signer_position' => 'nullable|string|max:150',
            'work_unit' => 'nullable|string|max:150',
            'institution' => 'nullable|string|max:150',
            'document_source' => 'required|in:upload,create_naskah',
            'pdf_file' => 'required_if:document_source,upload|nullable|file|mimes:pdf|max:15360',
            'letter_content' => 'required_if:document_source,create_naskah|nullable|string|max:5000',
            'notes' => 'nullable|string|max:500',
        ], [
            'letter_number.required' => 'Nomor surat resmi wajib diisi.',
            'letter_title.required' => 'Perihal atau judul surat wajib diisi.',
            'pdf_file.required_if' => 'Berkas PDF surat wajib diunggah.',
            'pdf_file.mimes' => 'Berkas yang diunggah harus berupa dokumen PDF.',
            'pdf_file.max' => 'Ukuran berkas PDF maksimal 15 MB.',
            'letter_content.required_if' => 'Isi naskah dinas wajib diisi jika membuat naskah surat langsung.',
        ]);

        $profile = Profile::first();
        $enteredPin = (string) $request->input('tte_pin');

        if (! Profile::checkTtePin($profile, $enteredPin)) {
            return back()->with('error', 'PIN Otorisasi TTE Camat salah atau belum diisi. Penerbitan tanda tangan elektronik dibatalkan demi keamanan.')->withInput();
        }

        // 1. Identitas Penandatangan Resmi
        $signerName = ($validated['signer_name'] ?? null) ?: ($profile?->camat_name ?: 'Cakke, S.Kom');
        $signerNip = ($validated['signer_nip'] ?? null) ?: ($profile?->camat_nip ?: '198105142006041014');
        $signerPosition = ($validated['signer_position'] ?? null) ?: 'Camat Mallusetasi';
        $workUnit = ($validated['work_unit'] ?? null) ?: 'Kecamatan Mallusetasi';
        $institution = ($validated['institution'] ?? null) ?: 'Pemerintah Kabupaten Barru';

        // 2. Tentukan ID TTE Unik Mandiri
        $tteId = ElectronicSignature::generateUniqueTteId();
        $signedAt = now();

        // 3. Generate QR Code TTE beresolusi tinggi yang mengarah ke URL verifikasi publik
        $verificationUrl = route('verify-tte', ['hash' => $tteId]);
        $qrCodeSvg = QrCode::format('svg')
            ->size(110)
            ->errorCorrection('H')
            ->margin(1)
            ->generate($verificationUrl);

        $qrCodeBase64 = 'data:image/svg+xml;base64,' . base64_encode($qrCodeSvg);

        // Logo Barru Base64 untuk memastikan rendering sempurna di DomPDF
        $logoPath = public_path('images/logo-barru.png');
        $logoBase64 = '';
        if (file_exists($logoPath)) {
            $logoBase64 = 'data:image/png;base64,' . base64_encode(file_get_contents($logoPath));
        }

        $signedDirectory = 'tte_documents/signed';
        if (! Storage::disk('public')->exists($signedDirectory)) {
            Storage::disk('public')->makeDirectory($signedDirectory);
        }

        $signedFileName = "{$signedDirectory}/{$tteId}.pdf";
        $originalPath = null;

        if ($validated['document_source'] === 'upload' && $request->hasFile('pdf_file')) {
            // Simpan berkas asli
            $originalDirectory = 'tte_documents/original';
            if (! Storage::disk('public')->exists($originalDirectory)) {
                Storage::disk('public')->makeDirectory($originalDirectory);
            }
            $uploadedPdf = $request->file('pdf_file');
            $originalFileName = "{$originalDirectory}/{$tteId}_original." . $uploadedPdf->getClientOriginalExtension();
            Storage::disk('public')->putFileAs($originalDirectory, $uploadedPdf, "{$tteId}_original.pdf");
            $originalPath = "{$originalDirectory}/{$tteId}_original.pdf";

            // Render Lembar Pengesahan TTE (Certificate of Signing Annex)
            $pdf = Pdf::loadView('pdf.tte_certificate_annex', [
                'tteId' => $tteId,
                'letterNumber' => $validated['letter_number'],
                'letterTitle' => $validated['letter_title'],
                'applicantName' => $validated['applicant_name'] ?? 'Masyarakat / Pihak Pemohon',
                'applicantNik' => $validated['applicant_nik'] ?? '-',
                'signerName' => $signerName,
                'signerPosition' => $signerPosition,
                'signerNip' => $signerNip,
                'workUnit' => $workUnit,
                'institution' => $institution,
                'signedAt' => $signedAt->translatedFormat('d F Y, H:i:s') . ' WITA',
                'signedAtDate' => $signedAt->translatedFormat('d F Y'),
                'qrCode' => $qrCodeBase64,
                'logoBase64' => $logoBase64,
                'verificationUrl' => $verificationUrl,
                'notes' => $validated['notes'] ?? null,
                'originalFileName' => $uploadedPdf->getClientOriginalName(),
            ])
            ->setPaper('a4', 'portrait')
            ->setOption(['isHtml5ParserEnabled' => true, 'isRemoteEnabled' => true, 'defaultFont' => 'Times-Roman']);

            Storage::disk('public')->put($signedFileName, $pdf->output());
        } else {
            // Render Naskah Dinas Resmi Kecamatan Mallusetasi
            $pdf = Pdf::loadView('pdf.official_generic_letter', [
                'tteId' => $tteId,
                'letterNumber' => $validated['letter_number'],
                'letterTitle' => $validated['letter_title'],
                'applicantName' => $validated['applicant_name'] ?? 'Masyarakat / Pihak Terkait',
                'letterContent' => $validated['letter_content'] ?? '',
                'signerName' => $signerName,
                'signerPosition' => $signerPosition,
                'signerNip' => $signerNip,
                'workUnit' => $workUnit,
                'institution' => $institution,
                'signedAt' => $signedAt->translatedFormat('d F Y, H:i:s') . ' WITA',
                'signedAtDate' => $signedAt->translatedFormat('d F Y'),
                'qrCode' => $qrCodeBase64,
                'logoBase64' => $logoBase64,
                'verificationUrl' => $verificationUrl,
                'notes' => $validated['notes'] ?? null,
            ])
            ->setPaper('a4', 'portrait')
            ->setOption(['isHtml5ParserEnabled' => true, 'isRemoteEnabled' => true, 'defaultFont' => 'Times-Roman']);

            Storage::disk('public')->put($signedFileName, $pdf->output());
        }

        // 4. Hitung nilai SHA-256 riil dari dokumen yang telah diterbitkan
        $fullSignedPath = Storage::disk('public')->path($signedFileName);
        $realSha256Hash = hash_file('sha256', $fullSignedPath);
        $fileSize = file_exists($fullSignedPath) ? filesize($fullSignedPath) : strlen($pdf->output());

        // 5. Simpan rekaman TTE permanen ke database
        $signature = ElectronicSignature::create([
            'tte_id' => $tteId,
            'letter_number' => $validated['letter_number'],
            'letter_title' => $validated['letter_title'],
            'applicant_name' => $validated['applicant_name'] ?? null,
            'applicant_nik' => $validated['applicant_nik'] ?? null,
            'signer_name' => $signerName,
            'signer_position' => $signerPosition,
            'signer_nip' => $signerNip,
            'work_unit' => $workUnit,
            'institution' => $institution,
            'signed_at' => $signedAt,
            'sha256_hash' => $realSha256Hash,
            'file_size' => $fileSize,
            'pdf_path' => $signedFileName,
            'original_pdf_path' => $originalPath,
            'verification_url' => $verificationUrl,
            'status' => 'valid',
            'certification_authority' => 'Pemerintah Kabupaten Barru',
            'notes' => $validated['notes'] ?? null,
        ]);

        return redirect()->route('admin.tte.index')
            ->with('success', "Dokumen surat berhasil ditandatangani secara elektronik (TTE)! ID TTE: {$signature->tte_id}. Berkas PDF siap diunduh dan diverifikasi.");
    }

    /**
     * Unduh berkas PDF resmi yang telah ditandatangani TTE
     */
    public function downloadPdf(string $id): BinaryFileResponse|RedirectResponse
    {
        if (! session('tte_access_unlocked', false)) {
            return redirect()->route('admin.tte.index')
                ->with('tte_access_error', 'Silakan masukkan 6 digit PIN otorisasi TTE terlebih dahulu.');
        }

        $signature = ElectronicSignature::where('id_signature', $id)
            ->orWhere('tte_id', $id)
            ->orWhere('sha256_hash', $id)
            ->firstOrFail();

        if (! $signature->pdf_path || ! Storage::disk('public')->exists($signature->pdf_path)) {
            return back()->with('error', 'Berkas PDF resmi dokumen ini tidak ditemukan di media penyimpanan.');
        }

        $filePath = Storage::disk('public')->path($signature->pdf_path);
        $safeName = Str::slug($signature->letter_title ?: 'Surat_TTE');
        $fileName = "TTE_{$signature->tte_id}_{$safeName}.pdf";

        return response()->download($filePath, $fileName);
    }

    /**
     * Cabut / Batalkan Tanda Tangan Elektronik jika terdapat pembatalan dinas
     */
    public function revoke(Request $request, string $id): RedirectResponse
    {
        $request->validate([
            'revocation_reason' => 'required|string|max:500',
            'tte_pin' => 'required|string|digits:6',
        ], [
            'revocation_reason.required' => 'Alasan pencabutan status TTE wajib diisi.',
            'tte_pin.required' => 'PIN otorisasi TTE wajib diisi untuk mencabut tanda tangan.',
            'tte_pin.digits' => 'PIN otorisasi TTE harus 6 digit angka.',
        ]);

        $profile = Profile::first();
        $enteredPin = (string) $request->input('tte_pin');

        if (! Profile::checkTtePin($profile, $enteredPin)) {
            return back()->with('error', 'PIN Otorisasi TTE Camat salah. Pencabutan tanda tangan elektronik dibatalkan demi keamanan.');
        }

        $signature = ElectronicSignature::where('id_signature', $id)
            ->orWhere('tte_id', $id)
            ->firstOrFail();

        $signature->status = 'revoked';
        $signature->revoked_at = now();
        $signature->revocation_reason = $request->revocation_reason;
        $signature->save();

        session(['tte_access_just_unlocked' => true]);

        return back()->with('success', "Status TTE dokumen {$signature->tte_id} berhasil dicabut dan ditandai tidak berlaku.");
    }
}
