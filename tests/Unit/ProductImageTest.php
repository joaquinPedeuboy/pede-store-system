<?php

namespace Tests\Unit;

use App\Models\Product;
use App\Models\ProductImage;
use App\Models\Category;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductImageTest extends TestCase
{
    use RefreshDatabase;

    private Category $category;

    protected function setUp(): void
    {
        parent::setUp();

        $this->category = Category::create([
            'name' => 'Test Category',
            'slug' => 'test-category'
        ]);
    }

    /** @test */
    public function model_product_image_fillable_correcto()
    {
        $product = Product::create([
            'name' => 'Test Product',
            'slug' => 'test-product',
            'sku' => 'TEST-001',
            'price' => 99.99,
            'cost' => 50.00,
            'category_id' => $this->category->id,
        ]);

        $image = ProductImage::create([
            'product_id' => $product->id,
            'path' => 'products/test-uuid.jpg',
            'is_main' => true,
            'sort_order' => 0,
        ]);

        $this->assertTrue($image->is_main);
        $this->assertEquals('products/test-uuid.jpg', $image->path);
        $this->assertEquals(0, $image->sort_order);
    }

    /** @test */
    public function is_main_se_castea_a_boolean()
    {
        $product = Product::create([
            'name' => 'Test Product',
            'slug' => 'test-product',
            'sku' => 'TEST-001',
            'price' => 99.99,
            'cost' => 50.00,
            'category_id' => $this->category->id,
        ]);

        $image = ProductImage::create([
            'product_id' => $product->id,
            'path' => 'products/test.jpg',
            'is_main' => 1, // Pasar como 1
        ]);

        // Debe ser true (boolean)
        $this->assertTrue($image->is_main);
        $this->assertIsBool($image->is_main);
    }

    /** @test */
    public function imagen_pertenece_a_producto()
    {
        $product = Product::create([
            'name' => 'Test Product',
            'slug' => 'test-product',
            'sku' => 'TEST-001',
            'price' => 99.99,
            'cost' => 50.00,
            'category_id' => $this->category->id,
        ]);

        $image = ProductImage::create([
            'product_id' => $product->id,
            'path' => 'products/test.jpg',
        ]);

        $this->assertInstanceOf(Product::class, $image->product);
        $this->assertEquals($product->id, $image->product->id);
    }

    /** @test */
    public function producto_tiene_multiples_imagenes()
    {
        $product = Product::create([
            'name' => 'Test Product',
            'slug' => 'test-product',
            'sku' => 'TEST-001',
            'price' => 99.99,
            'cost' => 50.00,
            'category_id' => $this->category->id,
        ]);

        $image1 = ProductImage::create([
            'product_id' => $product->id,
            'path' => 'products/test1.jpg',
            'sort_order' => 0,
        ]);

        $image2 = ProductImage::create([
            'product_id' => $product->id,
            'path' => 'products/test2.jpg',
            'sort_order' => 1,
        ]);

        $images = $product->images;

        $this->assertEquals(2, $images->count());
        $this->assertTrue($images->pluck('id')->contains($image1->id));
        $this->assertTrue($images->pluck('id')->contains($image2->id));
    }

    /** @test */
    public function main_image_relacion()
    {
        $product = Product::create([
            'name' => 'Test Product',
            'slug' => 'test-product',
            'sku' => 'TEST-001',
            'price' => 99.99,
            'cost' => 50.00,
            'category_id' => $this->category->id,
        ]);

        $mainImage = ProductImage::create([
            'product_id' => $product->id,
            'path' => 'products/main.jpg',
            'is_main' => true,
        ]);

        ProductImage::create([
            'product_id' => $product->id,
            'path' => 'products/secondary.jpg',
            'is_main' => false,
        ]);

        $this->assertInstanceOf(ProductImage::class, $product->mainImage);
        $this->assertEquals($mainImage->id, $product->mainImage->id);
    }

    /** @test */
    public function eliminar_producto_elimina_imagenes()
    {
        $product = Product::create([
            'name' => 'Test Product',
            'slug' => 'test-product',
            'sku' => 'TEST-001',
            'price' => 99.99,
            'cost' => 50.00,
            'category_id' => $this->category->id,
        ]);

        $image = ProductImage::create([
            'product_id' => $product->id,
            'path' => 'products/test.jpg',
        ]);

        $imageId = $image->id;

        $product->delete();

        $this->assertDatabaseMissing('product_images', ['id' => $imageId]);
    }
}
