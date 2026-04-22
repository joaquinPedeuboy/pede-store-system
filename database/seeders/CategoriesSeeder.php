<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategoriesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            ['name' => 'Cuadros', 'description' => 'Cuadros decorativos, láminas y arte mural.'],
            ['name' => 'Espejos', 'description' => 'Espejos decorativos para pared y pie.'],
            ['name' => 'Velas', 'description' => 'Velas aromáticas y decorativas.'],
            ['name' => 'Textiles', 'description' => 'Almohadones, mantas, fundas y tapices.'],
            ['name' => 'Organización', 'description' => 'Canastos, cajas y organizadores para el hogar.'],
            ['name' => 'Iluminación', 'description' => 'Lámparas y luces decorativas.'],
            ['name' => 'Macetas', 'description' => 'Macetas y portamacetas decorativos.'],
            ['name' => 'Accesorios', 'description' => 'Objetos decorativos y complementos para el hogar.'],
        ];

        foreach ($categories as $category) {
            Category::updateOrCreate(
                ['slug' => Str::slug($category['name'])],
                [
                    'name' => $category['name'],
                    'description' => $category['description'],
                    'is_active' => true,
                ]
            );
        }
    }
}
