<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Product extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'name',
        'slug',
        'sku',
        'description',
        'price',
        'cost',
        'is_visible',
        'is_active',
        'category_id',
        'barcode'
    ];

    // Relacion

    public function saleItems()
    {
        return $this->hasMany(SaleItem::class);
    }

    public function colors()
    {
        return $this->belongsToMany(Color::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function sizes()
    {
        return $this->belongsToMany(Size::class, 'product_size_stocks')
            ->withPivot('quantity', 'low_stock_threshold')
            ->withTimestamps();
    }

    public function stock()
    {
        return $this->hasMany(ProductSizeStock::class);
    }

    // Helper
    public function totalStock()
    {
        return $this->stock->sum('quantity');
    }

    // Slug automático
    protected static function boot()
    {
        parent::boot();
            
        static::creating(function ($product) {
            $product->slug = self::generateUniqueSlug($product->name);
        });

        static::updating(function ($product) {
            if ($product->isDirty('name')) {
                $product->slug = self::generateUniqueSlug($product->name, $product->id);
            }
        });

        // Eliminar imágenes cuando se elimina el producto
        static::deleting(function ($product) {
            if ($product->images()->exists()) {
                foreach ($product->images as $image) {
                    // Eliminar archivo del almacenamiento
                    \Illuminate\Support\Facades\Storage::disk('public')->delete($image->path);
                    // Eliminar registro de la BD
                    $image->delete();
                }
            }
        });
    }

    public function getStockBySize($sizeId)
    {
        return $this->stock()->where('size_id', $sizeId)->first();
    }

    public function hasMultipleSizes()
    {
        return $this->stock()->count() > 1;
    }

    /**
     * Relación con ProductImage
     */
    public function images()
    {
        return $this->hasMany(ProductImage::class)->orderBy('sort_order');
    }

    public function mainImage()
    {
        return $this->hasOne(ProductImage::class)->where('is_main', true);
    }

    public function getMainImageUrlAttribute()
    {
        return $this->mainImage
            ? asset('storage/' . $this->mainImage->path)
            : null;
    }

    public static function generateUniqueSlug($name, $ignoreId = null)
    {
        $slug = Str::slug($name);
        $original = $slug;
        $count = 1;

        while (
            self::withTrashed()
                ->where('slug', $slug)
                ->when($ignoreId, fn($query) => $query->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = $original . '-' . $count++;
        }

        return $slug;
    }

    
}
