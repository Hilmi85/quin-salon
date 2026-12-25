<?php

namespace Database\Seeders;

use App\Models\Bundle;
use App\Models\Item;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BundleSeeder extends Seeder
{
    public function run(): void
    {
        $definitions = [
            [
                'bundle_code' => 'PAKET_PENGANTIN_JAWA',
                'bundle_name' => 'Paket Pengantin Jawa Lengkap',
                'description' => 'Paket pernikahan adat Jawa dengan kebaya, siger, dan rias pengantin.',
                'package_category' => 'Pernikahan',
                'price' => 850000,
                'rental_duration_days' => 1,
                'image_path' => 'adat.jpg',
                'items' => [
                    'Kebaya Jawa Putri' => 1,
                    'Siger Pengantin' => 1,
                    'Rias Pengantin' => 1,
                ],
            ],
            [
                'bundle_code' => 'PAKET_WISUDA',
                'bundle_name' => 'Paket Wisuda Lengkap',
                'description' => 'Paket wisuda dengan pakaian adat Nusantara dan rias wisuda.',
                'package_category' => 'Wisuda',
                'price' => 650000,
                'rental_duration_days' => 1,
                'image_path' => 'keragaman.jpg',
                'items' => [
                    'Baju Adat Nusantara' => 1,
                    'Rias Wisuda' => 1,
                ],
            ],
            [
                'bundle_code' => 'PAKET_KARNAVAL',
                'bundle_name' => 'Paket Karnaval Nusantara',
                'description' => 'Paket kostum karnaval lengkap dengan aksesoris pendukung untuk panggung.',
                'package_category' => 'Karnaval',
                'price' => 500000,
                'rental_duration_days' => 1,
                'image_path' => 'indo.jpg',
                'items' => [
                    'Kostum Karnaval Nusantara' => 1,
                    'Selendang dan Bros' => 1,
                ],
            ],
        ];

        DB::transaction(function () use ($definitions): void {
            foreach ($definitions as $definition) {
                $items = $definition['items'];
                unset($definition['items']);

                $bundle = Bundle::withTrashed()->updateOrCreate(
                    ['bundle_code' => $definition['bundle_code']],
                    array_merge($definition, [
                        'is_active' => true,
                        'deleted_at' => null,
                    ])
                );

                $bundle->bundleItems()->delete();

                foreach ($items as $itemName => $quantity) {
                    $itemId = Item::where('name', $itemName)->value('id');

                    if ($itemId) {
                        $bundle->bundleItems()->create([
                            'item_id' => $itemId,
                            'quantity' => $quantity,
                        ]);
                    }
                }
            }
        });
    }
}
