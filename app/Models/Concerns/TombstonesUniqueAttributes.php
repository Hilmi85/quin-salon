<?php

namespace App\Models\Concerns;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

/**
 * Kosongkan nilai kolom unik (nama/kode/slug) saat model di-soft-delete.
 *
 * Tabel memakai indeks UNIQUE biasa yang tetap menghitung baris terhapus,
 * sedangkan validasi Rule::unique di aplikasi juga melihat baris terhapus.
 * Tanpa tombstone, data yang sudah dihapus tidak bisa dibuat ulang dengan
 * nama/kode yang sama. Nilai tombstone dijamin unik lewat id + timestamp.
 */
trait TombstonesUniqueAttributes
{
    abstract protected function tombstoneAttributes(): array;

    public static function bootTombstonesUniqueAttributes(): void
    {
        static::deleting(function (Model $model): void {
            if (method_exists($model, 'isForceDeleting') && $model->isForceDeleting()) {
                return;
            }

            $updates = [];

            foreach ($model->tombstoneAttributes() as $attribute) {
                $value = $model->getAttribute($attribute);
                $updates[$attribute] = self::tombstoneValue($value, $model->getKey());
            }

            $updates = array_filter($updates, static fn (?string $value): bool => $value !== null);

            if ($updates !== []) {
                $model->forceFill($updates)->saveQuietly();
            }
        });
    }

    public static function tombstoneValue(mixed $value, mixed $key): ?string
    {
        if (! is_string($value) || $value === '' || str_contains($value, '#deleted-')) {
            return null;
        }

        $suffix = '#deleted-'.(is_scalar($key) ? (string) $key : '0').'-'.now()->format('YmdHis');
        $maxLength = max(0, 255 - strlen($suffix));

        return Str::substr($value, 0, $maxLength).$suffix;
    }
}
