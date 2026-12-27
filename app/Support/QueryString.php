<?php

namespace App\Support;

use Illuminate\Http\Request;

/**
 * Pembaca parameter query string yang hanya menerima nilai skalar.
 *
 * Parameter berbentuk array (mis. ?q[]=x) tidak boleh dikonversi paksa
 * dengan (string) karena memicu "Array to string conversion" (HTTP 500).
 */
final class QueryString
{
    public static function string(Request $request, string $key, string $default = ''): string
    {
        $value = $request->query($key, $default);

        if (! is_scalar($value)) {
            return $default;
        }

        return trim((string) $value);
    }
}
