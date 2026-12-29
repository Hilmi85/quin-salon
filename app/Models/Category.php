<?php

namespace App\Models;

use App\Models\Concerns\TombstonesUniqueAttributes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Category extends Model
{
    use HasFactory, SoftDeletes, TombstonesUniqueAttributes;

    protected function tombstoneAttributes(): array
    {
        return ['cat_name', 'slug'];
    }

    protected $fillable = [
        'cat_name',
        'slug',
        'description',
        'show_in_navbar',
        'sort_order',
        'is_active',
    ];

    protected $casts = [
        'show_in_navbar' => 'boolean',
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

    public function scopeNavbar($query)
    {
        return $query->active()
            ->where('show_in_navbar', true)
            ->ordered();
    }
}
