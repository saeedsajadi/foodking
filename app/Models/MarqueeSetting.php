<?php

namespace App\Models;

use App\Models\Concerns\ClearsSiteCache;
use Illuminate\Database\Eloquent\Model;

class MarqueeSetting extends Model
{
    use ClearsSiteCache;

    protected $fillable = ['speed_seconds', 'is_active'];

    protected $casts = ['speed_seconds' => 'integer', 'is_active' => 'boolean'];

    public static function current(): self
    {
        return static::query()->firstOrCreate([], ['speed_seconds' => 45, 'is_active' => true]);
    }
}
