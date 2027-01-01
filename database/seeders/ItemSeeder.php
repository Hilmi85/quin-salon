<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Item;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ItemSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            [
                'category_slug' => 'baju-adat',
                'name' => 'Kebaya Jawa Putri',
                'description' => 'Kebaya adat Jawa dengan detail bordir halus, cocok untuk pernikahan, lamaran, dan wisuda.',
                'price' => 250000,
                'price_unit' => 'per 3 hari',
                'item_type' => 'pakaian',
                'adat_category' => 'Jawa',
                'gender' => 'Perempuan',
                'img' => 'adat.jpg',
                'sort_order' => 1,
                'inquiry_clicks' => 120,
            ],
            [
                'category_slug' => 'baju-adat',
                'name' => 'Beskap Jawa Putra',
                'description' => 'Setelan beskap pria dengan motif klasik untuk acara adat dan resepsi.',
                'price' => 275000,
                'price_unit' => 'per 3 hari',
                'item_type' => 'pakaian',
                'adat_category' => 'Jawa',
                'gender' => 'Laki-laki',
                'img' => '1778035670.jpg',
                'sort_order' => 2,
                'inquiry_clicks' => 85,
            ],
            [
                'category_slug' => 'baju-adat',
                'name' => 'Baju Adat Nusantara',
                'description' => 'Pilihan pakaian adat Nusantara untuk foto keluarga, pentas seni, dan acara sekolah.',
                'price' => 300000,
                'price_unit' => 'per 3 hari',
                'item_type' => 'pakaian',
                'adat_category' => 'Nusantara',
                'gender' => 'Unisex',
                'img' => 'keragaman.jpg',
                'sort_order' => 3,
                'inquiry_clicks' => 64,
            ],
            [
                'category_slug' => 'baju-karnaval',
                'name' => 'Kostum Karnaval Nusantara',
                'description' => 'Kostum karnaval megah dengan warna cerah untuk parade dan panggung pertunjukan.',
                'price' => 350000,
                'price_unit' => 'per 3 hari',
                'item_type' => 'pakaian',
                'adat_category' => 'Karnaval',
                'gender' => 'Unisex',
                'img' => 'indo.jpg',
                'sort_order' => 4,
                'inquiry_clicks' => 42,
            ],
            [
                'category_slug' => 'baju-karnaval',
                'name' => 'Kostum Karnaval Anak',
                'description' => 'Kostum karnaval anak yang ringan dan nyaman untuk lomba serta pawai sekolah.',
                'price' => 200000,
                'price_unit' => 'per 3 hari',
                'item_type' => 'pakaian',
                'adat_category' => 'Karnaval',
                'gender' => 'Anak-anak',
                'img' => '1778035782.jpg',
                'sort_order' => 5,
                'inquiry_clicks' => 31,
            ],
            [
                'category_slug' => 'aksesoris',
                'name' => 'Siger Pengantin',
                'description' => 'Siger pengantin dengan ornamen emas untuk melengkapi riasan adat.',
                'price' => 100000,
                'price_unit' => 'per 3 hari',
                'item_type' => 'aksesoris',
                'adat_category' => 'Jawa',
                'gender' => 'Perempuan',
                'img' => '1778035965.jpg',
                'sort_order' => 6,
                'inquiry_clicks' => 48,
            ],
            [
                'category_slug' => 'aksesoris',
                'name' => 'Selendang dan Bros',
                'description' => 'Set selendang dan bros untuk mempermanis tampilan kebaya atau pakaian adat.',
                'price' => 75000,
                'price_unit' => 'per 3 hari',
                'item_type' => 'aksesoris',
                'adat_category' => 'Nusantara',
                'gender' => 'Perempuan',
                'img' => '1778121188.jpg',
                'sort_order' => 7,
                'inquiry_clicks' => 36,
            ],
            [
                'category_slug' => 'jasa-rias',
                'name' => 'Rias Pengantin',
                'description' => 'Layanan rias pengantin profesional, termasuk konsultasi tampilan dan retouch di lokasi.',
                'price' => 500000,
                'price_unit' => 'per orang',
                'item_type' => 'jasa_rias',
                'adat_category' => null,
                'gender' => 'Perempuan',
                'img' => '1778121353.jpg',
                'sort_order' => 8,
                'inquiry_clicks' => 287,
            ],
            [
                'category_slug' => 'jasa-rias',
                'name' => 'Rias Wisuda',
                'description' => 'Riasan wisuda natural dan tahan lama untuk hari kelulusan.',
                'price' => 300000,
                'price_unit' => 'per orang',
                'item_type' => 'jasa_rias',
                'adat_category' => null,
                'gender' => 'Perempuan',
                'img' => '1778192453.jpg',
                'sort_order' => 9,
                'inquiry_clicks' => 150,
            ],
            [
                'category_slug' => 'jasa-lainnya',
                'name' => 'Dekorasi dan Dokumentasi',
                'description' => 'Paket dekorasi sederhana dan dokumentasi foto untuk acara keluarga maupun sekolah.',
                'price' => 750000,
                'price_unit' => 'per paket',
                'item_type' => 'jasa_lainnya',
                'adat_category' => null,
                'gender' => null,
                'img' => '1784933830.jpg',
                'sort_order' => 10,
                'inquiry_clicks' => 95,
            ],
        ];

        foreach ($items as $item) {
            $categoryId = Category::where('slug', $item['category_slug'])->value('id');

            $seededItem = Item::withTrashed()->updateOrCreate(
                ['name' => $item['name']],
                [
                    'category_id' => $categoryId,
                    'description' => $item['description'],
                    'price' => $item['price'],
                    'price_unit' => $item['price_unit'],
                    'item_type' => $item['item_type'],
                    'adat_category' => $item['adat_category'],
                    'gender' => $item['gender'],
                    'img' => $item['img'],
                    'is_active' => true,
                    'sort_order' => $item['sort_order'],
                    'deleted_at' => null,
                ]
            );

            // inquiry_clicks tidak mass assignable; isi data dummy untuk ranking beranda.
            DB::table('items')
                ->where('id', $seededItem->id)
                ->update(['inquiry_clicks' => $item['inquiry_clicks']]);
        }
    }
}
