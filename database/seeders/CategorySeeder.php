<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Elektronik',
                'description' => 'Peralatan elektronik untuk kegiatan belajar'
            ],
            [
                'name' => 'Alat Multimedia',
                'description' => 'Peralatan untuk dokumentasi dan presentasi'
            ],
            [
                'name' => 'Peralatan Teknik',
                'description' => 'Alat praktik jurusan teknik'
            ],
            [
                'name' => 'ATK',
                'description' => 'Alat tulis kantor'
            ],
        ];

        foreach ($categories as $category) {
            Category::firstOrCreate(
                ['name' => $category['name']],
                $category
            );
        }
    }
}