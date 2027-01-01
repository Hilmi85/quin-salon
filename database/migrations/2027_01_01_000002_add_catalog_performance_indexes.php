<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Indeks tambahan non-destruktif untuk pola filter/urut yang dipakai
     * halaman publik dan panel admin.
     *
     * @var array<string, array<string, list<string>>>
     */
    private array $indexes = [
        'categories' => [
            'categories_active_sort_index' => ['is_active', 'sort_order'],
        ],
        'items' => [
            'items_public_order_index' => ['is_active', 'deleted_at', 'sort_order'],
            'items_category_active_index' => ['category_id', 'is_active', 'deleted_at'],
            'items_popular_index' => ['is_active', 'deleted_at', 'inquiry_clicks'],
        ],
        'bundles' => [
            'bundles_active_recent_index' => ['is_active', 'deleted_at', 'created_at'],
            'bundles_active_category_index' => ['is_active', 'package_category'],
        ],
        'testimonials' => [
            'testimonials_active_order_index' => ['is_active', 'deleted_at', 'sort_order'],
        ],
    ];

    public function up(): void
    {
        foreach ($this->indexes as $tableName => $tableIndexes) {
            if (! Schema::hasTable($tableName)) {
                continue;
            }

            foreach ($tableIndexes as $indexName => $columns) {
                if (Schema::hasIndex($tableName, $indexName)) {
                    continue;
                }

                Schema::table($tableName, function (Blueprint $table) use ($columns, $indexName): void {
                    $table->index($columns, $indexName);
                });
            }
        }
    }

    public function down(): void
    {
        foreach (array_reverse($this->indexes, true) as $tableName => $tableIndexes) {
            if (! Schema::hasTable($tableName)) {
                continue;
            }

            foreach (array_reverse($tableIndexes, true) as $indexName => $columns) {
                if (! Schema::hasIndex($tableName, $indexName)) {
                    continue;
                }

                Schema::table($tableName, function (Blueprint $table) use ($indexName): void {
                    $table->dropIndex($indexName);
                });
            }
        }
    }
};
