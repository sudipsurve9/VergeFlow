<?php

namespace Tests\Unit;

use App\Models\Product;
use Tests\TestCase;

class ProductImageUrlTest extends TestCase
{
    public function test_demo_product_slug_resolves_to_bundled_image(): void
    {
        $product = new Product(['name' => 'Redline Racer', 'slug' => 'redline-racer']);

        $this->assertStringContainsString('images/products/redline-racer.svg', $product->image_url);
        $this->assertFileExists(public_path('images/products/redline-racer.svg'));
        $this->assertFileExists(public_path('images/categories/hot-wheels.svg'));
    }
}
