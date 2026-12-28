<?php

namespace Database\Seeders;

use App\Models\ItemType;
use Illuminate\Database\Seeder;

class ItemTypeSeeder extends Seeder
{
    public function run(): void
    {
        $types = [
            [
                'name' => 'Pakaian',
                'slug' => 'pakaian',
                'description' => 'Pakaian adat dan kostum untuk berbagai acara.',
                'sort_order' => 1,
            ],
            [
                'name' => 'Aksesoris',
                'slug' => 'aksesoris',
                'description' => 'Pelengkap penampilan seperti siger, selendang, dan bros.',
                'sort_order' => 2,
            ],
            [
                'name' => 'Jasa Rias',
                'slug' => 'jasa_rias',
                'description' => 'Layanan rias pengantin, wisuda, dan acara spesial.',
                'sort_order' => 3,
            ],
            [
                'name' => 'Jasa Lainnya',
                'slug' => 'jasa_lainnya',
                'description' => 'Dekorasi, dokumentasi, dan layanan pendukung acara.',
                'sort_order' => 4,
            ],
        ];

        foreach ($types as $type) {
            ItemType::withTrashed()->updateOrCreate(
                ['slug' => $type['slug']],
                array_merge($type, [
                    'is_active' => true,
                    'deleted_at' => null,
                ])
            );
        }
    }
}
