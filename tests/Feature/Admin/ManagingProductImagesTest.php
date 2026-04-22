<?php

namespace Tests\Feature\Admin;

use App\Models\User;
use App\Models\Product;
use App\Models\Category;
use App\Models\ProductImage;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ManagingProductImagesTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private Category $category;
    private Product $product;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');

        $this->admin = User::factory()->create(['is_admin' => true]);

        $this->category = Category::create([
            'name' => 'Test Category',
            'slug' => 'test-category'
        ]);

        $this->product = Product::create([
            'name' => 'Test Product',
            'slug' => 'test-product',
            'sku' => 'TEST-001',
            'description' => 'A test product',
            'price' => 99.99,
            'cost' => 50.00,
            'category_id' => $this->category->id,
            'is_visible' => true,
            'is_active' => true
        ]);
    }

    private function uploadImage($filename = 'product.jpg')
    {
        $image = UploadedFile::fake()->image($filename);

        $this->actingAs($this->admin)
            ->post("/admin/products/{$this->product->id}/images", [
                'file' => $image
            ]);

        // Refrescar el producto para obtener los datos actualizados
        $this->product->refresh();
        // Use orderBy('id', 'desc') instead of latest() for more reliable ordering
        return $this->product->images()->orderBy('id', 'desc')->first();
    }

    /** @test */
    public function puede_cambiar_imagen_principal()
    {
        $image1 = $this->uploadImage('product1.jpg');
        $image2 = $this->uploadImage('product2.jpg');

        // image1 es main, image2 no
        $this->assertTrue($image1->refresh()->is_main);
        $this->assertFalse($image2->refresh()->is_main);

        // Cambiar image2 como principal
        $response = $this->actingAs($this->admin)
            ->patch("/admin/products/{$this->product->id}/images/{$image2->id}/main");

        $response->assertRedirect();

        // Verificar que se cambió
        $this->assertFalse($image1->refresh()->is_main);
        $this->assertTrue($image2->refresh()->is_main);
    }

    /** @test */
    public function solo_una_imagen_puede_ser_principal()
    {
        $image1 = $this->uploadImage('product1.jpg');
        $image2 = $this->uploadImage('product2.jpg');
        $image3 = $this->uploadImage('product3.jpg');

        // Establecer imagen2 como principal
        $this->actingAs($this->admin)
            ->patch("/admin/products/{$this->product->id}/images/{$image2->id}/main");

        // Establecer imagen3 como principal
        $this->actingAs($this->admin)
            ->patch("/admin/products/{$this->product->id}/images/{$image3->id}/main");

        // Solo image3 debe ser principal
        $mainImages = $this->product->images()->where('is_main', true)->get();
        $this->assertEquals(1, $mainImages->count());
        $this->assertEquals($image3->id, $mainImages->first()->id);
    }

    /** @test */
    public function puede_eliminar_imagen()
    {
        $image1 = $this->uploadImage('product1.jpg');
        $image2 = $this->uploadImage('product2.jpg');

        $imagePath = $image1->path;
        Storage::disk('public')->assertExists($imagePath);

        $response = $this->actingAs($this->admin)
            ->delete("/admin/products/{$this->product->id}/images/{$image1->id}");

        $response->assertRedirect();

        // Verificar que se eliminó de BD
        $this->assertDatabaseMissing('product_images', ['id' => $image1->id]);

        // Verificar que se eliminó del almacenamiento
        Storage::disk('public')->assertMissing($imagePath);

        // Verificar que quedan 1
        $this->assertEquals(1, $this->product->images()->count());
    }

    /** @test */
    public function eliminar_imagen_principal_asigna_principal_a_la_siguiente()
    {
        $image1 = $this->uploadImage('product1.jpg');
        $image2 = $this->uploadImage('product2.jpg');
        $image3 = $this->uploadImage('product3.jpg');

        // image1 es principal
        $this->assertTrue($image1->refresh()->is_main);

        // Eliminar image1
        $this->actingAs($this->admin)
            ->delete("/admin/products/{$this->product->id}/images/{$image1->id}");

        // image2 debe ser principal ahora (es la primera por sort_order)
        $this->assertTrue($image2->refresh()->is_main);
        $this->assertFalse($image3->refresh()->is_main);
    }

    /** @test */
    public function no_asigna_principal_si_no_hay_mas_imagenes()
    {
        $image = $this->uploadImage('product.jpg');

        $response = $this->actingAs($this->admin)
            ->delete("/admin/products/{$this->product->id}/images/{$image->id}");

        $response->assertRedirect();

        // No debe haber ninguna imagen
        $this->assertEquals(0, $this->product->images()->count());

        // mainImage debería ser null
        $this->assertNull($this->product->refresh()->mainImage);
    }

    /** @test */
    public function rechaza_eliminar_imagen_de_producto_incorrecto()
    {
        $category2 = Category::create([
            'name' => 'Other Category',
            'slug' => 'other-category'
        ]);

        $otherProduct = Product::create([
            'name' => 'Other Product',
            'slug' => 'other-product',
            'sku' => 'OTHER-001',
            'description' => 'Another product',
            'price' => 149.99,
            'cost' => 75.00,
            'category_id' => $category2->id,
        ]);

        $image = $this->uploadImage('product.jpg');

        // Intentar borrar imagen del producto actual usando ID del otro producto
        $response = $this->actingAs($this->admin)
            ->delete("/admin/products/{$otherProduct->id}/images/{$image->id}");

        $response->assertStatus(404);

        // La imagen debe seguir existiendo
        $this->assertDatabaseHas('product_images', ['id' => $image->id]);
    }

    /** @test */
    public function rechaza_cambiar_imagen_principal_de_producto_incorrecto()
    {
        $category2 = Category::create([
            'name' => 'Other Category',
            'slug' => 'other-category'
        ]);

        $otherProduct = Product::create([
            'name' => 'Other Product',
            'slug' => 'other-product',
            'sku' => 'OTHER-001',
            'description' => 'Another product',
            'price' => 149.99,
            'cost' => 75.00,
            'category_id' => $category2->id,
        ]);

        $image = $this->uploadImage('product.jpg');

        $response = $this->actingAs($this->admin)
            ->patch("/admin/products/{$otherProduct->id}/images/{$image->id}/main");

        $response->assertStatus(404);

        // La imagen debe seguir siendo principal del producto original
        $this->assertTrue($image->refresh()->is_main);
    }

    /** @test */
    public function solo_admin_puede_eliminar_imagenes()
    {
        $image = $this->uploadImage('product.jpg');

        $user = User::factory()->create(['is_admin' => false]);

        $response = $this->actingAs($user)
            ->delete("/admin/products/{$this->product->id}/images/{$image->id}");

        $this->assertFalse($response->isSuccessful());
    }

    /** @test */
    public function solo_admin_puede_cambiar_imagen_principal()
    {
        $image1 = $this->uploadImage('product1.jpg');
        $image2 = $this->uploadImage('product2.jpg');

        $user = User::factory()->create(['is_admin' => false]);

        $response = $this->actingAs($user)
            ->patch("/admin/products/{$this->product->id}/images/{$image2->id}/main");

        $this->assertFalse($response->isSuccessful());
    }

    /** @test */
    public function puede_reordenar_imagenes_mediante_sort_order()
    {
        $image1 = $this->uploadImage('product1.jpg');
        $image2 = $this->uploadImage('product2.jpg');
        $image3 = $this->uploadImage('product3.jpg');

        $images = $this->product->images()->orderBy('sort_order')->get();

        // Las imágenes deben tener sort_order secuencial
        $this->assertEquals(0, $images[0]->sort_order);
        $this->assertEquals(1, $images[1]->sort_order);
        $this->assertEquals(2, $images[2]->sort_order);
    }

    /** @test */
    public function mensaje_exito_se_muestra_tras_eliminar_imagen()
    {
        $image = $this->uploadImage('product.jpg');

        $response = $this->actingAs($this->admin)
            ->delete("/admin/products/{$this->product->id}/images/{$image->id}");

        $response->assertSessionHas('success', 'Imagen eliminada.');
    }

    /** @test */
    public function mensaje_exito_se_muestra_tras_cambiar_imagen_principal()
    {
        $image1 = $this->uploadImage('product1.jpg');
        $image2 = $this->uploadImage('product2.jpg');

        $response = $this->actingAs($this->admin)
            ->patch("/admin/products/{$this->product->id}/images/{$image2->id}/main");

        $response->assertSessionHas('success', 'Imagen principal actualizada.');
    }

    /** @test */
    public function relacion_images_ordena_por_sort_order()
    {
        $this->uploadImage('product1.jpg');
        $this->uploadImage('product2.jpg');
        $this->uploadImage('product3.jpg');

        $images = $this->product->images()->get();

        // La relación debería estar ordenada por sort_order
        for ($i = 0; $i < count($images) - 1; $i++) {
            $this->assertLessThanOrEqual($images[$i]->sort_order, $images[$i + 1]->sort_order);
        }
    }
}
