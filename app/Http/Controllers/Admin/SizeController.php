<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Size;
use Illuminate\Http\Request;

class SizeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Size::withCount('products')->latest();

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                    ->orWhere('type', 'like', '%' . $request->search . '%');
            });
        }

        $sizes = $query->paginate(10)->withQueryString();

        return view('admin.sizes.index', compact('sizes'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.sizes.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|max:50',
            'type' => 'required|max:50',
        ]);

        Size::create([
            'name' => strtoupper($request->name),
            'type' => $request->type,
            'is_active' => true,
        ]);

        return redirect()->route('admin.sizes.index')
            ->with('success', 'Talle creado');
    }

    /**
     * Display the specified resource.
     */
    public function show(Size $size)
    {
        $size->load(['stocks.product.category']);

        $stocks = $size->stocks()
            ->with(['product.category'])
            ->latest()
            ->paginate(10);

        $totalProducts = $size->stocks
            ->pluck('product_id')
            ->unique()
            ->count();

        $totalStock = $size->stocks
            ->sum('quantity');

        $outOfStock = $size->stocks
            ->where('quantity', 0)
            ->count();

        $lowStock = $size->stocks
            ->filter(function ($stock) {
                return $stock->isLowStock() !== 'ok';
            })
            ->count();

        return view('admin.sizes.show', compact(
            'size',
            'stocks',
            'totalProducts',
            'totalStock',
            'outOfStock',
            'lowStock'
        ));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Size $size)
    {
        return view('admin.sizes.edit', compact('size'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Size $size)
    {
        $request->validate([
            'name' => 'required|max:50',
            'type' => 'required|max:50',
        ]);

        $size->update([
            'name' => strtoupper($request->name),
            'type' => $request->type,
        ]);

        return redirect()->route('admin.sizes.index')
            ->with('success', 'Talle actualizado');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Size $size)
    {
        $size->delete();

        return back()->with('success', 'Talle eliminado');
    }
}
