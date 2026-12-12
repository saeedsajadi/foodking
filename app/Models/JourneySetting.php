<?php

namespace App\Models;

use App\Models\Concerns\ClearsSiteCache;
use Illuminate\Database\Eloquent\Model;

class JourneySetting extends Model
{
    use ClearsSiteCache;

    protected $fillable = ['eyebrow', 'heading', 'note'];

    public static function current(): self
    {
        return static::query()->firstOrCreate([]);
    }
}
