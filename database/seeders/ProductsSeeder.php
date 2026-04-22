<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\ProductSizeStock;
use App\Models\Size;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ProductsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = Category::all()->keyBy('slug');
        $sizes = Size::all()->keyBy(fn ($size) => $size->type . ':' . $size->name);

        $products = [
            [
                'name' => 'Cuadro abstracto beige',
                'category' => 'cuadros',
                'description' => 'Cuadro decorativo en tonos beige y blanco, ideal para livings modernos.',
                'price' => 18900,
                'cost' => 9500,
                'sku' => 'CUA-001',
                'stocks' => [
                    'cuadros:30x40' => 8,
                    'cuadros:40x60' => 5,
                ],
            ],
            [
                'name' => 'Cuadro line art mujer',
                'category' => 'cuadros',
                'description' => 'Lámina minimalista line art para decorar habitaciones y espacios de trabajo.',
                'price' => 17400,
                'cost' => 8500,
                'sku' => 'CUA-002',
                'stocks' => [
                    'cuadros:30x40' => 10,
                    'cuadros:40x60' => 6,
                ],
            ],
            [
                'name' => 'Cuadro paisaje minimalista',
                'category' => 'cuadros',
                'description' => 'Diseño de paisaje suave y moderno para decoración neutra.',
                'price' => 19600,
                'cost' => 9800,
                'sku' => 'CUA-003',
                'stocks' => [
                    'cuadros:40x60' => 7,
                    'cuadros:50x70' => 4,
                ],
            ],
            [
                'name' => 'Espejo redondo negro 60cm',
                'category' => 'espejos',
                'description' => 'Espejo redondo con marco negro, ideal para hall de entrada o baño.',
                'price' => 28900,
                'cost' => 14500,
                'sku' => 'ESP-001',
                'stocks' => [
                    'general:UNICO' => 12,
                ],
            ],
            [
                'name' => 'Espejo orgánico dorado',
                'category' => 'espejos',
                'description' => 'Espejo con forma orgánica y terminación dorada para ambientes elegantes.',
                'price' => 32100,
                'cost' => 16000,
                'sku' => 'ESP-002',
                'stocks' => [
                    'general:UNICO' => 6,
                ],
            ],
            [
                'name' => 'Vela aromática vainilla 200g',
                'category' => 'velas',
                'description' => 'Vela perfumada con aroma suave a vainilla, en frasco de vidrio.',
                'price' => 8200,
                'cost' => 3900,
                'sku' => 'VEL-001',
                'stocks' => [
                    'general:UNICO' => 25,
                ],
            ],
            [
                'name' => 'Vela aromática lavanda 200g',
                'category' => 'velas',
                'description' => 'Vela decorativa y aromática con fragancia relajante a lavanda.',
                'price' => 8200,
                'cost' => 3900,
                'sku' => 'VEL-002',
                'stocks' => [
                    'general:UNICO' => 24,
                ],
            ],
            [
                'name' => 'Manta tejida cruda',
                'category' => 'textiles',
                'description' => 'Manta suave color crudo para sillones, camas y decoración cálida.',
                'price' => 24500,
                'cost' => 12000,
                'sku' => 'TEX-001',
                'stocks' => [
                    'general:UNICO' => 9,
                ],
            ],
            [
                'name' => 'Almohadón lino natural',
                'category' => 'textiles',
                'description' => 'Almohadón de lino con textura natural y estilo minimalista.',
                'price' => 14600,
                'cost' => 7200,
                'sku' => 'TEX-002',
                'stocks' => [
                    'general:UNICO' => 16,
                ],
            ],
            [
                'name' => 'Tapiz de pared macramé',
                'category' => 'textiles',
                'description' => 'Tapiz tejido a mano para dar un toque boho a cualquier ambiente.',
                'price' => 19800,
                'cost' => 9400,
                'sku' => 'TEX-003',
                'stocks' => [
                    'general:UNICO' => 7,
                ],
            ],
            [
                'name' => 'Canasto organizador mimbre',
                'category' => 'organizacion',
                'description' => 'Canasto decorativo y funcional para guardar mantas, juguetes o ropa.',
                'price' => 16700,
                'cost' => 8200,
                'sku' => 'ORG-001',
                'stocks' => [
                    'general:UNICO' => 14,
                ],
            ],
            [
                'name' => 'Caja organizadora de lino',
                'category' => 'organizacion',
                'description' => 'Caja rígida con tela de lino para guardar accesorios y objetos pequeños.',
                'price' => 12100,
                'cost' => 5900,
                'sku' => 'ORG-002',
                'stocks' => [
                    'general:UNICO' => 18,
                ],
            ],
            [
                'name' => 'Lámpara de mesa nórdica',
                'category' => 'iluminacion',
                'description' => 'Lámpara de diseño simple con estética nórdica para mesas y escritorios.',
                'price' => 27400,
                'cost' => 13600,
                'sku' => 'LUM-001',
                'stocks' => [
                    'general:UNICO' => 8,
                ],
            ],
            [
                'name' => 'Lámpara colgante industrial',
                'category' => 'iluminacion',
                'description' => 'Lámpara colgante de estilo industrial para comedor o cocina.',
                'price' => 36500,
                'cost' => 18300,
                'sku' => 'LUM-002',
                'stocks' => [
                    'general:UNICO' => 5,
                ],
            ],
            [
                'name' => 'Maceta cerámica blanca',
                'category' => 'macetas',
                'description' => 'Maceta decorativa de cerámica blanca para plantas pequeñas o medianas.',
                'price' => 9900,
                'cost' => 4700,
                'sku' => 'MAC-001',
                'stocks' => [
                    'general:UNICO' => 20,
                ],
            ],
            [
                'name' => 'Portamaceta colgante',
                'category' => 'macetas',
                'description' => 'Portamaceta colgante de diseño simple para decorar balcones o interiores.',
                'price' => 11300,
                'cost' => 5400,
                'sku' => 'MAC-002',
                'stocks' => [
                    'general:UNICO' => 15,
                ],
            ],
            [
                'name' => 'Bandeja decorativa madera',
                'category' => 'accesorios',
                'description' => 'Bandeja de madera para centros de mesa, velas u objetos decorativos.',
                'price' => 14900,
                'cost' => 7300,
                'sku' => 'ACC-001',
                'stocks' => [
                    'general:UNICO' => 13,
                ],
            ],
            [
                'name' => 'Jarrón decorativo alto',
                'category' => 'accesorios',
                'description' => 'Jarrón decorativo de estilo moderno para mesas, estantes o livings.',
                'price' => 21900,
                'cost' => 10700,
                'sku' => 'ACC-002',
                'stocks' => [
                    'general:UNICO' => 10,
                ],
            ],
            [
                'name' => 'Reloj de pared negro',
                'category' => 'accesorios',
                'description' => 'Reloj de pared simple y elegante para cocina, oficina o living.',
                'price' => 17900,
                'cost' => 8900,
                'sku' => 'ACC-003',
                'stocks' => [
                    'general:UNICO' => 11,
                ],
            ],
            [
                'name' => 'Centro de mesa de cemento',
                'category' => 'accesorios',
                'description' => 'Centro decorativo de cemento con estilo industrial y minimalista.',
                'price' => 13100,
                'cost' => 6400,
                'sku' => 'ACC-004',
                'stocks' => [
                    'general:UNICO' => 17,
                ],
            ],
        ];

        foreach ($products as $item) {
            $category = $categories[$item['category']] ?? null;

            if (! $category) {
                continue;
            }

            $product = Product::updateOrCreate(
                ['slug' => Str::slug($item['name'])],
                [
                    'category_id' => $category->id,
                    'name' => $item['name'],
                    'sku' => $item['sku'],
                    'description' => $item['description'],
                    'price' => $item['price'],
                    'cost' => $item['cost'],
                    'is_visible' => true,
                    'is_active' => true,
                ]
            );

            foreach ($item['stocks'] as $sizeKey => $quantity) {
                $size = $sizes[$sizeKey] ?? null;

                if (! $size) {
                    continue;
                }

                ProductSizeStock::updateOrCreate(
                    [
                        'product_id' => $product->id,
                        'size_id' => $size->id,
                    ],
                    [
                        'quantity' => $quantity,
                        'low_stock_threshold' => 5,
                    ]
                );
            }
        }
    }
}
