<?php

namespace App\Models;

use App\Models\Concerns\HasEnglishCopy;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Portfolio extends Model
{
    use HasEnglishCopy;

    protected $fillable = [
        'title',
        'title_en',
        'slug',
        'excerpt',
        'excerpt_en',
        'description',
        'description_en',
        'client_name',
        'client_name_en',
        'project_url',
        'cover_path',
        'technologies',
        'is_featured',
        'is_published',
        'sort_order',
        'completed_on',
    ];

    protected function casts(): array
    {
        return [
            'technologies' => 'array',
            'is_featured' => 'boolean',
            'is_published' => 'boolean',
            'completed_on' => 'date',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    protected static function booted(): void
    {
        static::saved(fn () => Cache::forget('site.sitemap'));

        static::deleted(function (self $portfolio): void {
            Cache::forget('site.sitemap');
            if (is_string($portfolio->cover_path) && $portfolio->cover_path !== '') {
                Storage::disk('public')->delete($portfolio->cover_path);
            }
        });
    }

    public static function uniqueSlug(string $title, ?string $preferred = null, ?int $ignoreId = null): string
    {
        $base = Str::slug($preferred !== null && trim($preferred) !== '' ? $preferred : $title);
        if ($base === '') {
            $base = 'project';
        }

        $slug = $base;
        $suffix = 2;

        while (static::query()
            ->where('slug', $slug)
            ->when($ignoreId, fn ($query) => $query->whereKeyNot($ignoreId))
            ->exists()) {
            $slug = $base.'-'.$suffix;
            $suffix++;
        }

        return $slug;
    }

    public function coverUrl(): ?string
    {
        if (! is_string($this->cover_path) || $this->cover_path === '' || str_contains($this->cover_path, '..')) {
            return null;
        }

        return asset('storage/'.$this->cover_path);
    }
}
