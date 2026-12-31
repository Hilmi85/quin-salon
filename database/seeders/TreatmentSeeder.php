<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Item;
use Illuminate\Database\Seeder;

class TreatmentSeeder extends Seeder
{
    public function run(): void
    {
        $categoryId = Category::where('slug', Category::SLUG_TREATMENT)->value('id');

        if (! $categoryId) {
            return;
        }

        $items = [
            [
                'name' => 'Facial Brightening Glow',
                'description' => 'Rangkaian facial untuk membantu mencerahkan dan menyegarkan kulit wajah. Meliputi pembersihan mendalam, pengangkatan sel kulit mati, masker pencerah, serta pijat wajah yang menenangkan.',
                'price' => 120000,
                'price_unit' => 'per sesi',
                'item_type' => 'perawatan-wajah',
                'adat_category' => '60 menit',
                'gender' => 'Unisex',
                'img' => 'treatment-facial-brightening.jpg',
                'sort_order' => 18,
            ],
            [
                'name' => 'Facial Acne Care',
                'description' => 'Perawatan wajah khusus untuk kulit berjerawat dan rentan kemerahan. Pembersihan dilakukan dengan lembut, dilanjutkan dengan masker penenang dan perawatan titik pada area jerawat.',
                'price' => 135000,
                'price_unit' => 'per sesi',
                'item_type' => 'perawatan-wajah',
                'adat_category' => '60 menit',
                'gender' => 'Unisex',
                'img' => 'treatment-facial-acne.jpg',
                'sort_order' => 19,
            ],
            [
                'name' => 'Hydrafacial Deep Hydration',
                'description' => 'Perawatan intensif untuk menghidrasi dan menyegarkan kulit wajah secara mendalam. Membantu kulit terasa lebih lembut, kenyal, dan bercahaya setelah satu sesi.',
                'price' => 250000,
                'price_unit' => 'per sesi',
                'item_type' => 'perawatan-wajah',
                'adat_category' => '75 menit',
                'gender' => 'Unisex',
                'img' => 'treatment-hydrafacial.jpg',
                'sort_order' => 20,
            ],
            [
                'name' => 'Body Scrub & Brightening',
                'description' => 'Lulur dan scrub tubuh untuk membantu mengangkat sel kulit mati serta mencerahkan kulit. Diakhiri dengan pelembap tubuh agar kulit terasa halus dan lembut.',
                'price' => 150000,
                'price_unit' => 'per sesi',
                'item_type' => 'perawatan-tubuh',
                'adat_category' => '60 menit',
                'gender' => 'Perempuan',
                'img' => 'treatment-body-scrub.jpg',
                'sort_order' => 21,
            ],
            [
                'name' => 'Body Spa & Relaxing Massage',
                'description' => 'Paket body spa dengan pijat relaksasi untuk membantu melepas lelah dan menenangkan tubuh. Dilengkapi lulur lembut serta aroma terapi yang nyaman.',
                'price' => 200000,
                'price_unit' => 'per sesi',
                'item_type' => 'perawatan-tubuh',
                'adat_category' => '90 menit',
                'gender' => 'Unisex',
                'img' => 'treatment-body-spa.jpg',
                'sort_order' => 22,
            ],
            [
                'name' => 'Hair Spa & Creambath',
                'description' => 'Perawatan rambut dengan creambath dan pijat kulit kepala untuk membantu menjaga kelembutan serta kesehatan rambut. Cocok untuk rambut yang kering atau lelah setelah aktivitas.',
                'price' => 110000,
                'price_unit' => 'per sesi',
                'item_type' => 'perawatan-rambut',
                'adat_category' => '60 menit',
                'gender' => 'Perempuan',
                'img' => 'treatment-hair-spa.jpg',
                'sort_order' => 23,
            ],
            [
                'name' => 'Hair Mask Repair',
                'description' => 'Masker rambut untuk membantu merawat rambut kusam dan bercabang. Rambut terasa lebih lembut, mudah diatur, dan tampak lebih sehat setelah perawatan.',
                'price' => 95000,
                'price_unit' => 'per sesi',
                'item_type' => 'perawatan-rambut',
                'adat_category' => '45 menit',
                'gender' => 'Perempuan',
                'img' => 'treatment-hair-mask.jpg',
                'sort_order' => 24,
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
