<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Sale;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SaleController extends Controller
{
    public function store(Request $request)
    {
        DB::transaction(function() use ($request) {

            $request->validate([
                'items' => 'required|array|min:1',
                'items.*.product_id' => 'required|exists:products,id',
                'items.*.size_id' => 'required|exists:sizes,id',
                'items.*.quantity' => 'required|integer|min:1|max:1000',
            ]);

            $total = 0;

            $sale = Sale::create([
                'user_id' => auth()->id(),
                'total' => 0
            ]);

            foreach ($request->items as $item) {

                $product = Product::findOrFail($item['product_id']);

                $stock = $product->stock()
                    ->where('size_id', $item['size_id'])
                    ->lockForUpdate()
                    ->first();

                if (!$stock) {
                    throw new \Exception('No hay stock');
                }

                if ($stock->quantity < $item['quantity']) {
                    throw new \Exception('Stock insuficiente');
                }

                // 🔥 descontar stock
                $stock->decrease($item['quantity']);

                $price = $product->price;
                $subtotal = $price * $item['quantity'];

                $sale->items()->create([
                    'product_id' => $product->id,
                    'size_id' => $item['size_id'],
                    'quantity' => $item['quantity'],
                    'price' => $price,
                    'subtotal' => $subtotal
                ]);

                $total += $subtotal;
            }

            $sale->update(['total' => $total]);
        });

        return back()->with('success', 'Venta realizada');
    }
}
