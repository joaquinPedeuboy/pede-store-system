<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductSizeStock extends Model
{
    protected $fillable = [
        'product_id',
        'size_id',
        'quantity',
        'low_stock_threshold'
    ];

    // relacion
    public function product()
    {
        return $this->belongsTo(Product::class)->withTrashed();
    }

    public function size()
    {
        return $this->belongsTo(Size::class);
    }

    // descontar stock
    public function decrease($amount)
    {
        if ($this->quantity < $amount) {
            throw new \Exception('Stock insuficiente');
        }

        $this->quantity -= $amount;
        $this->save();
    }

    public function isLowStock()
    {
        if ($this->quantity == 0) {
            return 'out';
        }

        if ($this->quantity < ($this->low_stock_threshold ?? 5)) {
            return 'low';
        }

        return 'ok';
    }
}
