<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Size extends Model
{
    protected $fillable = [
        'name',
        'type',
        'is_active'
    ];

    // Relacion

    public function products()
    {
        return $this->belongsToMany(Product::class, 'product_size_stocks')
            ->withPivot('quantity', 'low_stock_threshold')
            ->withTimestamps();
    }

    public function stocks()
    {
        return $this->hasMany(ProductSizeStock::class);
    }
}
