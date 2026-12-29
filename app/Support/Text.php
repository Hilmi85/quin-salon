<?php

namespace App\Support;

/**
 * Pembersih teks masukan admin.
 *
 * - singleLine(): dipakai untuk nama, kode, slug, dan field satu baris.
 * - multiline(): dipakai untuk deskripsi; baris baru dipertahankan agar
 *   penulis dapat membuat paragraf atau daftar.
 */
final class Text
{
    public static function singleLine(mixed $value): ?string
    {
        if ($value === null) {
            return null;
        }

        $value = preg_replace('/\s+/u', ' ', trim((string) $value));

        return $value === '' ? null : $value;
    }

    public static function multiline(mixed $value): ?string
    {
        if ($value === null) {
            return null;
        }

        $value = str_replace(["\r\n", "\r"], "\n", (string) $value);
        $lines = array_map(
            static fn (string $line): string => trim(preg_replace('/[ \t]+/u', ' ', $line) ?? $line),
            explode("\n", $value)
        );
        $value = trim(implode("\n", $lines));
        $value = preg_replace("/\n{3,}/u", "\n\n", $value) ?? $value;

        return $value === '' ? null : $value;
    }
}
