<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tambahkan kategori Pakaian Pernikahan ke database yang sudah berjalan
     * agar data kategori di admin dan halaman katalog tetap sinkron.
     */
    public function up(): void
    {
        if (! Schema::hasTable('categories')) {
            return;
        }

        $now = now();
        $existing = DB::table('categories')
            ->where('slug', 'baju-pernikahan')
            ->orWhere('cat_name', 'Pakaian Pernikahan')
            ->first();

        if ($existing) {
            DB::table('categories')
                ->where('id', $existing->id)
                ->update([
                    'cat_name' => 'Pakaian Pernikahan',
                    'slug' => 'baju-pernikahan',
                    'description' => 'Koleksi pakaian pernikahan untuk pengantin, keluarga, dan tamu acara.',
                    'show_in_navbar' => true,
                    'is_active' => true,
                    'deleted_at' => null,
                    'updated_at' => $now,
                ]);

            return;
        }

        DB::table('categories')
            ->whereNull('deleted_at')
            ->where('sort_order', '>=', 3)
            ->increment('sort_order');

        DB::table('categories')->insert([
            'cat_name' => 'Pakaian Pernikahan',
            'slug' => 'baju-pernikahan',
            'description' => 'Koleksi pakaian pernikahan untuk pengantin, keluarga, dan tamu acara.',
            'show_in_navbar' => true,
            'sort_order' => 3,
            'is_active' => true,
            'deleted_at' => null,
            'created_at' => $now,
            'updated_at' => $now,
        ]);
    }

    public function down(): void
    {
        if (! Schema::hasTable('categories')) {
            return;
        }

        $category = DB::table('categories')->where('slug', 'baju-pernikahan')->first();

        if (! $category) {
            return;
        }

        $hasItems = Schema::hasTable('items')
            && DB::table('items')->where('category_id', $category->id)->exists();

        if ($hasItems) {
            return;
        }

        DB::table('categories')->where('id', $category->id)->delete();

        DB::table('categories')
            ->whereNull('deleted_at')
            ->where('sort_order', '>', 3)
            ->decrement('sort_order');
    }
};
