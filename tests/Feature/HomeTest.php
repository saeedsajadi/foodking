<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HomeTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_home_page_renders_seeded_content_and_products(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('Rooted');
        $response->assertSee('honest');
        $response->assertSee('Mazafati Dates');
        $response->assertSee('Wholesale &amp; Export', false);
        $response->assertSee('<h1 class="sr-only">', false);
        $response->assertDontSee('Add to cart');
        $this->assertSame(8, substr_count($response->getContent(), 'data-product-card'));
    }

    public function test_home_page_has_no_price_or_offer_markup(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertDontSee('"offers"');
        $response->assertDontSee('priceCurrency');
        $response->assertDontSee('Add to cart');
    }
}
