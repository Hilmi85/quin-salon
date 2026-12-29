<?php

namespace App\Models;

use App\Models\Concerns\TombstonesUniqueAttributes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable, SoftDeletes, TombstonesUniqueAttributes;

    protected function tombstoneAttributes(): array
    {
        return ['username', 'email'];
    }

    protected $fillable = [
        'username',
        'password',
        'fullname',
        'email',
        'phone',
        'address',
        'role_id',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'deleted_at' => 'datetime',
        'password' => 'hashed',
    ];

    public function role()
    {
        return $this->belongsTo(Role::class);
    }

    public function isAdmin(): bool
    {
        return $this->role?->role_name === 'admin';
    }
}
