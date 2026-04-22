<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Color;

class ColorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $colors = [
            ['name' => 'Negro', 'hex_code' => '#000000'],
            ['name' => 'Blanco', 'hex_code' => '#FFFFFF'],
            ['name' => 'Gris', 'hex_code' => '#808080'],
            ['name' => 'Azul', 'hex_code' => '#0000FF'],
            ['name' => 'Azul Marino', 'hex_code' => '#001F3F'],
            ['name' => 'Celeste', 'hex_code' => '#87CEEB'],
            ['name' => 'Rojo', 'hex_code' => '#FF0000'],
            ['name' => 'Bordó', 'hex_code' => '#800020'],
            ['name' => 'Verde', 'hex_code' => '#008000'],
            ['name' => 'Verde Militar', 'hex_code' => '#4B5320'],
            ['name' => 'Amarillo', 'hex_code' => '#FFFF00'],
            ['name' => 'Mostaza', 'hex_code' => '#D4A017'],
            ['name' => 'Naranja', 'hex_code' => '#FFA500'],
            ['name' => 'Rosa', 'hex_code' => '#FFC0CB'],
            ['name' => 'Fucsia', 'hex_code' => '#FF00FF'],
            ['name' => 'Violeta', 'hex_code' => '#8A2BE2'],
            ['name' => 'Lila', 'hex_code' => '#C8A2C8'],
            ['name' => 'Marrón', 'hex_code' => '#8B4513'],
            ['name' => 'Beige', 'hex_code' => '#F5F5DC'],
            ['name' => 'Camel', 'hex_code' => '#C19A6B'],
            ['name' => 'Crema', 'hex_code' => '#FFFDD0'],
            ['name' => 'Plateado', 'hex_code' => '#C0C0C0'],
            ['name' => 'Dorado', 'hex_code' => '#FFD700'],
        ];

        foreach ($colors as $color) {
            Color::updateOrCreate(
                ['name' => $color['name']],
                $color
            );
        }
    }
}
