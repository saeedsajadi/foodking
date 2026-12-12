<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\CatalogSetting;
use App\Models\Product;
use App\Models\Redirect;
use App\Models\SiteSetting;
use App\Services\Seo;

class ProductController extends Controller
{
    public function show(string $slug, Seo $seo)
    {
        $product = Product::query()->where('slug', $slug)->with(['category', 'media'])->first();

        if (! $product || ! $product->isPublished()) {
            $redirect = Redirect::query()->where('from_path', '/products/'.$slug)->first();
            if ($redirect) {
                return redirect()->to($redirect->to_path, $redirect->status_code);
            }

            abort(404);
        }

        return view('products.show', [
            'product' => $product,
            'related' => $product->relatedProducts(),
            'seo' => $seo->product($product),
            'settings' => SiteSetting::current()->load('media'),
            'headerStartsScrolled' => true,
            'siteCatalog' => CatalogSetting::current(),
        ]);
    }
}
