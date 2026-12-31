<?php

namespace App\Models;

use App\Support\ItemImage;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Testimonial extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'name',
        'event_label',
        'quote',
        'image_path',
        'rating',
        'sort_order',
        'is_active',
    ];

    protected $casts = [
        'rating' => 'integer',
        'sort_order' => 'integer',
        'is_active' => 'boolean',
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

    public function getHasImageAttribute(): bool
    {
        return filled($this->image_path);
    }

    public function getInitialAttribute(): string
    {
        return strtoupper(mb_substr(trim((string) $this->name), 0, 1) ?: 'Q');
    }

    public function getCreatedAtLabelAttribute(): string
    {
        if (! $this->created_at) {
            return '-';
        }

        return $this->created_at
            ->copy()
            ->timezone('Asia/Jakarta')
            ->locale('id')
            ->translatedFormat('d M Y, H.i').' WIB';
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order')->orderByDesc('id');
    }
}
