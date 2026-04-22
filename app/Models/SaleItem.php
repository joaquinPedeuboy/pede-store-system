<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SaleItem extends Model
{
    protected $fillable = [
        'sale_id',
        'product_id',
        'size_id',
        'quantity',
        'price',
        'subtotal'
    ];

    // Relaciones
    public function product()
    {
        return $this->belongsTo(Product::class)->withTrashed();
    }

    public function size()
    {
        return $this->belongsTo(Size::class);
    }
}
