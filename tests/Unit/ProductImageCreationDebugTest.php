<?php

namespace Tests\Unit;

use App\Models\Product;
use App\Models\ProductImage;
use App\Models\Category;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductImageCreationDebugTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function verify_image_creation_logic()
    {
        $category = Category::create([
            'name' => 'Test',
            'slug' => 'test'
        ]);

        $product = Product::create([
            'name' => 'Test Product',
            'slug' => 'test-product',
            'sku' => 'TEST',
            'price' => 99.99,
            'cost' => 50.00,
            'category_id' => $category->id,
        ]);

        // Create first image
        $count1 = $product->images()->count();
        echo "\nFirst image - count before create: $count1\n";
        
        $product->images()->create([
            'path' => 'products/img1.jpg',
            'is_main' => $count1 === 0,
            'sort_order' => $count1,
        ]);

        $image1 = $product->images()->first();
        echo "First image - is_main: " . ($image1->is_main ? 'true' : 'false') . "\n";
        echo "First image - sort_order: " . $image1->sort_order . "\n";
        
        // Create second image - try direct creation instead of through relation
        $image2Data = [
            'product_id' => $product->id,
            'path' => 'products/img2.jpg',
            'is_main' => false,
            'sort_order' => 1,
        ];
        
        echo "\nDirect create with:\n";
        echo "  is_main: " . ($image2Data['is_main'] ? 'true' : 'false') . "\n";
        echo "  sort_order: " . $image2Data['sort_order'] . "\n";
        
        ProductImage::create($image2Data);

        // Get image2 using 'latest('id')' to ensure we get the most recent INSERT, not created_at
        $image2 = ProductImage::where('product_id', $product->id)->orderBy('id', 'desc')->first();
        echo "Second image - is_main: " . ($image2->is_main ? 'true' : 'false') . "\n";
        echo "Second image - sort_order: " . $image2->sort_order . "\n";
        echo "Second image - ID: " . $image2->id . "\n";
        echo "Second image - path: " . $image2->path . "\n";

        echo "\nAll images in DB:\n";
        ProductImage::where('product_id', $product->id)->each(function($img) {
            echo "  ID: {$img->id}, is_main: {$img->is_main}, sort_order: {$img->sort_order}, path: {$img->path}\n";
        });

        // Verification
        $this->assertTrue($image1->refresh()->is_main, 'First image should be main');
        $this->assertFalse($image2->refresh()->is_main, 'Second image should NOT be main');
    }
}
