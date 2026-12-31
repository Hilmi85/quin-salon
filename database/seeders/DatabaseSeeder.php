<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            RoleSeeder::class,
            UserSeeder::class,
            SettingSeeder::class,
            CategorySeeder::class,
            ItemTypeSeeder::class,
            ItemSeeder::class,
            SkincareSeeder::class,
            TreatmentSeeder::class,
            BundleSeeder::class,
            TestimonialSeeder::class,
        ]);
    }
}
