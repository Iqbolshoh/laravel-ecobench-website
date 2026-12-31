<?php

namespace Tests\Feature;

use App\Models\News;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicPagesTest extends TestCase
{
    use RefreshDatabase;

    protected $seed = true;

    public function test_every_public_page_renders(): void
    {
        foreach (['/', '/about', '/services', '/products', '/news', '/contact'] as $url) {
            $this->get($url)->assertOk();
        }
    }

    public function test_product_and_news_detail_pages_render(): void
    {
        $this->get('/products/' . Product::first()->id)->assertOk();
        $this->get('/news/' . News::first()->id)->assertOk();
    }

    public function test_missing_records_return_404(): void
    {
        $this->get('/products/999999')->assertNotFound();
        $this->get('/news/999999')->assertNotFound();
    }
}
