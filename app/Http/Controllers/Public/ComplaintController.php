<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Complaint;
use App\Models\Village;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ComplaintController extends Controller
{
    public function index(Request $request): View
    {
        $villages = Village::orderByRaw("CASE WHEN type = 'Kelurahan' THEN 1 ELSE 2 END")->orderBy('name', 'asc')->get();
        $ticketSearch = $request->input('ticket');
        $searchedComplaint = null;

        if ($ticketSearch) {
            $searchedComplaint = Complaint::with('village')
                ->where('ticket_number', trim($ticketSearch))
                ->first();
        }

        $recentPublicComplaints = Complaint::with('village')
            ->whereIn('status', ['read', 'followed_up'])
            ->latest('updated_at')
            ->take(5)
            ->get();

        $user = auth()->user();

        return view('public.complaints.index', compact('villages', 'searchedComplaint', 'ticketSearch', 'recentPublicComplaints', 'user'));
    }

    public function store(Request $request): RedirectResponse
    {
        // Resolusi village_id jika dikirimkan sebagai kode wilayah Kemendagri dari API emsifa (10 digit)
        $villageInput = $request->input('village_id');
        if ($villageInput && strlen((string)$villageInput) > 5) {
            $matchedVillage = Village::where('code', (string)$villageInput)->first();
            if ($matchedVillage) {
                $request->merge(['village_id' => $matchedVillage->id_village]);
            }
        }

        if (! app(\App\Services\TurnstileService::class)->verify($request)) {
            return back()->withInput()->withErrors([
                'cf-turnstile-response' => 'Verifikasi keamanan Cloudflare Turnstile gagal atau belum diselesaikan.',
            ]);
        }

        $user = auth()->user();

        $category = $request->input('category');
        $isAttachmentRequired = Complaint::isAttachmentRequired($category);

        $validated = $request->validate([
            'sender_name' => 'required|string|max:150',
            'phone' => 'nullable|string|max:30',
            'village_id' => 'required|exists:villages,id_village',
            'category' => 'nullable|string|max:100',
            'location' => 'nullable|string|max:200',
            'review_content' => 'required|string|max:3000',
            'evidence_photo' => ($isAttachmentRequired ? 'required' : 'nullable') . '|file|mimes:jpeg,png,jpg,webp,pdf|max:5120',
        ], [
            'evidence_photo.required' => 'Untuk kategori "' . ($category ?: 'terpilih') . '", Anda wajib mengunggah foto atau dokumen bukti pendukung.',
            'evidence_photo.file' => 'Berkas lampiran harus berupa dokumen atau gambar yang valid.',
            'evidence_photo.mimes' => 'Format berkas lampiran harus berupa JPG, PNG, WEBP, atau PDF.',
            'evidence_photo.max' => 'Ukuran berkas lampiran maksimal 5 MB.',
        ]);

        $year = date('Y');
        $random = strtoupper(substr(bin2hex(random_bytes(2)), 0, 4));
        $ticketNumber = "ADU-{$year}-{$random}";

        while (Complaint::where('ticket_number', $ticketNumber)->exists()) {
            $random = strtoupper(substr(bin2hex(random_bytes(2)), 0, 4));
            $ticketNumber = "ADU-{$year}-{$random}";
        }

        $photoPath = null;
        if ($request->hasFile('evidence_photo')) {
            $photoPath = $request->file('evidence_photo')->store('complaints', 'public');
        }

        $complaint = Complaint::create([
            'user_id' => $user ? ($user->id_user ?? $user->id) : null,
            'ticket_number' => $ticketNumber,
            'sender_name' => $validated['sender_name'],
            'phone' => $request->input('phone') ?: ($user?->no_wa ?? '-'),
            'village_id' => $validated['village_id'],
            'category' => $request->input('category') ?: 'Pengaduan Umum',
            'location' => $request->input('location') ?: '-',
            'review_content' => $validated['review_content'],
            'evidence_photo' => $photoPath,
            'status' => 'unread',
        ]);

        if ($user) {
            try {
                \App\Models\ActivityLog::record(
                    'Pengaduan',
                    'Pengiriman Pengaduan',
                    "Mengirim laporan pengaduan kategori {$complaint->category} (Tiket: {$complaint->ticket_number})",
                    'Sukses',
                    $user
                );
            } catch (\Throwable $e) {
                \Illuminate\Support\Facades\Log::warning('[ActivityLog] Gagal catat pengaduan: ' . $e->getMessage());
            }
        }

        // Kirim notifikasi WhatsApp via Fonnte
        try {
            app(\App\Services\FonnteWhatsappService::class)->sendComplaintSubmitted($complaint);
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::warning('[Fonnte WA] Gagal kirim notifikasi pengaduan diajukan: ' . $e->getMessage());
        }

        return redirect()->route('complaints.index', ['ticket' => $complaint->ticket_number])
            ->with('success', "Laporan pengaduan Anda berhasil dikirim dengan Nomor Tiket {$complaint->ticket_number}! Simpan Nomor Tiket Anda untuk memantau tindak lanjut.");
    }
}
