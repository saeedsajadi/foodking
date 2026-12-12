<?php

namespace App\Models;

use App\Models\Concerns\ClearsSiteCache;
use App\Models\Concerns\HasMedia;
use Illuminate\Database\Eloquent\Model;

class SiteSetting extends Model
{
    use ClearsSiteCache;
    use HasMedia;

    protected $fillable = [
        'site_name', 'tagline', 'logo_alt', 'contact_email', 'contact_phone',
        'contact_phone_href', 'contact_hours', 'header_cta_label', 'header_cta_href',
        'seo_title', 'seo_description', 'seo_keywords', 'og_title', 'og_description', 'timezone',
    ];

    protected $casts = [
        'seo_keywords' => 'array',
    ];

    public static function current(): self
    {
        return static::query()->firstOrCreate([], [
            'site_name' => 'Food King',
            'tagline' => 'Pure. Premium. Perfect.',
            'logo_alt' => 'Food King crest',
            'contact_email' => 'hello@foodking.example',
            'contact_phone' => '+98 (00) 000 0000',
            'contact_phone_href' => 'tel:+9800000000',
            'contact_hours' => 'Sun–Thu, 08:00–17:00 IRST',
            'header_cta_label' => 'Request a Quote',
            'header_cta_href' => '#wholesale',
            'seo_title' => 'Food King — Premium Food Products',
            'seo_description' => 'Food King is a premium food products house — pure, premium, perfect. From our signature Persian dates to pickles and new categories to come, we supply importers, distributors, and gourmet retailers worldwide.',
            'seo_keywords' => ['Food King', 'premium food products', 'Persian dates', 'wholesale food supplier', 'pickles', 'food export', 'Mazafati', 'Piarom'],
            'og_title' => 'Food King — Premium Food Products',
            'og_description' => 'Pure. Premium. Perfect. Food King supplies premium food products for international wholesale buyers, importers, and gourmet retailers.',
            'timezone' => 'Asia/Tehran',
        ]);
    }

    public function logoUrl(): ?string
    {
        return $this->mediaUrl('logo', 'card', asset('images/fk-emblem-transparent.png'));
    }

    public function ogImageUrl(): ?string
    {
        return $this->mediaUrl('og_image', 'web') ?? $this->logoUrl();
    }

    public function faviconUrl(): ?string
    {
        return $this->mediaUrl('favicon') ?? asset('images/fk-emblem-transparent.png');
    }
}
