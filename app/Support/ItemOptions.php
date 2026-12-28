<?php

namespace App\Support;

use App\Models\Item;
use App\Models\ItemType;

final class ItemOptions
{
    public const TYPE_CLOTHING = 'pakaian';

    public const TYPE_ACCESSORY = 'aksesoris';

    public const TYPE_MAKEUP_SERVICE = 'jasa_rias';

    public const TYPE_OTHER_SERVICE = 'jasa_lainnya';

    public static function types(): array
    {
        try {
            return ItemType::options(true);
        } catch (\Throwable) {
            return config('rental.item_types', [
                self::TYPE_CLOTHING => 'Pakaian',
                self::TYPE_ACCESSORY => 'Aksesoris',
                self::TYPE_MAKEUP_SERVICE => 'Jasa Rias',
                self::TYPE_OTHER_SERVICE => 'Jasa Lainnya',
            ]);
        }
    }

    public static function allTypes(): array
    {
        try {
            return ItemType::options(false);
        } catch (\Throwable) {
            return self::types();
        }
    }

    public static function values(): array
    {
        return array_keys(self::types());
    }

    public static function canonicalType(mixed $value, bool $nullable = false): ?string
    {
        if (($value === null || $value === '') && $nullable) {
            return null;
        }

        $key = self::key($value);
        $types = self::types();

        foreach (array_keys($types) as $type) {
            $typeKey = self::key($type);
            $altKey = self::key(str_replace('_', '-', (string) $type));

            if ($typeKey === $key || $altKey === $key) {
                return (string) $type;
            }
        }

        $aliases = [
            'pakaian' => self::TYPE_CLOTHING,
            'baju' => self::TYPE_CLOTHING,
            'baju_adat' => self::TYPE_CLOTHING,
            'baju adat' => self::TYPE_CLOTHING,
            'pakaian_adat' => self::TYPE_CLOTHING,
            'pakaian adat' => self::TYPE_CLOTHING,
            'baju_karnaval' => self::TYPE_CLOTHING,
            'baju karnaval' => self::TYPE_CLOTHING,
            'pakaian_karnaval' => self::TYPE_CLOTHING,
            'pakaian karnaval' => self::TYPE_CLOTHING,
            'aksesoris' => self::TYPE_ACCESSORY,
            'aksesori' => self::TYPE_ACCESSORY,
            'accessory' => self::TYPE_ACCESSORY,
            'accessories' => self::TYPE_ACCESSORY,
            'jasa_rias' => self::TYPE_MAKEUP_SERVICE,
            'jasa rias' => self::TYPE_MAKEUP_SERVICE,
            'rias' => self::TYPE_MAKEUP_SERVICE,
            'makeup' => self::TYPE_MAKEUP_SERVICE,
            'jasa_lainnya' => self::TYPE_OTHER_SERVICE,
            'jasa lainnya' => self::TYPE_OTHER_SERVICE,
            'layanan' => self::TYPE_OTHER_SERVICE,
            'jasa' => self::TYPE_OTHER_SERVICE,
        ];

        if (isset($aliases[$key])) {
            return $aliases[$key];
        }

        return $nullable ? null : self::TYPE_CLOTHING;
    }

    public static function label(mixed $value): string
    {
        $types = self::allTypes();
        $key = self::key($value);

        foreach ($types as $slug => $name) {
            if (self::key($slug) === $key || self::key(str_replace('_', '-', (string) $slug)) === $key) {
                return $name;
            }
        }

        $canonical = self::canonicalType($value, true);

        if ($canonical !== null && isset($types[$canonical])) {
            return $types[$canonical];
        }

        $fallback = $canonical ?: (is_scalar($value) ? (string) $value : 'item');
        $fallback = preg_replace('/[_-]+/', ' ', $fallback) ?? $fallback;

        return str($fallback)->title()->toString();
    }

    public static function icon(mixed $value): string
    {
        return match (self::canonicalType($value, true)) {
            self::TYPE_CLOTHING => 'fa-shirt',
            self::TYPE_ACCESSORY => 'fa-crown',
            self::TYPE_MAKEUP_SERVICE, 'jasa-rias' => 'fa-wand-magic-sparkles',
            self::TYPE_OTHER_SERVICE, 'jasa-lainnya' => 'fa-hand-sparkles',
            default => 'fa-box',
        };
    }

    public static function isClothing(mixed $value): bool
    {
        return self::canonicalType($value, true) === self::TYPE_CLOTHING;
    }

    public static function isAccessory(mixed $value): bool
    {
        return self::canonicalType($value, true) === self::TYPE_ACCESSORY;
    }

    public static function isService(mixed $value): bool
    {
        return in_array(
            self::canonicalType($value, true),
            [self::TYPE_MAKEUP_SERVICE, self::TYPE_OTHER_SERVICE, 'jasa-rias', 'jasa-lainnya'],
            true
        );
    }

    public static function isPhysical(mixed $value): bool
    {
        return in_array(
            self::canonicalType($value, true),
            [self::TYPE_CLOTHING, self::TYPE_ACCESSORY],
            true
        );
    }

    public static function priceUnits(): array
    {
        return config('rental.price_units', []);
    }

    public static function genders(): array
    {
        return ['Laki-laki', 'Perempuan', 'Unisex', 'Anak-anak'];
    }

    public static function themeSuggestions(): array
    {
        return array_values(array_filter(array_unique(array_merge(
            ['Jawa', 'Sunda', 'Bali', 'Minang', 'Betawi', 'Dayak', 'Nusantara', 'Karnaval'],
            Item::withTrashed()
                ->whereNotNull('adat_category')
                ->where('adat_category', '!=', '')
                ->distinct()
                ->pluck('adat_category')
                ->all()
        ))));
    }

    public static function key(mixed $value): string
    {
        if (! is_scalar($value)) {
            return '';
        }

        $value = strtolower(trim((string) $value));

        return preg_replace('/\s+/u', ' ', $value) ?? $value;
    }
}
