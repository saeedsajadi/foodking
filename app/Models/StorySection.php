<?php

namespace App\Models;

use App\Models\Concerns\ClearsSiteCache;
use App\Models\Concerns\HasMedia;
use Illuminate\Database\Eloquent\Model;

class StorySection extends Model
{
    use ClearsSiteCache;
    use HasMedia;

    protected $fillable = [
        'eyebrow', 'heading', 'heading_accent', 'body_primary', 'body_secondary',
        'quote', 'badge_title', 'badge_subtitle', 'image_alt',
    ];

    public static function current(): self
    {
        return static::query()->firstOrCreate([]);
    }
}
