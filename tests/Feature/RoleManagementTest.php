<?php

use App\Models\Role;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;

beforeEach(function () {
    $this->seed(DatabaseSeeder::class);

    $this->admin = User::where('email', 'admin@quinsalon.com')->firstOrFail();
    $this->actingAs($this->admin);
});

test('role admin tidak dapat dihapus atau diganti namanya', function () {
    $adminRole = Role::where('role_name', 'admin')->firstOrFail();

    $this->delete(route('roles.destroy', $adminRole))
        ->assertRedirect(route('roles.index'))
        ->assertSessionHas('error');

    expect(Role::where('role_name', 'admin')->exists())->toBeTrue();

    $this->put(route('roles.update', $adminRole), [
        'role_name' => 'superuser',
        'description' => 'Coba ganti nama',
    ])->assertSessionHas('error');

    expect($adminRole->fresh()->role_name)->toBe('admin');
});

test('role admin tidak dapat diubah menjadi variasi huruf', function () {
    $adminRole = Role::where('role_name', 'admin')->firstOrFail();

    foreach (['Admin', 'ADMIN'] as $variant) {
        $this->from(route('roles.edit', $adminRole))
            ->put(route('roles.update', $adminRole), [
                'role_name' => $variant,
                'description' => 'Coba ganti nama',
            ])
            ->assertRedirect(route('roles.edit', $adminRole))
            ->assertSessionHas('error');

        expect($adminRole->fresh()->role_name)->toBe('admin');
    }
});

test('variasi spasi pada nama role admin dinormalisasi tanpa mengunci akses', function () {
    $adminRole = Role::where('role_name', 'admin')->firstOrFail();

    foreach ([' admin ', "admin\n"] as $variant) {
        $this->from(route('roles.edit', $adminRole))
            ->put(route('roles.update', $adminRole), [
                'role_name' => $variant,
                'description' => 'Coba ganti nama',
            ])
            ->assertRedirect();

        // TrimStrings middleware menormalkan spasi menjadi "admin" (nama
        // kanonis), sehingga akses panel tidak pernah terputus.
        expect($adminRole->fresh()->role_name)->toBe('admin');
    }
});

test('role dengan nama variasi admin tidak dapat dibuat atau dipakai role lain', function () {
    foreach (['Admin', 'ADMIN', ' admin '] as $variant) {
        $this->from(route('roles.create'))
            ->post(route('roles.store'), ['role_name' => $variant])
            ->assertSessionHasErrors('role_name');
    }

    $staffRole = Role::create([
        'role_name' => 'staff_qa',
        'description' => 'Role uji',
    ]);

    $this->from(route('roles.edit', $staffRole))
        ->put(route('roles.update', $staffRole), [
            'role_name' => 'Admin',
            'description' => 'Coba naikkan nama',
        ])
        ->assertSessionHasErrors('role_name');

    expect($staffRole->fresh()->role_name)->toBe('staff_qa');
});

test('administrator tidak dapat menurunkan role akunnya sendiri', function () {
    $adminRole = Role::where('role_name', 'admin')->firstOrFail();
    $staffRole = Role::create([
        'role_name' => 'staff_qa',
        'description' => 'Role uji',
    ]);

    $this->from(route('users.edit', $this->admin))
        ->put(route('users.update', $this->admin), [
            'fullname' => $this->admin->fullname,
            'username' => $this->admin->username,
            'email' => $this->admin->email,
            'phone' => $this->admin->phone,
            'address' => $this->admin->address,
            'role_id' => $staffRole->id,
        ])
        ->assertSessionHasErrors('role_id');

    expect($this->admin->fresh()->role_id)->toBe($adminRole->id);
});

test('administrator tetap dapat memperbarui profil sendiri dengan role admin', function () {
    $adminRole = Role::where('role_name', 'admin')->firstOrFail();

    $this->put(route('users.update', $this->admin), [
        'fullname' => 'Administrator Quin',
        'username' => $this->admin->username,
        'email' => $this->admin->email,
        'phone' => $this->admin->phone,
        'address' => $this->admin->address,
        'role_id' => $adminRole->id,
    ])->assertRedirect(route('users.index'));

    expect($this->admin->fresh()->fullname)->toBe('Administrator Quin');
});

test('admin lain dapat diturunkan selama masih ada administrator aktif', function () {
    $adminRole = Role::where('role_name', 'admin')->firstOrFail();
    $staffRole = Role::create([
        'role_name' => 'staff_qa',
        'description' => 'Role uji',
    ]);
    $otherAdmin = User::factory()->create(['role_id' => $adminRole->id]);

    $this->put(route('users.update', $otherAdmin), [
        'fullname' => $otherAdmin->fullname,
        'username' => $otherAdmin->username,
        'email' => $otherAdmin->email,
        'role_id' => $staffRole->id,
    ])->assertRedirect(route('users.index'));

    expect($otherAdmin->fresh()->role_id)->toBe($staffRole->id)
        ->and($this->admin->fresh()->role_id)->toBe($adminRole->id);
});

test('role yang masih dipakai pengguna tidak dapat dihapus', function () {
    $staffRole = Role::create([
        'role_name' => 'staff_qa',
        'description' => 'Role uji',
    ]);
    User::factory()->create(['role_id' => $staffRole->id]);

    $this->delete(route('roles.destroy', $staffRole))
        ->assertRedirect(route('roles.index'))
        ->assertSessionHas('error');

    expect(Role::where('role_name', 'staff_qa')->exists())->toBeTrue();
});

test('role yang tidak dipakai tetap dapat dihapus', function () {
    $unusedRole = Role::create([
        'role_name' => 'tidak_dipakai',
        'description' => 'Role uji',
    ]);

    $this->delete(route('roles.destroy', $unusedRole))
        ->assertRedirect(route('roles.index'))
        ->assertSessionHas('success');

    expect(Role::where('role_name', 'tidak_dipakai')->exists())->toBeFalse();
});
