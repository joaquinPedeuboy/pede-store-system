<?php

namespace Database\Seeders;

use App\Models\Size;
use Illuminate\Database\Seeder;

class SizesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $sizes = [
            ['name' => 'UNICO', 'type' => 'general'],
            ['name' => 'CHICO', 'type' => 'general'],
            ['name' => 'MEDIANO', 'type' => 'general'],
            ['name' => 'GRANDE', 'type' => 'general'],

            ['name' => '30x40', 'type' => 'cuadros'],
            ['name' => '40x60', 'type' => 'cuadros'],
            ['name' => '50x70', 'type' => 'cuadros'],
            ['name' => '60x90', 'type' => 'cuadros'],
        ];

        foreach ($sizes as $size) {
            Size::updateOrCreate(
                [
                    'name' => $size['name'],
                    'type' => $size['type'],
                ],
                [
                    'is_active' => true,
                ]
            );
        }
    }
}
