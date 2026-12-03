<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;

class Skill extends Model
{
    protected $fillable = [
        'name',
        'level',
        'sort_order',
        'is_visible',
    ];

    protected function casts(): array
    {
        return [
            'level' => 'integer',
            'is_visible' => 'boolean',
        ];
    }

    protected static function booted(): void
    {
        $forget = function (): void {
            Cache::forget('site.skills');
        };

        static::saved($forget);
        static::deleted($forget);
    }

    /**
     * @return Collection<int, self>
     */
    public static function visible(): Collection
    {
        $query = fn () => static::query()
            ->where('is_visible', true)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        if (app()->runningUnitTests()) {
            return $query();
        }

        return Cache::remember('site.skills', 3600, $query);
    }
}
