<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;

class Setting extends Model
{
    use HasFactory;

    public const CACHE_KEY = 'quin_salon.site_settings';

    private static ?bool $hasSettingsTable = null;

    private static ?array $memoizedValues = null;

    protected $fillable = [
        'key',
        'value',
    ];

    public static function get(string $key, mixed $default = null): mixed
    {
        return static::allValues()[$key] ?? $default;
    }

    public static function set(string $key, mixed $value): void
    {
        static::updateOrCreate(
            ['key' => $key],
            ['value' => $value === null ? null : (string) $value]
        );

        Cache::forget(self::CACHE_KEY);
        self::$memoizedValues = null;
    }

    /**
     * @return array<string, string|null>
     */
    public static function allValues(): array
    {
        if (self::$memoizedValues !== null) {
            return self::$memoizedValues;
        }

        try {
            self::$hasSettingsTable ??= Schema::hasTable('settings');

            if (self::$hasSettingsTable === false) {
                return [];
            }

            return self::$memoizedValues = Cache::rememberForever(self::CACHE_KEY, function (): array {
                return static::query()->pluck('value', 'key')->all();
            });
        } catch (\Throwable) {
            return [];
        }
    }

    public static function flushCache(): void
    {
        Cache::forget(self::CACHE_KEY);
        self::$memoizedValues = null;
    }

    protected static function booted(): void
    {
        static::saved(function (): void {
            Cache::forget(self::CACHE_KEY);
            self::$memoizedValues = null;
        });

        static::deleted(function (): void {
            Cache::forget(self::CACHE_KEY);
            self::$memoizedValues = null;
        });
    }
}
