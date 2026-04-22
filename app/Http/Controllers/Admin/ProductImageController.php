<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\Format;

class ProductImageController extends Controller
{
    public function store(Request $request, Product $product)
    {
        $request->validate([
            'file' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);

        if ($product->images()->count() >= 6) {
            return response()->json([
                'message' => 'Un producto puede tener como máximo 6 imágenes.'
            ], 422);
        }

        $manager = new ImageManager(new Driver());

        $image = $request->file('file');

        $filename = Str::uuid() . '.' . $image->extension();
        $imagenProcesada = $manager->decode(file_get_contents($image->getPathname()))
                    ->cover(800, 800);
        $encoded = $imagenProcesada->encodeUsingFormat(Format::JPEG, ['quality' => 80]);
        $path = 'products/' . $filename;

        Storage::disk('public')->put($path, (string) $encoded);

        // Obtener el conteo actual de imágenes
        $currentImageCount = $product->images()->count();
        
        $product->images()->create([
            'path' => $path,
            'is_main' => $currentImageCount === 0,
            'sort_order' => $currentImageCount,
        ]);

        return response()->json([
            'message' => 'Imagen subida correctamente.',
            'path' => $path,
            'id' => $product->images()->latest()->first()->id
        ]);
    }

    public function destroy(Product $product, ProductImage $image)
    {
        abort_unless($image->product_id === $product->id, 404);

        Storage::disk('public')->delete($image->path);

        $wasMain = $image->is_main;

        $image->delete();

        if ($wasMain) {
            $firstImage = $product->images()->orderBy('sort_order')->first();

            if ($firstImage) {
                $firstImage->update(['is_main' => true]);
            }
        }

        return response()->json(['message' => 'Imagen eliminada.']);
    }

    public function setMain(Product $product, ProductImage $image)
    {
        abort_unless($image->product_id === $product->id, 404);

        $product->images()->update(['is_main' => false]);

        $image->update(['is_main' => true]);

        return response()->json([
            'message' => 'Imagen principal actualizada.'
        ]);
    }
}
