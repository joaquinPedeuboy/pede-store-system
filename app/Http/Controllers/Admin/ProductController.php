<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\Size;
use App\Models\Color;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->search;

        $products = Product::with(['category', 'stock.size', 'mainImage'])
            ->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {

                    // Si parece código de barras → búsqueda exacta
                    if (is_numeric($search)) {
                        $q->where('barcode', $search)
                        ->orWhere('sku', $search);
                    } else {
                        $q->where('name', 'like', "%{$search}%")
                        ->orWhereHas('category', function ($catQ) use ($search) {
                            $catQ->where('name', 'like', "%{$search}%");
                        });
                    }

                });
            })
            ->when($request->category, function ($query) use ($request) {
                $query->where('category_id', $request->category);
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();
        $categories = Category::orderBy('name')->get();

        return view('admin.products.index', compact('products', 'categories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Category::where('is_active', true)->get();
        $sizes = Size::where('is_active', true)->get();
        $colors = Color::where('is_active', true)->get();

        return view('admin.products.create', compact('categories', 'sizes', 'colors'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|max:30',
            'sku' => 'nullable|string|max:50|unique:products,sku',
            'barcode' => 'nullable|digits_between:8,14|unique:products,barcode',
            'description' => 'nullable|string|max:500',
            'price' => 'required|numeric|min:0',
            'cost' => 'required|numeric|min:0',
            'category_id' => 'nullable|exists:categories,id',
            'sizes' => 'required|array',
            'sizes.*.quantity' => 'required|integer|min:0',
            'colors' => 'nullable|array',
            'colors.*' => 'exists:colors,id',
        ], [
            'price.min' => 'El precio debe ser un número positivo.',
            'cost.min' => 'El costo debe ser un número positivo.',
            'sizes.*.quantity.required' => 'Debes ingresar stock en los talles.',
            'sizes.*.quantity.integer' => 'El stock debe ser un número válido.',
            'sizes.*.quantity.min' => 'El stock no puede ser negativo.',
        ]);

        $hasStock = collect($request->sizes)
            ->pluck('quantity')
            ->filter(fn($q) => $q > 0)
            ->isNotEmpty();

        if (!$hasStock) {
            return back()
                ->withErrors(['sizes' => 'Debes ingresar al menos una unidad en algún talle'])
                ->withInput();
        }
        $totalStock = collect($request->sizes)->sum('quantity');

        $sku = $request->sku ?? strtoupper(substr($request->name, 0, 3)) . '-' . uniqid();
        
        $product = Product::create([
            'name' => $request->name,
            'sku' => $sku,
            'barcode' => $request->barcode,
            'description' => $request->description,
            'price' => $request->price,
            'cost' => $request->cost,
            'category_id' => $request->category_id,
            'is_active' => $request->boolean('is_active') && $totalStock > 0,
            'is_visible' => $request->boolean('is_visible', false),
        ]);

        if($request->sizes) {
            foreach ($request->sizes as $sizeId => $data) {
                if(isset($data['quantity']) && $data['quantity'] > 0) {
                    $product->stock()->create([
                        'size_id' => $sizeId,
                        'quantity' => $data['quantity']
                    ]);
                }
            }
        }

        $product->colors()->sync($request->colors ?? []);

        return redirect()->route('admin.products.images', $product)
        ->with('success', 'Producto creado exitosamente. Ahora podés subir imágenes.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Product $product)
    {
        $product->load('stock', 'colors');
        $categories = Category::where('is_active', true)->get();
        $sizes = Size::where('is_active', true)->get();
        $colors = Color::where('is_active', true)->get();

        $stock = $product->stock->keyBy('size_id');

        return view('admin.products.edit', compact('product', 'categories', 'sizes', 'stock', 'colors'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Product $product)
    {
        $request->validate([
            'name' => 'required|max:30',
            'sku' => 'nullable|string|max:50|unique:products,sku,' . $product->id,
            'barcode' => 'nullable|digits_between:8,14|unique:products,barcode,' . $product->id,
            'description' => 'nullable|string|max:500',
            'price' => 'required|numeric|min:0',
            'cost' => 'required|numeric|min:0',
            'category_id' => 'nullable|exists:categories,id',
            'sizes' => 'required|array',
            'sizes.*.quantity' => 'required|integer|min:0',
            'colors' => 'nullable|array',
            'colors.*' => 'exists:colors,id',
        ], [
            'price.min' => 'El precio debe ser un número positivo.',
            'cost.min' => 'El costo debe ser un número positivo.',
            'sizes.*.quantity.required' => 'Debes ingresar stock en los talles.',
            'sizes.*.quantity.integer' => 'El stock debe ser un número válido.',
            'sizes.*.quantity.min' => 'El stock no puede ser negativo.',
        ]);
        try {
            DB::transaction(function () use ($request, $product) {
                $totalStock = collect($request->sizes)->sum('quantity');
                
                $product->update([
                    'name' => $request->name,
                    'sku' => $request->filled('sku') ? $request->sku : $product->sku,
                    'barcode' => $request->barcode ?? $product->barcode,
                    'description' => $request->description,
                    'price' => $request->price,
                    'cost' => $request->cost,
                    'category_id' => $request->category_id,
                    'is_active' => $request->boolean('is_active') && $totalStock > 0,
                    'is_visible' => $request->boolean('is_visible'),
                ]);

                //Resetear stock
                foreach ($request->sizes as $sizeId => $data) {
                    if ($data['quantity'] > 0) {
                        $product->stock()->updateOrCreate(
                            [
                                'product_id' => $product->id,
                                'size_id' => $sizeId
                            ],
                            [
                                'quantity' => $data['quantity']
                            ]
                        );
                    } else {
                        $product->stock()
                            ->where('size_id', $sizeId)
                            ->delete();
                    }
                }
                $product->colors()->sync($request->colors ?? []);
            });
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Ocurrió un error al actualizar el producto: ' . $e->getMessage()]);
        }
        return redirect()->route('admin.products.index')->with('success', 'Producto actualizado');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Product $product)
    {
        if ($product->totalStock() > 0) {
            return back()->with('error', 'No se puede eliminar un producto con stock.');
        }

        if ($product->saleItems()->exists()) {
            $product->update([
                'is_active' => false,
                'is_visible' => false,
            ]);

            return back()->with('warning', 'Producto desactivado porque tiene ventas registradas.');
        }

        $product->delete();

        return back()->with('success', 'Producto eliminado correctamente.');
    }

    /**
     * Toggle active/inactive status
     */
    public function toggle(Product $product)
    {
        $product->update([
            'is_active' => !$product->is_active
        ]);

        return response()->json([
            'is_active' => $product->is_active
        ]);
    }

    /**
     * Toggle visibility in catalog
     */

    public function toggleVisibility(Product $product)
    {
        $product->update([
            'is_visible' => !$product->is_visible
        ]);

        return response()->json([
            'is_visible' => $product->is_visible
        ]);
    }

    public function images(Product $product)
    {
        return view('admin.products.images', compact('product'));
    }
}
