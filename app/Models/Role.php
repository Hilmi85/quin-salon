<?php

namespace App\Models;

use App\Models\Concerns\TombstonesUniqueAttributes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Role extends Model
{
    use HasFactory, SoftDeletes, TombstonesUniqueAttributes;

    protected function tombstoneAttributes(): array
    {
        return ['role_name'];
    }

    protected $fillable = [
        'role_name',
        'description',
    ];

    protected $casts = [
        'deleted_at' => 'datetime',
    ];

    public function users()
    {
        return $this->hasMany(User::class);
    }
}
