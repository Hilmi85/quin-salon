<?php

namespace App\Models;

use App\Support\ItemImage;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Item extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'description',
        'price',
        'price_unit',
        'category_id',
        'item_type',
        'adat_category',
        'gender',
        'img',
        'is_active',
        'sort_order',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'is_active' => 'boolean',
        'sort_order' => 'integer',
        'inquiry_clicks' => 'integer',
        'deleted_at' => 'datetime',
    ];

    public function getImageUrlAttribute(): string
    {
        return ItemImage::url($this->img);
    }

    public function getImageSrcsetAttribute(): ?string
    {
        return ItemImage::srcset($this->img);
    }

    public function getImageDimensionsAttribute(): array
    {
        return ItemImage::dimensions($this->img);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function itemType()
    {
        return $this->belongsTo(ItemType::class, 'item_type', 'slug')->withTrashed();
    }

    public function bundleItems()
    {
        return $this->hasMany(BundleItem::class);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Item yang boleh tampil di area publik: aktif dan kategorinya aktif.
     */
    public function scopeVisible($query)
    {
        return $query->where('is_active', true)
            ->whereHas('category', fn ($categoryQuery) => $categoryQuery->where('is_active', true));
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order')->orderBy('name');
    }

    /**
     * Nama route halaman detail publik sesuai kategori item.
     */
    public function publicRouteName(): string
    {
        return match ($this->category?->slug) {
            Category::SLUG_SKINCARE => 'catalog.skincare.detail',
            Category::SLUG_TREATMENT => 'catalog.treatment',
            default => 'catalog.item',
        };
    }

    public function publicUrl(): string
    {
        return route($this->publicRouteName(), $this);
    }
}
