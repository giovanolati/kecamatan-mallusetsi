<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class Post extends Model
{
    use HasFactory, HasUuids;

    protected $primaryKey = 'id_post';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'id_post',
        'title',
        'slug',
        'category',
        'ringkasan',
        'content',
        'thumbnail',
        'gambar_pendukung',
        'tanggal_kegiatan',
        'lokasi_kegiatan',
        'penyelenggara',
        'sumber',
        'sorotan',
        'rincian',
        'is_published',
        'views',
        'author_id',
        'published_at',
    ];

    public function getIdAttribute(): ?string
    {
        return $this->attributes['id_post'] ?? null;
    }

    public function setIdAttribute($value): void
    {
        $this->attributes['id_post'] = $value;
    }

    protected function casts(): array
    {
        return [
            'is_published' => 'boolean',
            'views' => 'integer',
            'published_at' => 'datetime',
            'tanggal_kegiatan' => 'date',
            'gambar_pendukung' => 'array',
            'sorotan' => 'array',
            'rincian' => 'array',
        ];
    }

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($post) {
            if (empty($post->slug)) {
                $baseSlug = Str::slug($post->title);
                $slug = $baseSlug;
                $counter = 1;
                while (static::where('slug', $slug)->exists()) {
                    $slug = "{$baseSlug}-{$counter}";
                    $counter++;
                }
                $post->slug = $slug;
            }

            if (empty($post->published_at) && $post->is_published) {
                $post->published_at = now();
            }
        });
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'author_id', 'id_user');
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true)->orderBy('published_at', 'desc');
    }

    public function getAuthorNameAttribute(): string
    {
        try {
            return $this->author?->nama ?: $this->author?->name ?: 'Administrator Kecamatan';
        } catch (\Throwable $e) {
            return 'Administrator Kecamatan';
        }
    }

    public function getThumbnailUrlAttribute(): string
    {
        if (!empty($this->thumbnail)) {
            if (Str::startsWith($this->thumbnail, ['http://', 'https://'])) {
                return $this->thumbnail;
            }
            return asset('storage/' . $this->thumbnail);
        }

        return 'https://images.unsplash.com/photo-1497215728101-856f4ea42174?auto=format&fit=crop&w=800&q=80';
    }

    public function getGambarUrlAttribute(): string
    {
        return $this->thumbnail_url;
    }

    /**
     * Mengembalikan daftar gambar pendukung yang sudah diformat dengan URL dan caption.
     */
    public function getGambarPendukungListAttribute(): array
    {
        $raw = $this->gambar_pendukung ?? [];
        if (!is_array($raw)) {
            return [];
        }

        $list = [];
        foreach ($raw as $item) {
            if (empty($item)) continue;

            if (is_string($item)) {
                $path = $item;
                $caption = '';
            } else {
                $path = $item['path'] ?? $item['url'] ?? '';
                $caption = $item['caption'] ?? $item['keterangan'] ?? '';
            }

            if (empty($path)) continue;

            if (Str::startsWith($path, ['http://', 'https://'])) {
                $url = $path;
            } else {
                $url = asset('storage/' . $path);
            }

            $list[] = [
                'path' => $path,
                'url' => $url,
                'caption' => $caption,
            ];
        }

        return $list;
    }

    public function getHasSupportingImagesAttribute(): bool
    {
        return count($this->gambar_pendukung_list) > 0;
    }

    public function getTotalFotoAttribute(): int
    {
        $count = !empty($this->thumbnail) ? 1 : 0;
        return $count + count($this->gambar_pendukung_list);
    }

    public function getJudulAttribute(): string
    {
        return $this->title ?? '';
    }

    public function setJudulAttribute($value): void
    {
        $this->attributes['title'] = $value;
    }

    public function getRingkasanAttribute(): string
    {
        if (!empty($this->attributes['ringkasan'])) {
            return $this->attributes['ringkasan'];
        }
        return Str::limit(strip_tags($this->content ?? ''), 140);
    }

    public function getIsiAttribute(): string
    {
        return $this->content ?? '';
    }

    public function setIsiAttribute($value): void
    {
        $this->attributes['content'] = $value;
    }

    public function getKategoriAttribute(): string
    {
        return $this->category ?? 'Pemerintahan';
    }

    public function setKategoriAttribute($value): void
    {
        $this->attributes['category'] = $value;
    }

    public function getTanggalTerbitAttribute()
    {
        return $this->published_at ?? $this->created_at;
    }
}
