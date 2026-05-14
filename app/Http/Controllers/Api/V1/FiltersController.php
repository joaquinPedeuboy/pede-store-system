<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Color;
use App\Models\Product;
use App\Models\Size;
use Illuminate\Http\Request;

class FiltersController extends Controller
{
        public function index()
    {
        // Categorías activas que tengan productos visibles
        $categories = Category::query()
            ->where('is_active', true)
            ->whereHas('products', function ($query) {
                $query->where('is_active', true)
                        ->where('is_visible', true);
            })
            ->orderBy('name')
            ->get([
                'id',
                'name',
                'slug',
            ]);

        // Colores usados por productos visibles
        $colors = Color::query()
            ->whereHas('products', function ($query) {
                $query->where('is_active', true)
                        ->where('is_visible', true);
            })
            ->orderBy('name')
            ->get([
                'id',
                'name',
                'hex_code',
            ]);

        // Talles con stock disponible
        $sizes = Size::query()
            ->whereHas('stocks', function ($query) {
                $query->where('quantity', '>', 0)
                    ->whereHas('product', function ($q) {
                        $q->where('is_active', true)
                            ->where('is_visible', true);
                    });
            })
            ->orderBy('name')
            ->get([
                'id',
                'name',
            ]);

        // Rango de precios del catálogo visible
        $priceRange = Product::query()
            ->where('is_active', true)
            ->where('is_visible', true)
            ->selectRaw('MIN(price) as min_price, MAX(price) as max_price')
            ->first();

        return response()->json([
            'categories' => $categories,
            'colors' => $colors,
            'sizes' => $sizes,
            'price_range' => [
                'min' => (float) ($priceRange->min_price ?? 0),
                'max' => (float) ($priceRange->max_price ?? 0),
            ],
        ]);
    }
}
