<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Tool;
use App\Models\Category;
use Illuminate\Support\Str;

class ToolSeeder extends Seeder
{
    public function run(): void
    {
        $tools = [
            // ================= ELEKTRONIK =================
            [
                'category' => 'Elektronik',
                'name' => 'Laptop Asus',
                'price' => 50000,
            ],
            [
                'category' => 'Elektronik',
                'name' => 'Laptop Lenovo',
                'price' => 45000,
            ],

            // ================= MULTIMEDIA =================
            [
                'category' => 'Alat Multimedia',
                'name' => 'Kamera DSLR Canon',
                'price' => 75000,
            ],
            [
                'category' => 'Alat Multimedia',
                'name' => 'Tripod Kamera',
                'price' => 15000,
            ],

            // ================= TEKNIK =================
            [
                'category' => 'Peralatan Teknik',
                'name' => 'Bor Listrik',
                'price' => 30000,
            ],
            [
                'category' => 'Peralatan Teknik',
                'name' => 'Multimeter',
                'price' => 20000,
            ],

            // ================= ATK =================
            [
                'category' => 'ATK',
                'name' => 'Proyektor',
                'price' => 60000,
            ],
        ];

        foreach ($tools as $item) {

            $category = Category::where('name', $item['category'])->first();

            if ($category) {
                Tool::firstOrCreate(
                    ['name' => $item['name']],
                    [
                        'category_id' => $category->id,
                        'code' => strtoupper(Str::random(6)),
                        'condition' => 'baik',
                        'status' => 'available',
                        'stock_available' => 5,
                        'stock_total' => 5,
                        'rental_price' => $item['price'],
                        'description' => $item['name'] . ' dalam kondisi baik dan siap digunakan.',
                    ]
                );
            }
        }
    }
}