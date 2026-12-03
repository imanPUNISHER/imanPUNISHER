<?php

namespace App\Models;

use App\Models\Concerns\HasEnglishCopy;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Cache;

class Page extends Model
{
    use HasEnglishCopy;

    protected $fillable = [
        'slug',
        'title',
        'title_en',
        'body',
        'body_en',
        'meta_title',
        'meta_title_en',
        'meta_description',
        'meta_description_en',
        'updated_by',
    ];

    protected static function booted(): void
    {
        static::saved(fn () => Cache::forget('site.sitemap'));
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function editor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
}
