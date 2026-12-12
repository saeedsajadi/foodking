<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Support\Facades\Cache;

class SitemapController extends Controller
{
    public function __invoke()
    {
        $xml = Cache::rememberForever('site.sitemap', function () {
            $urls = collect([
                ['loc' => url('/'), 'lastmod' => now()->toAtomString()],
            ])->merge(
                Product::query()->published()->orderBy('updated_at', 'desc')->get()->map(fn (Product $product) => [
                    'loc' => $product->url(),
                    'lastmod' => $product->updated_at->toAtomString(),
                ])
            );

            $body = '<?xml version="1.0" encoding="UTF-8"?>'."\n";
            $body .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">'."\n";
            foreach ($urls as $url) {
                $body .= '  <url><loc>'.e($url['loc']).'</loc><lastmod>'.e($url['lastmod']).'</lastmod></url>'."\n";
            }
            $body .= '</urlset>';

            return $body;
        });

        return response($xml, 200, ['Content-Type' => 'application/xml; charset=UTF-8']);
    }
}
