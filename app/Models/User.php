<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable, HasUuids;

    protected $table = 'users';
    protected $primaryKey = 'id_user';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'id_user',
        'name',
        'nama',
        'alamat_email',
        'email',
        'password',
        'role',
        'no_wa',
        'alamat',
        'tempat_lahir',
        'tanggal_lahir',
        'agama',
        'pekerjaan',
        'desa_kelurahan',
        'rt',
        'rw',
        'google_id',
        'google_drive_connected',
        'google_drive_email',
        'google_drive_access_token',
        'google_drive_refresh_token',
        'google_drive_token_expires_at',
        'google_drive_folder_id',
        'avatar',
    ];

    protected $hidden = [
        'password',
        'remember_token',
        'two_factor_secret',
        'google_drive_access_token',
        'google_drive_refresh_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'tanggal_lahir' => 'date',
            'password' => 'hashed',
            'two_factor_enabled_at' => 'datetime',
            'google_drive_connected' => 'boolean',
            'google_drive_token_expires_at' => 'datetime',
            'google_drive_access_token' => 'encrypted',
            'google_drive_refresh_token' => 'encrypted',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (User $model) {
            if (empty($model->id_user)) {
                $model->id_user = (string) \Illuminate\Support\Str::uuid();
            }
            if (empty($model->nama) && !empty($model->name)) {
                $model->nama = $model->name;
            }
            if (empty($model->name) && !empty($model->nama)) {
                $model->name = $model->nama;
            }
            if (empty($model->alamat_email) && !empty($model->email)) {
                $model->alamat_email = $model->email;
            }
            if (empty($model->email) && !empty($model->alamat_email)) {
                $model->email = $model->alamat_email;
            }
        });
    }

    public function getIdAttribute()
    {
        return $this->attributes['id_user'] ?? ($this->attributes['id'] ?? null);
    }

    public function setIdAttribute($value): void
    {
        $this->attributes['id_user'] = $value;
    }

    public function setNameAttribute($value): void
    {
        $this->attributes['name'] = $value;
        if (empty($this->attributes['nama'])) {
            $this->attributes['nama'] = $value;
        }
    }

    public function setNamaAttribute($value): void
    {
        $this->attributes['nama'] = $value;
        if (empty($this->attributes['name'])) {
            $this->attributes['name'] = $value;
        }
    }

    public function setEmailAttribute($value): void
    {
        $this->attributes['email'] = $value;
        if (empty($this->attributes['alamat_email'])) {
            $this->attributes['alamat_email'] = $value;
        }
    }

    public function setAlamatEmailAttribute($value): void
    {
        $this->attributes['alamat_email'] = $value;
        if (empty($this->attributes['email'])) {
            $this->attributes['email'] = $value;
        }
    }

    public function getNikAttribute(): ?string
    {
        return $this->masyarakat?->nik;
    }

    public function getFotoKtpAttribute(): ?string
    {
        return $this->masyarakat?->foto_ktp;
    }

    public function getStatusVerifikasiAttribute(): string
    {
        return $this->masyarakat?->status_verifikasi ?? 'perlu_validasi';
    }

    public function isVerified(): bool
    {
        return ($this->masyarakat?->status_verifikasi ?? '') === 'terverifikasi';
    }

    /**
     * Relasi ke entitas Masyarakat (1 ke 1)
     * FK: user_id pada tabel masyarakat
     */
    public function masyarakat(): HasOne
    {
        return $this->hasOne(Masyarakat::class, 'user_id', 'id_user');
    }

    /**
     * Relasi ke entitas Admin (1 ke 1)
     * FK: user_id pada tabel admin
     */
    public function admin(): HasOne
    {
        return $this->hasOne(Admin::class, 'user_id', 'id_user');
    }

    /**
     * Relasi ke permohonan surat warga (1 ke banyak)
     */
    public function letterRequests(): HasMany
    {
        return $this->hasMany(LetterRequest::class, 'user_id', 'id_user');
    }

    /**
     * Relasi ke pengaduan warga (1 ke banyak)
     */
    public function complaints(): HasMany
    {
        return $this->hasMany(Complaint::class, 'user_id', 'id_user');
    }

    /**
     * Cek apakah data profil kependudukan warga sudah lengkap untuk pengajuan surat
     */
    public function isProfileComplete(): bool
    {
        return empty($this->getMissingProfileFields());
    }

    /**
     * Dapatkan daftar kolom profil kependudukan yang belum lengkap
     *
     * @return array<string>
     */
    public function getMissingProfileFields(): array
    {
        $missing = [];

        if (empty(trim($this->nama ?: $this->name ?: ''))) {
            $missing[] = 'Nama Lengkap';
        }

        $nik = trim($this->nik ?? '');
        if (empty($nik) || strlen($nik) !== 16 || !ctype_digit($nik)) {
            $missing[] = 'NIK (16 digit angka)';
        }

        if (empty(trim($this->no_wa ?? ''))) {
            $missing[] = 'Nomor WhatsApp';
        }

        if (empty(trim($this->desa_kelurahan ?? ''))) {
            $missing[] = 'Desa / Kelurahan';
        }

        if (empty(trim($this->alamat ?? ''))) {
            $missing[] = 'Alamat Lengkap KTP';
        }

        return $missing;
    }

    /**
     * Cek apakah role user adalah admin
     */
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function hasTwoFactorEnabled(): bool
    {
        return ! empty($this->two_factor_secret) && ! empty($this->two_factor_enabled_at);
    }

    /**
     * Cek apakah role user adalah masyarakat
     */
    public function isMasyarakat(): bool
    {
        return $this->role === 'masyarakat';
    }

    /**
     * Cek apakah user memiliki salah satu dari role yang diberikan
     */
    public function hasRole(string|array $roles): bool
    {
        $roles = (array) $roles;

        return in_array($this->role, $roles, true);
    }

    /**
     * Buat username unik yang tidak pernah sama dengan nama lengkap.
     */
    public static function generateUniqueUsername(string $nama, ?string $email = null): string
    {
        $base = \Illuminate\Support\Str::slug(trim($nama), '_');
        if ($base === '' && ! empty($email)) {
            $localPart = strstr($email, '@', true) ?: $email;
            $base = \Illuminate\Support\Str::slug($localPart, '_');
        }
        if ($base === '') {
            $base = 'warga';
        }
        $base = \Illuminate\Support\Str::limit($base, 20, '');

        do {
            $candidate = $base . '_' . random_int(100, 9999);
        } while (strcasecmp($candidate, trim($nama)) === 0 || self::where('name', $candidate)->exists());

        return $candidate;
    }
}
