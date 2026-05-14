<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Resources\CategoryResource;
use App\Http\Resources\ProductCardResource;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Cache;

class HomeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): JsonResponse
    {
        return Cache::remember('api_home', 600, function () {
            $categories = Category::query()
                ->where('is_active', true)
                ->orderBy('name')
                ->limit(8)
                ->get();
    
            $featuredProducts = Product::query()
                ->with([
                    'category',
                    'mainImage',
                    'images',
                    'colors',
                ])
                ->withSum('stock as stock_total', 'quantity')
                ->where('is_active', true)
                ->where('is_visible', true)
                // ->where('is_featured', true) // si no tenés este campo, te digo abajo cómo cambiarlo
                ->inRandomOrder()
                ->limit(8)
                ->get();
    
            $latestProducts = Product::query()
                ->with([
                    'category',
                    'mainImage',
                    'images',
                    'colors',
                ])
                ->withSum('stock as stock_total', 'quantity')
                ->where('is_active', true)
                ->where('is_visible', true)
                ->latest()
                ->limit(8)
                ->get();

            $banners = [
                [
                    'title' => 'Nuevos ingresos',
                    'subtitle' => 'Descubrí lo último',
                    'image' => null,
                    'link' => '/products?sort=latest'
                ]
            ];

            return response()->json([
                'banners' => $banners,
                'categories' => CategoryResource::collection($categories),
                'featured_products' => ProductCardResource::collection($featuredProducts),
                'latest_products' => ProductCardResource::collection($latestProducts),
            ]);
        });
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
