<?php

namespace App\Models;

use App\Models\Concerns\ClearsSiteCache;
use Illuminate\Database\Eloquent\Model;

class HeroSetting extends Model
{
    use ClearsSiteCache;

    protected $fillable = ['autoplay_seconds', 'scroll_label'];

    protected $casts = ['autoplay_seconds' => 'integer'];

    public static function current(): self
    {
        return static::query()->firstOrCreate([], ['autoplay_seconds' => 5, 'scroll_label' => 'Scroll']);
    }
}
