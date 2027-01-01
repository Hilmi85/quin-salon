<?php

namespace App\Support;

use Illuminate\Database\Eloquent\Builder as EloquentBuilder;
use Illuminate\Database\Query\Builder as QueryBuilder;
use Illuminate\Http\Request;

/**
 * Pembaca parameter query string yang hanya menerima nilai skalar.
 *
 * Parameter berbentuk array (mis. ?q[]=x) tidak boleh dikonversi paksa
 * dengan (string) karena memicu "Array to string conversion" (HTTP 500).
 */
final class QueryString
{
    public const MAX_LENGTH = 100;

    public static function string(Request $request, string $key, string $default = ''): string
    {
        $value = $request->query($key, $default);

        if (! is_scalar($value)) {
            return $default;
        }

        return mb_substr(trim((string) $value), 0, self::MAX_LENGTH);
    }

    /**
     * Pola LIKE "mengandung" dengan wildcard % dan _ dari pengguna di-escape.
     *
     * Memakai tanda seru sebagai karakter escape agar portabel di MySQL,
     * MariaDB, dan SQLite (backslash bukan escape default di SQLite).
     */
    public static function likePattern(string $keyword): string
    {
        return '%'.str_replace(['!', '%', '_'], ['!!', '!%', '!_'], $keyword).'%';
    }

    /**
     * Terapkan klausa LIKE yang aman. $column harus literal nama kolom dari
     * kode aplikasi, bukan masukan pengguna.
     */
    public static function whereLike(
        EloquentBuilder|QueryBuilder $query,
        string $column,
        string $keyword,
        string $boolean = 'and'
    ): void {
        $query->whereRaw($column." like ? escape '!'", [self::likePattern($keyword)], $boolean);
    }
}
