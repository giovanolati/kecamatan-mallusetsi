<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LetterRequest extends Model
{
    use HasFactory, HasUuids;

    protected $primaryKey = 'id_letter_request';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'id_letter_request',
        'user_id',
        'tracking_code',
        'service_type',
        'sub_type_note',
        'applicant_name',
        'nik',
        'birth_place',
        'birth_date',
        'religion',
        'job',
        'address',
        'marriage_location',
        'facility_type',
        'usage_date',
        'usage_time',
        'facility_location',
        'purpose_description',
        'reference_number',
        'reference_date',
        'form_data',
        'village_id',
        'phone_number',
        'status',
        'rejection_reason',
        'revision_notes',
        'letter_number',
        'pdf_file_path',
        'google_drive_file_id',
        'google_drive_file_url',
        'google_drive_synced_at',
        'tte_hash',
        'approved_at',
        'admin_notes',
    ];

    public function getIdAttribute(): ?string
    {
        return $this->attributes['id_letter_request'] ?? null;
    }

    public function setIdAttribute($value): void
    {
        $this->attributes['id_letter_request'] = $value;
    }

    protected function casts(): array
    {
        return [
            'birth_date' => 'date',
            'approved_at' => 'datetime',
            'google_drive_synced_at' => 'datetime',
            'form_data' => 'array',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id', 'id_user');
    }

    public function village(): BelongsTo
    {
        return $this->belongsTo(Village::class, 'village_id', 'id_village');
    }

    public function electronicSignature(): \Illuminate\Database\Eloquent\Relations\HasOne
    {
        return $this->hasOne(ElectronicSignature::class, 'letter_request_id', 'id_letter_request')->latestOfMany('id_signature');
    }

    public function electronicSignatures(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(ElectronicSignature::class, 'letter_request_id', 'id_letter_request');
    }

    public function getServiceTypeLabelAttribute(): string
    {
        return match ($this->service_type) {
            'rekomendasi_nikah' => 'Surat Rekomendasi Nikah',
            'izin_fasilitas_umum' => 'Surat Izin Pemakaian Fasilitas Umum',
            default => ucwords(str_replace('_', ' ', (string) $this->service_type)),
        };
    }

    public function getReferenceNumberAttribute(): ?string
    {
        return $this->form_data['reference_number'] ?? null;
    }

    public function setReferenceNumberAttribute($value): void
    {
        $formData = $this->form_data ?? [];
        $formData['reference_number'] = $value;
        $this->form_data = $formData;
    }

    public function getReferenceDateAttribute(): ?string
    {
        return $this->form_data['reference_date'] ?? null;
    }

    public function setReferenceDateAttribute($value): void
    {
        $formData = $this->form_data ?? [];
        $formData['reference_date'] = $value;
        $this->form_data = $formData;
    }

    public function getStatusBadgeAttribute(): array
    {
        return match ($this->status) {
            'pending' => ['label' => 'Menunggu Verifikasi', 'class' => 'bg-amber-100 text-amber-800 border-amber-300'],
            'processing' => ['label' => 'Sedang Diproses', 'class' => 'bg-blue-100 text-blue-800 border-blue-300'],
            'completed' => ['label' => 'Selesai & Disetujui', 'class' => 'bg-emerald-100 text-emerald-800 border-emerald-300'],
            'rejected' => ['label' => 'Ditolak / Revisi', 'class' => 'bg-rose-100 text-rose-800 border-rose-300'],
            default => ['label' => $this->status, 'class' => 'bg-gray-100 text-gray-800 border-gray-300'],
        };
    }

    public function getActiveRejectionReasonAttribute(): ?string
    {
        if (!empty($this->rejection_reason)) {
            return $this->rejection_reason;
        }

        // Backward compatibility jika sebelumnya tersimpan di admin_notes saat status rejected
        if ($this->status === 'rejected' && !empty($this->admin_notes)) {
            return $this->admin_notes;
        }

        return null;
    }

    public function isGenerated(): bool
    {
        return $this->status === 'completed' || !empty($this->tte_hash);
    }

    public function getAttachmentPathAttribute(): ?string
    {
        $fromFormData = $this->form_data['attachment_path'] ?? null;
        if (!empty($fromFormData)) {
            return $fromFormData;
        }

        $pdfPath = (string) ($this->pdf_file_path ?? '');
        if ($pdfPath !== '' && str_starts_with(ltrim($pdfPath, '/'), 'letter_attachments/')) {
            return $pdfPath;
        }

        return null;
    }

    public function getAttachmentUrlAttribute(): ?string
    {
        $path = trim((string) ($this->attachment_path ?? ''));
        if ($path === '') {
            return null;
        }

        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return $path;
        }

        $clean = ltrim($path, '/');
        if (str_starts_with($clean, 'storage/')) {
            return asset($clean);
        }

        return asset('storage/' . $clean);
    }

    public function getAttachmentExtensionAttribute(): string
    {
        $path = (string) ($this->attachment_path ?? '');
        return strtolower(pathinfo($path, PATHINFO_EXTENSION));
    }
}
