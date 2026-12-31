<?php

namespace App\Models;

use App\Models\Concerns\TombstonesUniqueAttributes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Category extends Model
{
    use HasFactory, SoftDeletes, TombstonesUniqueAttributes;

    public const SLUG_SKINCARE = 'l2-skincare';

    public const SLUG_TREATMENT = 'layanan-perawatan';

    /**
     * Kategori yang memiliki halaman daftar & detail sendiri di luar katalog umum.
     */
    public const DEDICATED_SLUGS = [self::SLUG_SKINCARE, self::SLUG_TREATMENT];

    protected function tombstoneAttributes(): array
    {
        return ['cat_name', 'slug'];
    }

    protected $fillable = [
        'cat_name',
        'slug',
        'description',
        'sort_order',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'sort_order' => 'integer',
        'deleted_at' => 'datetime',
    ];

    public function items()
    {
        return $this->hasMany(Item::class);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order')->orderBy('cat_name');
    }

    public function publicRouteName(): string
    {
        return match ($this->slug) {
            self::SLUG_SKINCARE => 'catalog.skincare',
            self::SLUG_TREATMENT => 'catalog.treatments',
            default => 'catalog.category',
        };
    }

    public function publicUrl(): string
    {
        return $this->publicRouteName() === 'catalog.category'
            ? route('catalog.category', $this->slug)
            : route($this->publicRouteName());
    }
}
