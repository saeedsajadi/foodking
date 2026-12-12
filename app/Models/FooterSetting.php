<?php

namespace App\Models;

use App\Models\Concerns\ClearsSiteCache;
use Illuminate\Database\Eloquent\Model;

class FooterSetting extends Model
{
    use ClearsSiteCache;

    protected $fillable = ['about', 'explore_heading', 'contact_heading', 'copyright_text'];

    public static function current(): self
    {
        return static::query()->firstOrCreate([], [
            'explore_heading' => 'Explore',
            'contact_heading' => 'Get in Touch',
            'copyright_text' => '© {year} Food King. All rights reserved.',
        ]);
    }

    public function copyright(): string
    {
        return str_replace('{year}', (string) now()->year, $this->copyright_text);
    }
}
