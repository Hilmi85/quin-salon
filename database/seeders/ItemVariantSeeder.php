<?php

namespace Database\Seeders;

use App\Models\Item;
use App\Models\ItemVariant;
use Illuminate\Database\Seeder;

class ItemVariantSeeder extends Seeder
{
    public function run(): void
    {
        $variants = [
            ['item' => 'Kebaya Jawa Putri', 'sku_code' => 'KJP-S', 'size' => 'S', 'color' => 'Merah', 'price' => 250000, 'stock' => 3],
            ['item' => 'Kebaya Jawa Putri', 'sku_code' => 'KJP-M', 'size' => 'M', 'color' => 'Merah', 'price' => 250000, 'stock' => 5],
            ['item' => 'Kebaya Jawa Putri', 'sku_code' => 'KJP-L', 'size' => 'L', 'color' => 'Merah', 'price' => 275000, 'stock' => 2],
            ['item' => 'Beskap Jawa Putra', 'sku_code' => 'BJP-M', 'size' => 'M', 'color' => 'Hitam', 'price' => 275000, 'stock' => 3],
            ['item' => 'Beskap Jawa Putra', 'sku_code' => 'BJP-L', 'size' => 'L', 'color' => 'Hitam', 'price' => 275000, 'stock' => 4],
            ['item' => 'Baju Adat Nusantara', 'sku_code' => 'BAN-ALL', 'size' => 'All Size', 'color' => 'Campur', 'price' => 300000, 'stock' => 6],
            ['item' => 'Kostum Karnaval Nusantara', 'sku_code' => 'KKN-ALL', 'size' => 'All Size', 'color' => 'Multicolor', 'price' => 350000, 'stock' => 2],
            ['item' => 'Kostum Karnaval Anak', 'sku_code' => 'KKA-ALL', 'size' => 'All Size', 'color' => 'Multicolor', 'price' => 200000, 'stock' => 4],
            ['item' => 'Siger Pengantin', 'sku_code' => 'SGR-STD', 'size' => 'All Size', 'color' => 'Emas', 'price' => 100000, 'stock' => 3],
            ['item' => 'Selendang dan Bros', 'sku_code' => 'SDB-STD', 'size' => 'All Size', 'color' => 'Emas', 'price' => 75000, 'stock' => 8],
        ];

        foreach ($variants as $variant) {
            $itemId = Item::where('name', $variant['item'])->value('id');

            if (! $itemId) {
                continue;
            }

            ItemVariant::updateOrCreate(
                ['sku_code' => $variant['sku_code']],
                [
                    'item_id' => $itemId,
                    'size' => $variant['size'],
                    'color' => $variant['color'],
                    'price' => $variant['price'],
                    'stock' => $variant['stock'],
                    'is_active' => true,
                ]
            );
        }
    }
}
