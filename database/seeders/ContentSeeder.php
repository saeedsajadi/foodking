<?php

namespace Database\Seeders;

use App\Enums\ProductStatus;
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
use App\Services\ImageService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class ContentSeeder extends Seeder
{
    public function run(): void
    {
        Storage::disk('public')->makeDirectory('media/seed');

        $images = app(ImageService::class);

        $settings = SiteSetting::current();
        $settings->update([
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
        $this->attach($settings, 'logo', 'images/fk-logo-full-transparent.png', 'Food King crest', $images);
        $this->attach($settings, 'og_image', 'images/hero-dates.png', 'Food King premium dates', $images);

        HeroSetting::current()->update(['autoplay_seconds' => 5, 'scroll_label' => 'Scroll']);

        $slides = [
            ['alt' => 'Food King premium dates slide 1', 'image' => 'images/hero-dates.png', 'sort' => 1],
            ['alt' => 'Food King premium dates slide 2', 'image' => 'images/date-amber.png', 'sort' => 2],
            ['alt' => 'Food King premium dates slide 3', 'image' => 'images/date-coated.png', 'sort' => 3],
        ];
        foreach ($slides as $slideData) {
            $slide = HeroSlide::query()->updateOrCreate(
                ['alt' => $slideData['alt']],
                ['sort_order' => $slideData['sort'], 'is_active' => true]
            );
            $this->attach($slide, 'image', $slideData['image'], $slideData['alt'], $images);
        }

        MarqueeSetting::current()->update(['speed_seconds' => 45, 'is_active' => true]);
        foreach (['Pure', 'Premium', 'Perfect', 'Persian Dates', 'Pickles', 'Quality Foods', 'Natural Taste', 'Selected Products', 'Food King'] as $index => $label) {
            MarqueeItem::query()->updateOrCreate(['label' => $label], ['sort_order' => $index + 1, 'is_active' => true]);
        }

        $story = StorySection::current();
        $story->update([
            'eyebrow' => 'Our Story',
            'heading' => 'Rooted in',
            'heading_accent' => 'honest quality',
            'body_primary' => 'Food King began with a single product, chosen with care and offered without compromise. That same standard — knowing an ingredient by its origin, its season, its character — is what guides every product we bring to the table.',
            'body_secondary' => "We're building Food King into a broader food company, one category at a time — pairing traditional sourcing with modern logistics, food-safety practice and the reliability serious buyers require.",
            'quote' => 'Great food cannot be rushed. Neither can trust.',
            'badge_title' => 'Pure.',
            'badge_subtitle' => 'Premium. Perfect.',
            'image_alt' => 'A premium date palm orchard glowing at golden hour',
        ]);
        $this->attach($story, 'image', 'images/story-orchard.png', $story->image_alt, $images);

        JourneySetting::current()->update([
            'eyebrow' => 'From Source to Table',
            'heading' => 'The Journey',
            'note' => 'Three stages of care stand between sourcing and your shelf.',
        ]);

        $steps = [
            ['number' => '01', 'title' => 'Selection', 'image' => 'images/journey-groves.png', 'body' => 'Every product starts with sourcing done properly — the right origin, the right season, the right supplier, chosen with care.'],
            ['number' => '02', 'title' => 'Quality & Craft', 'image' => 'images/journey-grading.png', 'body' => 'Hand-checked and graded against our own standard, then packed to protect texture, aroma and freshness in transit.'],
            ['number' => '03', 'title' => 'To the World', 'image' => 'images/journey-global.png', 'body' => 'Documented, certified and shipped — reaching buyers, distributors and gourmet retailers across the globe.'],
        ];
        foreach ($steps as $index => $stepData) {
            $step = JourneyStep::query()->updateOrCreate(
                ['title' => $stepData['title']],
                ['number' => $stepData['number'], 'body' => $stepData['body'], 'image_alt' => $stepData['title'], 'sort_order' => $index + 1, 'is_active' => true]
            );
            $this->attach($step, 'image', $stepData['image'], $stepData['title'], $images);
        }

        CatalogSetting::current()->update([
            'eyebrow' => 'The Catalog',
            'heading' => 'Quality across',
            'heading_accent' => 'every product',
            'body' => "From our signature Persian dates to the categories we're growing into next — every product is available for bulk enquiry with full documentation.",
            'featured_filter_label' => 'Featured',
            'all_filter_label' => 'All Products',
            'product_cta_label' => 'Enquire',
            'empty_state_text' => null,
        ]);

        $dates = Category::query()->updateOrCreate(
            ['slug' => 'dates'],
            ['name' => 'Dates', 'is_active' => true, 'sort_order' => 1]
        );

        $products = [
            ['slug' => 'mazafati', 'name' => 'Mazafati Dates', 'featured' => true, 'image' => 'images/products/mazafati-box.png', 'hover' => 'images/products/mazafati-box-hover.png', 'description' => 'Soft, jet-dark and caramel-sweet — the variety most associated with premium Persian dates.', 'origin' => 'Kerman province', 'packaging' => null, 'moq' => null, 'info' => null],
            ['slug' => 'fresh-golden', 'name' => 'Fresh Golden Dates', 'featured' => true, 'image' => 'images/products/fresh-golden.png', 'hover' => 'images/products/fresh-golden-hover.png', 'description' => 'Fresh rotab dates with a golden hue, packed for same-season delivery.', 'origin' => null, 'packaging' => null, 'moq' => null, 'info' => null],
            ['slug' => 'mixed', 'name' => 'Mixed Dates', 'featured' => true, 'image' => 'images/products/mixed-dates.png', 'hover' => 'images/products/mixed-dates-hover.png', 'description' => 'A curated selection spanning Piarom, Zahedi and Mazafati in one box.', 'origin' => null, 'packaging' => 'Assorted gift box', 'moq' => null, 'info' => null],
            ['slug' => 'piarom', 'name' => 'Piarom Dates', 'featured' => true, 'image' => 'images/products/piarom.png', 'hover' => 'images/products/piarom-hover.png', 'description' => 'Long, dark and semi-dry, with an unmistakable deep sweetness.', 'origin' => 'Hormozgan province', 'packaging' => null, 'moq' => null, 'info' => null],
            ['slug' => 'zahedi', 'name' => 'Zahedi Dates', 'featured' => false, 'image' => 'images/products/zahedi.png', 'hover' => 'images/products/zahedi-hover.png', 'description' => 'Golden and firm with a mild sweetness — a versatile, everyday date.', 'origin' => null, 'packaging' => null, 'moq' => null, 'info' => null],
            ['slug' => 'rabbi', 'name' => 'Rabbi Dates', 'featured' => false, 'image' => 'images/products/rabbi.png', 'hover' => 'images/products/rabbi-hover.png', 'description' => 'Semi-dry and thin-skinned, richly sweet, with excellent shelf life.', 'origin' => null, 'packaging' => null, 'moq' => null, 'info' => null],
            ['slug' => 'kabkab', 'name' => 'Kabkab Dates', 'featured' => false, 'image' => 'images/products/kabkab.png', 'hover' => 'images/products/kabkab-hover.png', 'description' => 'Full-bodied and juicy — a favourite for table grade as well as processing.', 'origin' => null, 'packaging' => null, 'moq' => null, 'info' => null],
            ['slug' => 'shahani', 'name' => 'Shahani Dates', 'featured' => false, 'image' => 'images/products/shahani.png', 'hover' => 'images/products/shahani-hover.png', 'description' => 'Elongated and semi-soft with a honeyed core.', 'origin' => 'Fars province', 'packaging' => null, 'moq' => null, 'info' => null],
        ];
        foreach ($products as $index => $data) {
            $product = Product::query()->updateOrCreate(
                ['slug' => $data['slug']],
                [
                    'category_id' => $dates->id,
                    'name' => $data['name'],
                    'description' => $data['description'],
                    'origin' => $data['origin'],
                    'packaging' => $data['packaging'],
                    'moq' => $data['moq'],
                    'info' => $data['info'],
                    'is_featured' => $data['featured'],
                    'status' => ProductStatus::Published,
                    'sort_order' => $index + 1,
                    'image_alt' => $data['name'],
                    'hover_image_alt' => $data['name'],
                ]
            );
            $this->attach($product, 'image', $data['image'], $data['name'], $images);
            $this->attach($product, 'hover_image', $data['hover'], $data['name'], $images);
        }

        $wholesale = WholesaleSetting::current();
        $wholesale->update([
            'eyebrow' => 'Wholesale & Export',
            'heading' => "Let's move",
            'heading_accent' => 'quality together',
            'body' => "Tell us what you're looking for. Our export desk will respond with a specification sheet, samples and a formal quotation.",
            'submit_label' => 'Request a Quotation',
            'success_title' => 'Thank you',
            'success_body' => 'Your enquiry has reached our export desk. Expect a specification sheet and quotation within one business day.',
            'reset_label' => 'Send another enquiry',
            'mixed_option_label' => 'Mixed / Not sure yet',
            'form_copy' => WholesaleSetting::defaultFormCopy(),
        ]);

        foreach ([
            ['Incoterms', 'FOB, CIF & CFR from Bandar Abbas'],
            ['Packaging', 'Retail cartons to bulk pallets, private label'],
            ['Lead time', '2–4 weeks from confirmed order'],
            ['Payment', 'L/C at sight, T/T against documents'],
        ] as $index => [$label, $value]) {
            TradeTerm::query()->updateOrCreate(['label' => $label], ['value' => $value, 'sort_order' => $index + 1, 'is_active' => true]);
        }

        $header = [
            ['Story', '#story'],
            ['Journey', '#journey'],
            ['Catalog', '#catalog'],
            ['Wholesale', '#wholesale'],
        ];
        foreach ($header as $index => [$label, $href]) {
            NavigationLink::query()->updateOrCreate(
                ['location' => 'header', 'label' => $label],
                ['href' => $href, 'sort_order' => $index + 1, 'is_active' => true, 'open_in_new_tab' => false]
            );
        }
        $footerLinks = [
            ['Our Story', '#story'],
            ['The Journey', '#journey'],
            ['Catalog', '#catalog'],
            ['Wholesale', '#wholesale'],
        ];
        foreach ($footerLinks as $index => [$label, $href]) {
            NavigationLink::query()->updateOrCreate(
                ['location' => 'footer', 'label' => $label],
                ['href' => $href, 'sort_order' => $index + 1, 'is_active' => true, 'open_in_new_tab' => false]
            );
        }

        FooterSetting::current()->update([
            'about' => 'Pure. Premium. Perfect. Food King is a premium food products house — supplying importers, distributors and gourmet retailers with our signature dates and a growing range of quality foods.',
            'explore_heading' => 'Explore',
            'contact_heading' => 'Get in Touch',
            'copyright_text' => '© {year} Food King. All rights reserved.',
        ]);
    }

    protected function attach($model, string $collection, string $source, ?string $alt, ImageService $images): void
    {
        if ($model->mediaFor($collection)->isNotEmpty()) {
            return;
        }

        $media = $images->copySeedFile($source, $collection, $alt);
        if ($media) {
            $model->media()->save($media);
        }
    }
}
