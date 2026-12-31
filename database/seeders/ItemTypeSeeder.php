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
            [
                'name' => 'Pembersih Wajah',
                'slug' => 'pembersih-wajah',
                'description' => 'Produk pembersih untuk rutinitas L2 Skincare.',
                'sort_order' => 5,
            ],
            [
                'name' => 'Toner Wajah',
                'slug' => 'toner-wajah',
                'description' => 'Toner penyegar dan penyeimbang kulit.',
                'sort_order' => 6,
            ],
            [
                'name' => 'Essence & Serum',
                'slug' => 'essence-serum',
                'description' => 'Essence dan serum perawatan kulit.',
                'sort_order' => 7,
            ],
            [
                'name' => 'Pelembap',
                'slug' => 'pelembap',
                'description' => 'Moisturizer dan krim perawatan kulit.',
                'sort_order' => 8,
            ],
            [
                'name' => 'Sunscreen',
                'slug' => 'sunscreen',
                'description' => 'Pelindung kulit dari sinar UV.',
                'sort_order' => 9,
            ],
            [
                'name' => 'Perawatan Jerawat',
                'slug' => 'perawatan-jerawat',
                'description' => 'Produk perawatan khusus jerawat dan kemerahan.',
                'sort_order' => 10,
            ],
            [
                'name' => 'Perawatan Wajah',
                'slug' => 'perawatan-wajah',
                'description' => 'Layanan facial dan perawatan kulit wajah.',
                'sort_order' => 11,
            ],
            [
                'name' => 'Perawatan Tubuh',
                'slug' => 'perawatan-tubuh',
                'description' => 'Layanan scrub, spa, dan perawatan tubuh.',
                'sort_order' => 12,
            ],
            [
                'name' => 'Perawatan Rambut',
                'slug' => 'perawatan-rambut',
                'description' => 'Layanan hair spa, creambath, dan masker rambut.',
                'sort_order' => 13,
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
