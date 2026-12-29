<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Bebaskan nilai kolom unik milik baris yang sudah di-soft-delete agar
     * nama/kode/slug yang sama dapat dibuat ulang tanpa melanggar indeks UNIQUE.
     * Baris tombstone tidak dapat dikembalikan (down() sengaja no-op).
     */
    public function up(): void
    {
        $targets = [
            'categories' => ['cat_name', 'slug'],
            'item_types' => ['name', 'slug'],
            'bundles' => ['bundle_code'],
            'roles' => ['role_name'],
            'users' => ['username', 'email'],
        ];

        foreach ($targets as $table => $columns) {
            if (! Schema::hasTable($table) || ! Schema::hasColumn($table, 'deleted_at')) {
                continue;
            }

            $rows = DB::table($table)
                ->whereNotNull('deleted_at')
                ->get(array_merge(['id'], $columns));

            foreach ($rows as $row) {
                $updates = [];

                foreach ($columns as $column) {
                    $value = $row->{$column};

                    if (! is_string($value) || $value === '' || str_contains($value, '#deleted-')) {
                        continue;
                    }

                    $suffix = '#deleted-'.$row->id.'-'.date('YmdHis');
                    $updates[$column] = mb_substr($value, 0, max(0, 255 - strlen($suffix))).$suffix;
                }

                if ($updates !== []) {
                    DB::table($table)->where('id', $row->id)->update($updates);
                }
            }
        }
    }

    public function down(): void
    {
        // Tombstone sengaja tidak dibalik agar tidak menabrak indeks UNIQUE.
    }
};
