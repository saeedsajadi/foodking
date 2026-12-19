<?php

namespace Tests\Feature;

use App\Enums\ProductStatus;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductPageTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_published_product_page_is_seo_complete_and_has_no_offers(): void
    {
        $product = Product::query()->where('slug', 'mazafati')->firstOrFail();

        $response = $this->get('/products/'.$product->slug);

        $response->assertOk();
        $response->assertSee('<h1', false);
        $response->assertSee($product->name);
        $response->assertSee('application/ld+json', false);
        $response->assertSee('"@type":"Product"', false);
        $response->assertDontSee('"offers"');
        $response->assertDontSee('priceCurrency');
        $response->assertSee('rel="canonical"', false);
        $response->assertSee('Request a Quote');
    }

    public function test_product_page_anchor_links_navigate_back_to_home_sections(): void
    {
        $product = Product::query()->where('slug', 'mazafati')->firstOrFail();
        $home = route('home');

        $response = $this->get('/products/'.$product->slug);

        $response->assertOk();
        foreach (['story', 'journey', 'catalog', 'wholesale'] as $anchor) {
            $response->assertSee('href="'.$home.'#'.$anchor.'"', false);
            $response->assertDontSee('href="#'.$anchor.'"', false);
        }
    }

    public function test_draft_product_returns_404(): void
    {
        $product = Product::query()->firstOrFail();
        $product->update(['status' => ProductStatus::Draft]);

        $this->get('/products/'.$product->slug)->assertNotFound();
    }

    public function test_qr_path_redirects_to_product_and_old_qr_path_keeps_working(): void
    {
        $product = Product::query()->where('slug', 'mazafati')->firstOrFail();
        $product->update(['qr_path' => '/q/test-product']);

        $this->get('/q/test-product')->assertRedirect($product->url());

        $product->update(['qr_path' => '/q/test-product-new']);

        $this->get('/q/test-product')->assertRedirect($product->url());
        $this->get('/q/test-product-new')->assertRedirect($product->url());
    }

    public function test_product_slug_change_redirects_old_url(): void
    {
        $product = Product::query()->where('slug', 'mazafati')->firstOrFail();
        $old = $product->slug;
        $product->update(['slug' => 'mazafati-dates']);

        $this->get('/products/'.$old)->assertRedirect('/products/mazafati-dates');
        $this->get('/products/mazafati-dates')->assertOk();
    }

    public function test_sitemap_includes_products_but_not_qr_paths(): void
    {
        $product = Product::query()->where('slug', 'mazafati')->firstOrFail();
        $product->update(['qr_path' => '/q/sitemap-test']);

        $response = $this->get('/sitemap.xml');

        $response->assertOk();
        $response->assertSee($product->url(), false);
        $response->assertDontSee('/q/sitemap-test', false);
    }
}
