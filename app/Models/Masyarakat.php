<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Masyarakat extends Model
{
    use HasFactory, HasUuids;

    protected $table = 'masyarakat';
    protected $primaryKey = 'id_masyarakat';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'id_masyarakat',
        'user_id',
        'nik',
        'foto_ktp',
        'status_verifikasi',
        'verified_at',
        'catatan_verifikasi',
    ];

    public function getIdAttribute(): ?string
    {
        return $this->attributes['id_masyarakat'] ?? null;
    }

    public function setIdAttribute($value): void
    {
        $this->attributes['id_masyarakat'] = $value;
    }

    protected function casts(): array
    {
        return [
            'verified_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (Masyarakat $model) {
            if (empty($model->id_masyarakat)) {
                $model->id_masyarakat = (string) \Illuminate\Support\Str::uuid();
            }
            if (empty($model->status_verifikasi)) {
                $model->status_verifikasi = 'perlu_validasi';
            }
        });
    }

    /**
     * Relasi ke entitas User (1 ke 1)
     * FK: user_id
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id', 'id_user');
    }

    /**
     * Relasi ke entitas Surat (1 ke N)
     * FK: masyarakat_id pada tabel surat
     */
    public function surat(): HasMany
    {
        return $this->hasMany(Surat::class, 'masyarakat_id', 'id_masyarakat');
    }

    /**
     * Relasi ke entitas Pengaduan (1 ke N)
     * FK: masyarakat_id pada tabel pengaduan
     */
    public function pengaduan(): HasMany
    {
        return $this->hasMany(Pengaduan::class, 'masyarakat_id', 'id_masyarakat');
    }

    public function isVerified(): bool
    {
        return $this->status_verifikasi === 'terverifikasi';
    }

    public function isPending(): bool
    {
        return $this->status_verifikasi !== 'terverifikasi';
    }

    /**
     * URL publik foto KTP yang aman terhadap format path 'ktp/...' maupun '/storage/ktp/...'.
     */
    public function getFotoKtpUrlAttribute(): ?string
    {
        $path = trim((string) ($this->attributes['foto_ktp'] ?? ''));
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
}
