<?php

namespace App\Models;

use App\Models\Concerns\ClearsSiteCache;
use Illuminate\Database\Eloquent\Model;

class CatalogSetting extends Model
{
    use ClearsSiteCache;

    protected $fillable = [
        'eyebrow', 'heading', 'heading_accent', 'body', 'featured_filter_label',
        'all_filter_label', 'product_cta_label', 'empty_state_text',
    ];

    public static function current(): self
    {
        return static::query()->firstOrCreate([], [
            'featured_filter_label' => 'Featured',
            'all_filter_label' => 'All Products',
            'product_cta_label' => 'Enquire',
        ]);
    }
}
