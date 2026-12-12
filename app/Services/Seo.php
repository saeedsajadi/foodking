<?php

namespace App\Services;

use App\Models\Product;
use App\Models\SiteSetting;

class Seo
{
    public function home(): array
    {
        $settings = SiteSetting::current();
        $logo = $settings->logoUrl();
        $ogImage = $settings->ogImageUrl();

        return [
            'title' => $settings->seo_title ?: $settings->site_name,
            'description' => $settings->seo_description ?: $settings->tagline,
            'keywords' => $settings->seo_keywords ?? [],
            'canonical' => url('/'),
            'ogTitle' => $settings->og_title ?: $settings->seo_title,
            'ogDescription' => $settings->og_description ?: $settings->seo_description,
            'ogImage' => $ogImage ? url($ogImage) : null,
            'ogType' => 'website',
            'jsonLd' => array_values(array_filter([
                [
                    '@context' => 'https://schema.org',
                    '@type' => 'Organization',
                    'name' => $settings->site_name,
                    'url' => url('/'),
                    'logo' => $logo ? url($logo) : null,
                    'email' => $settings->contact_email,
                    'telephone' => $settings->contact_phone,
                ],
                [
                    '@context' => 'https://schema.org',
                    '@type' => 'WebSite',
                    'name' => $settings->site_name,
                    'url' => url('/'),
                ],
            ])),
        ];
    }

    public function product(Product $product): array
    {
        $settings = SiteSetting::current();
        $product->loadMissing(['category', 'media']);
        $images = collect([$product->imageUrl()])
            ->merge($product->gallery()->map(fn ($media) => $media->url()))
            ->filter()
            ->map(fn ($url) => url($url))
            ->unique()
            ->values()
            ->all();

        $additional = [];
        foreach ($product->detailRows() as $label => $value) {
            $additional[] = [
                '@type' => 'PropertyValue',
                'name' => $label,
                'value' => $value,
            ];
        }

        $jsonLd = [
            [
                '@context' => 'https://schema.org',
                '@type' => 'Product',
                'name' => $product->name,
                'description' => $product->description,
                'image' => $images,
                'sku' => $product->slug,
                'category' => $product->category->name,
                'brand' => [
                    '@type' => 'Brand',
                    'name' => $settings->site_name,
                ],
                'url' => $product->url(),
            ],
            [
                '@context' => 'https://schema.org',
                '@type' => 'BreadcrumbList',
                'itemListElement' => [
                    ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => url('/')],
                    ['@type' => 'ListItem', 'position' => 2, 'name' => 'Catalog', 'item' => url('/#catalog')],
                    ['@type' => 'ListItem', 'position' => 3, 'name' => $product->name, 'item' => $product->url()],
                ],
            ],
        ];

        if ($additional) {
            $jsonLd[0]['additionalProperty'] = $additional;
        }

        return [
            'title' => $product->seoTitle(),
            'description' => $product->seoDescription(),
            'keywords' => array_values(array_filter([
                $product->name,
                $product->category->name,
                $settings->site_name,
                $product->origin,
            ])),
            'canonical' => $product->url(),
            'ogTitle' => $product->seoTitle(),
            'ogDescription' => $product->seoDescription(),
            'ogImage' => $images[0] ?? ($settings->ogImageUrl() ? url($settings->ogImageUrl()) : null),
            'ogType' => 'product',
            'jsonLd' => $jsonLd,
        ];
    }
}
