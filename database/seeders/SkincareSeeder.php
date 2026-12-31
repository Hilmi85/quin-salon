<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Item;
use Illuminate\Database\Seeder;

class SkincareSeeder extends Seeder
{
    public function run(): void
    {
        $categoryId = Category::where('slug', Category::SLUG_SKINCARE)->value('id');

        if (! $categoryId) {
            return;
        }

        $items = [
            [
                'name' => 'L2 Gentle Facial Wash',
                'description' => 'Pembersih wajah lembut dengan tekstur gel yang membantu mengangkat kotoran dan minyak berlebih tanpa membuat kulit terasa kering. Cocok untuk pemakaian pagi dan malam hari.',
                'price' => 85000,
                'price_unit' => 'per botol',
                'item_type' => 'pembersih-wajah',
                'adat_category' => 'Semua jenis kulit',
                'gender' => 'Unisex',
                'img' => 'l2-gentle-facial-wash.jpg',
                'sort_order' => 11,
            ],
            [
                'name' => 'L2 Hydrating Toner',
                'description' => 'Toner ringan dengan kandungan pelembap untuk menyegarkan kulit setelah membersihkan wajah. Membantu menjaga kelembapan dan menenangkan kulit sebelum melanjutkan rangkaian perawatan.',
                'price' => 95000,
                'price_unit' => 'per botol',
                'item_type' => 'toner-wajah',
                'adat_category' => 'Hidrasi & menenangkan',
                'gender' => 'Unisex',
                'img' => 'l2-hydrating-toner.jpg',
                'sort_order' => 12,
            ],
            [
                'name' => 'L2 Brightening Serum',
                'description' => 'Serum konsentrat untuk membantu menyamarkan tampilan kulit kusam dan noda hitam. Teksturnya ringan dan mudah meresap, cocok digunakan rutin pagi atau malam sebelum pelembap.',
                'price' => 165000,
                'price_unit' => 'per botol',
                'item_type' => 'essence-serum',
                'adat_category' => 'Kulit kusam & flek',
                'gender' => 'Unisex',
                'img' => 'l2-brightening-serum.jpg',
                'sort_order' => 13,
            ],
            [
                'name' => 'L2 Barrier Moisturizer',
                'description' => 'Pelembap dengan formulasi ringan untuk membantu menjaga skin barrier serta mengunci kelembapan sepanjang hari. Nyaman digunakan sebelum beraktivitas maupun sebelum tidur.',
                'price' => 135000,
                'price_unit' => 'per botol',
                'item_type' => 'pelembap',
                'adat_category' => 'Skin barrier',
                'gender' => 'Unisex',
                'img' => 'l2-barrier-moisturizer.jpg',
                'sort_order' => 14,
            ],
            [
                'name' => 'L2 Daily Sunscreen SPF 50',
                'description' => 'Tabir surya harian dengan SPF 50 PA++++ untuk membantu melindungi kulit dari paparan sinar UV. Tekstur ringan, tidak lengket, dan nyaman dipakai di bawah riasan.',
                'price' => 115000,
                'price_unit' => 'per botol',
                'item_type' => 'sunscreen',
                'adat_category' => 'Perlindungan UV',
                'gender' => 'Unisex',
                'img' => 'l2-daily-sunscreen.jpg',
                'sort_order' => 15,
            ],
            [
                'name' => 'L2 Acne Care Spot Gel',
                'description' => 'Gel perawatan titik untuk membantu merawat jerawat dan menenangkan kemerahan pada kulit. Praktis dibawa bepergian dan digunakan sesuai kebutuhan.',
                'price' => 75000,
                'price_unit' => 'per tube',
                'item_type' => 'perawatan-jerawat',
                'adat_category' => 'Jerawat & kemerahan',
                'gender' => 'Unisex',
                'img' => 'l2-acne-care-spot-gel.jpg',
                'sort_order' => 16,
            ],
            [
                'name' => 'L2 Nourishing Night Cream',
                'description' => 'Krim malam yang lebih rich untuk membantu regenerasi kulit selama tidur. Memberikan rasa lembut dan terhidrasi saat bangun di pagi hari.',
                'price' => 149000,
                'price_unit' => 'per botol',
                'item_type' => 'pelembap',
                'adat_category' => 'Regenerasi malam',
                'gender' => 'Unisex',
                'img' => 'l2-nourishing-night-cream.jpg',
                'sort_order' => 17,
            ],
        ];

        foreach ($items as $item) {
            Item::withTrashed()->updateOrCreate(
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
        }
    }
}
