<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $adminRoleId = Role::where('role_name', 'admin')->value('id');

        $admin = User::withTrashed()->firstOrNew(['username' => 'admin']);
        $admin->fill([
            'fullname' => 'Administrator Quin Salon',
            'email' => 'admin@quinsalon.com',
            'phone' => '081234567890',
            'address' => 'Jombang, Jawa Timur',
            'role_id' => $adminRoleId,
            'deleted_at' => null,
        ]);

        if (! $admin->exists || filled(config('rental.seed_admin_password'))) {
            $admin->password = Hash::make(
                config('rental.seed_admin_password') ?: Str::password(32)
            );
        }

        $admin->save();
    }
}
