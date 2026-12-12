<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\CatalogSetting;
use App\Models\Category;
use App\Models\FooterSetting;
use App\Models\HeroSetting;
use App\Models\HeroSlide;
use App\Models\JourneySetting;
use App\Models\JourneyStep;
use App\Models\MarqueeItem;
use App\Models\MarqueeSetting;
use App\Models\NavigationLink;
use App\Models\Product;
use App\Models\SiteSetting;
use App\Models\StorySection;
use App\Models\TradeTerm;
use App\Models\WholesaleSetting;
use App\Services\Seo;

class HomeController extends Controller
{
    public function __invoke(Seo $seo)
    {
        $data = (function () {
            $settings = SiteSetting::current()->load('media');
            $hero = HeroSetting::current();
            $story = StorySection::current()->load('media');
            $journey = JourneySetting::current();
            $catalog = CatalogSetting::current();
            $wholesale = WholesaleSetting::current();
            $footer = FooterSetting::current();

            $categories = Category::query()
                ->where('is_active', true)
                ->whereHas('products', fn ($q) => $q->published())
                ->orderBy('sort_order')
                ->orderBy('name')
                ->get();

            return [
                'settings' => $settings,
                'hero' => $hero,
                'slides' => HeroSlide::query()->where('is_active', true)->with('media')->orderBy('sort_order')->orderBy('id')->get(),
                'marquee' => MarqueeSetting::current(),
                'marqueeItems' => MarqueeItem::query()->where('is_active', true)->orderBy('sort_order')->orderBy('id')->pluck('label'),
                'story' => $story,
                'journey' => $journey,
                'steps' => JourneyStep::query()->where('is_active', true)->with('media')->orderBy('sort_order')->orderBy('id')->get(),
                'catalog' => $catalog,
                'categories' => $categories,
                'products' => Product::query()->published()->with(['category', 'media'])->orderBy('sort_order')->orderBy('name')->get(),
                'wholesale' => $wholesale,
                'terms' => TradeTerm::query()->where('is_active', true)->orderBy('sort_order')->orderBy('id')->get(),
                'headerLinks' => NavigationLink::query()->where('location', 'header')->where('is_active', true)->orderBy('sort_order')->orderBy('id')->get(),
                'footerLinks' => NavigationLink::query()->where('location', 'footer')->where('is_active', true)->orderBy('sort_order')->orderBy('id')->get(),
                'footer' => $footer,
                'contactCategories' => Category::query()->where('is_active', true)->orderBy('sort_order')->orderBy('name')->get(),
            ];
        })();

        $selectedProduct = null;
        $slug = request('product');
        if (is_string($slug) && $slug !== '') {
            $selectedProduct = Product::query()->published()->where('slug', $slug)->with('category')->first();
        }

        return view('home', array_merge($data, [
            'seo' => $seo->home(),
            'selectedProduct' => $selectedProduct,
        ]));
    }
}
