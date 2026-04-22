<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Category::withCount('products');

        if ($request->has('search') && !empty($request->search)) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        $categories = $query->latest()->paginate(10);

        return view('admin.categories.index', compact('categories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.categories.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|max:255',
        ]);

        Category::create([
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'description' => $request->description,
            'is_active' => true,
        ]);

        return redirect()->route('admin.categories.index')
            ->with('success', 'Categoría creada');
    }

    /**
     * Display the specified resource.
     */
    public function show(Category $category)
    {
        $category->load(['products.stock.size']);

        $products = $category->products()
            ->with('stock.size')
            ->latest()
            ->paginate(10);

        $totalProducts = $category->products()->count();

        $totalStock = $category->products
            ->sum(fn($product) => $product->totalStock());

        $outOfStock = $category->products
            ->filter(fn($product) => $product->totalStock() == 0)
            ->count();

        $lowStock = $category->products
            ->filter(function ($product) {
                foreach ($product->stock as $stock) {
                    if ($stock->isLowStock() !== 'ok') {
                        return true;
                    }
                }

                return false;
            })
            ->count();

        $inventoryValue = $category->products
            ->sum(fn($product) => $product->cost * $product->totalStock());

        return view('admin.categories.show', compact(
            'category',
            'products',
            'totalProducts',
            'totalStock',
            'outOfStock',
            'lowStock',
            'inventoryValue'
        ));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Category $category)
    {
        return view('admin.categories.edit', compact('category'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Category $category)
    {
        $request->validate([
            'name' => 'required|max:255',
        ]);

        $category->update([
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'description' => $request->description,
        ]);

        return redirect()->route('admin.categories.index')
            ->with('success', 'Categoría actualizada');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Category $category)
    {
        $category->delete();

        return back()->with('success', 'Categoría eliminada');
    }
}
