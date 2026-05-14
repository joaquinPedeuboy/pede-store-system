<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\ProductCollection;
use App\Http\Resources\ProductResource;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'category' => ['nullable', 'string'],
            'min_price' => ['nullable', 'numeric', 'min:0'],
            'max_price' => ['nullable', 'numeric', 'min:0'],
            'sort' => ['nullable', 'in:latest,price_asc,price_desc'],
            'page' => ['nullable', 'integer', 'min:1'],
        ]);
        
        $query = Product::query()
            ->with([
                'category',
                'mainImage',
                'images',
                'colors',
                'stock.size',
            ])
            ->withSum('stock as stock_total', 'quantity')
            ->where('is_active', true)
            ->where('is_visible', true)
            ->when($validated['search'] ?? null, function ($query, $search) {
                $query->where('name', 'like', "%{$search}%");
            })
            ->when($validated['category'] ?? null, function ($query, $category) {
                $query->whereHas('category', function ($q) use ($category) {
                    $q->where('slug', $category)->orWhere('id', $category);
                });
            })
            ->when($validated['min_price'] ?? null, fn ($q, $v) => $q->where('price', '>=', $v))
            ->when($validated['max_price'] ?? null, fn ($q, $v) => $q->where('price', '<=', $v));

        $sort = $validated['sort'] ?? 'latest';

        match ($sort) {
            'price_asc' => $query->orderBy('price'),
            'price_desc' => $query->orderByDesc('price'),
            default => $query->latest(),
        };

        $products = $query->paginate(12)->withQueryString();

        return new ProductCollection($products);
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
    public function show(Product $product)
    {
        abort_unless(
            $product->is_active && $product->is_visible,
            404
        );

        $product->load([
            'category',
            'mainImage',
            'images',
            'colors',
            'stock.size',
        ]);

        return new ProductResource($product);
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
