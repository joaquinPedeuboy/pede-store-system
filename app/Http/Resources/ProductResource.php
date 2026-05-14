<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProductResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'slug' => $this->slug,
            'sku' => $this->sku,
            'price' => (float) $this->price,
            'description' => $this->description,

            'category' => $this->category ? [
                'id' => $this->category->id,
                'name' => $this->category->name,
                'slug' => $this->category->slug,
            ] : null,

            'main_image' => $this->mainImage?->path
                ? asset('storage/' . $this->mainImage->path)
                : null,

            'images' => $this->images->map(fn ($img) => [
                'id' => $img->id,
                'url' => asset('storage/' . $img->path),
                'is_main' => (bool) $img->is_main,
            ]),

            'colors' => $this->colors->map(fn ($color) => [
                'id' => $color->id,
                'name' => $color->name,
                'hex_code' => $color->hex_code,
            ]),

            'sizes' => $this->stock->map(fn ($stock) => [
                'id' => $stock->size->id,
                'name' => $stock->size->name,
                'quantity' => $stock->quantity,
            ]),

            'in_stock' => $this->stock->sum('quantity') > 0,
            'stock_total' => $this->stock->sum('quantity'),
        ];
    }
}
