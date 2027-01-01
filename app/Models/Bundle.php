<?php

namespace App\Models;

use App\Models\Concerns\TombstonesUniqueAttributes;
use App\Support\ItemImage;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Bundle extends Model
{
    use HasFactory, SoftDeletes, TombstonesUniqueAttributes;

    protected function tombstoneAttributes(): array
    {
        return ['bundle_code'];
    }

    protected $fillable = [
        'bundle_code',
        'bundle_name',
        'description',
        'package_category',
        'price',
        'rental_duration_days',
        'image_path',
        'is_active',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'rental_duration_days' => 'integer',
        'is_active' => 'boolean',
        'inquiry_clicks' => 'integer',
        'deleted_at' => 'datetime',
    ];

    public function getImageUrlAttribute(): string
    {
        return ItemImage::url($this->image_path);
    }

    public function getImageSrcsetAttribute(): ?string
    {
        return ItemImage::srcset($this->image_path);
    }

    public function getImageDimensionsAttribute(): array
    {
        return ItemImage::dimensions($this->image_path);
    }

    public function bundleItems()
    {
        return $this->hasMany(BundleItem::class);
    }

    public function items()
    {
        return $this->belongsToMany(Item::class, 'bundle_items')
            ->withPivot(['quantity'])
            ->withTimestamps();
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Komponen paket yang itemnya masih tampil di publik.
     */
    public function visibleBundleItems()
    {
        return $this->bundleItems()
            ->whereHas('item', fn ($itemQuery) => $itemQuery->visible());
    }

    public function scopeWithVisibleItemsCount($query)
    {
        return $query->withCount([
            'bundleItems' => fn ($bundleItemQuery) => $bundleItemQuery
                ->whereHas('item', fn ($itemQuery) => $itemQuery->visible()),
        ]);
    }
}
