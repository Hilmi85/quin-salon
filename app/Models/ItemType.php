<?php

namespace App\Models;

use App\Models\Concerns\TombstonesUniqueAttributes;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ItemType extends Model
{
    use SoftDeletes, TombstonesUniqueAttributes;

    protected function tombstoneAttributes(): array
    {
        return ['name', 'slug'];
    }

    protected $fillable = [
        'name',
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
        return $this->hasMany(Item::class, 'item_type', 'slug');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order')->orderBy('name');
    }

    public static function options(bool $activeOnly = true): array
    {
        return static::query()
            ->when($activeOnly, fn ($query) => $query->where('is_active', true))
            ->ordered()
            ->pluck('name', 'slug')
            ->all();
    }
}
