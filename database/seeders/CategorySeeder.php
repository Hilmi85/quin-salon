<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'cat_name' => 'Pakaian Adat',
                'slug' => 'baju-adat',
                'description' => 'Koleksi pakaian adat untuk pernikahan, lamaran, wisuda, dan acara budaya.',
                'show_in_navbar' => true,
                'sort_order' => 1,
            ],
            [
                'cat_name' => 'Pakaian Karnaval',
                'slug' => 'baju-karnaval',
                'description' => 'Kostum karnaval dan pertunjukan untuk panggung, parade, dan lomba.',
                'show_in_navbar' => true,
                'sort_order' => 2,
            ],
            [
                'cat_name' => 'Aksesoris',
                'slug' => 'aksesoris',
                'description' => 'Siger, selendang, bros, dan pelengkap penampilan lainnya.',
                'show_in_navbar' => true,
                'sort_order' => 3,
            ],
            [
                'cat_name' => 'Jasa Rias',
                'slug' => 'jasa-rias',
                'description' => 'Layanan rias pengantin, wisuda, dan acara spesial.',
                'show_in_navbar' => true,
                'sort_order' => 4,
            ],
            [
                'cat_name' => 'Jasa Lainnya',
                'slug' => 'jasa-lainnya',
                'description' => 'Dekorasi, dokumentasi, dan layanan pendukung acara.',
                'show_in_navbar' => false,
                'sort_order' => 5,
            ],
        ];

        foreach ($categories as $category) {
            Category::withTrashed()->updateOrCreate(
                ['slug' => $category['slug']],
                array_merge($category, [
                    'is_active' => true,
                    'deleted_at' => null,
                ])
            );
        }
    }
}
