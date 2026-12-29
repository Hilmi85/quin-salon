<?php

use App\Models\Item;
use App\Models\Role;
use App\Models\User;
use App\Support\ItemImage;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;

beforeEach(function () {
    $this->seed(DatabaseSeeder::class);

    $this->admin = User::where('email', 'admin@quinsalon.com')->firstOrFail();
    $this->staffRole = Role::firstOrCreate(
        ['role_name' => 'staff'],
        ['description' => 'Staf']
    );
    $this->loginAdmin = User::factory()->create([
        'role_id' => $this->admin->role_id,
        'email' => 'qa-login@example.test',
        'password' => 'password',
    ]);
});

test('guests and non admin users cannot open admin edit pages or mutate catalog data', function () {
    $item = Item::firstOrFail();
    $originalName = $item->name;

    $this->get('/admin')->assertRedirect(route('admin.login', absolute: false));
    $this->get(route('items.edit', $item))->assertRedirect(route('admin.login', absolute: false));
    $this->put(route('items.update', $item), ['name' => 'Diubah Tamu'])
        ->assertRedirect(route('admin.login', absolute: false));
    $this->delete(route('items.destroy', $item))
        ->assertRedirect(route('admin.login', absolute: false));
    $this->get(route('item-types.index'))->assertRedirect(route('admin.login', absolute: false));
    $this->post(route('item-types.store'), ['name' => 'Jenis Tamu'])
        ->assertRedirect(route('admin.login', absolute: false));

    expect($item->fresh()->name)->toBe($originalName);

    $staff = User::factory()->create(['role_id' => $this->staffRole->id]);

    $this->actingAs($staff)->get(route('items.edit', $item))->assertForbidden();
    $this->actingAs($staff)->put(route('items.update', $item), ['name' => 'Diubah Staf'])
        ->assertForbidden();
    $this->actingAs($staff)->delete(route('items.destroy', $item))->assertForbidden();

    expect($item->fresh()->name)->toBe($originalName)
        ->and($item->fresh()->trashed())->toBeFalse();
});

test('guests cannot upload images through admin endpoints', function () {
    $category = Item::firstOrFail()->category;
    $itemsBefore = Item::count();
    $filesBefore = glob(public_path(ItemImage::DIRECTORY.'/*'));

    $response = $this->post(route('items.store'), [
        'name' => 'Upload Tamu',
        'price' => 1000,
        'price_unit' => 'per hari',
        'category_id' => $category->id,
        'item_type' => 'pakaian',
        'is_active' => '1',
        'sort_order' => 0,
        'img' => UploadedFile::fake()->image('tamu.jpg', 100, 100),
    ]);

    $response->assertRedirect(route('admin.login', absolute: false));

    expect(Item::count())->toBe($itemsBefore)
        ->and(Item::where('name', 'Upload Tamu')->exists())->toBeFalse()
        ->and(glob(public_path(ItemImage::DIRECTORY.'/*')))->toHaveCount(count($filesBefore));
});

test('admin idle timeout expires after fifteen minutes and invalidates remember me', function () {
    $login = $this->post(route('admin.login.store'), [
        'email' => $this->loginAdmin->email,
        'password' => 'password',
        'remember' => '1',
    ]);

    $login->assertRedirect(route('dashboard', absolute: false));

    $recallerName = Auth::guard('web')->getRecallerName();
    $recallerValue = $login->getCookie($recallerName)?->getValue();
    $oldToken = $this->loginAdmin->fresh()->remember_token;

    expect($recallerValue)->not->toBeNull()
        ->and($oldToken)->not->toBeNull();

    $this->withCookie($recallerName, $recallerValue)
        ->get(route('dashboard'))
        ->assertOk();

    $this->travel(14)->minutes();
    $this->withCookie($recallerName, $recallerValue)
        ->get(route('dashboard'))
        ->assertOk();

    $this->travel(15)->minutes();
    $response = $this->withCookie($recallerName, $recallerValue)
        ->get(route('dashboard'));

    $response->assertStatus(303)
        ->assertRedirect(route('admin.login', absolute: false))
        ->assertSessionHas('session_expired');
    $response->assertCookieExpired($recallerName);

    expect((string) $response->headers->get('Cache-Control'))
        ->toContain('no-store')
        ->toContain('private');

    $this->assertGuest();
    expect($this->loginAdmin->fresh()->remember_token)->not->toBe($oldToken);

    // Cookie remember lama tetap tidak dapat memulihkan sesi setelah timeout.
    $this->withCookie($recallerName, $recallerValue)
        ->get(route('dashboard'))
        ->assertRedirect(route('admin.login', absolute: false));
});

test('idle timeout rejects admin mutation requests before the controller runs', function () {
    $item = Item::firstOrFail();
    $activeBefore = $item->is_active;

    $this->actingAs($this->admin)
        ->get(route('dashboard'))
        ->assertOk();

    $this->travel(16)->minutes();

    $this->post(route('items.updateStatus', $item))
        ->assertRedirect(route('admin.login', absolute: false));

    $this->assertGuest();
    expect($item->fresh()->is_active)->toBe($activeBefore);
});

test('login without remember me does not create a persistent login cookie', function () {
    $response = $this->post(route('admin.login.store'), [
        'email' => $this->loginAdmin->email,
        'password' => 'password',
    ]);

    $response->assertRedirect(route('dashboard', absolute: false));

    $recallerName = Auth::guard('web')->getRecallerName();
    expect($response->getCookie($recallerName))->toBeNull();

    $this->assertAuthenticatedAs($this->loginAdmin);
});

test('manual logout rotates remember token and rejects the old persistent cookie', function () {
    $login = $this->post(route('admin.login.store'), [
        'email' => $this->loginAdmin->email,
        'password' => 'password',
        'remember' => '1',
    ]);

    $recallerName = Auth::guard('web')->getRecallerName();
    $recallerValue = $login->getCookie($recallerName)?->getValue();
    $oldToken = $this->loginAdmin->fresh()->remember_token;

    expect($recallerValue)->not->toBeNull()
        ->and($oldToken)->not->toBeNull();

    $logout = $this->withCookie($recallerName, $recallerValue)
        ->post(route('admin.logout'));

    $logout->assertRedirect(route('admin.login', absolute: false));
    $logout->assertCookieExpired($recallerName);

    $this->assertGuest();
    expect($this->loginAdmin->fresh()->remember_token)->not->toBe($oldToken);

    $this->withCookie($recallerName, $recallerValue)
        ->get(route('dashboard'))
        ->assertRedirect(route('admin.login', absolute: false));
});

test('changing email, role, or deleting a user rotates their remember token', function () {
    $this->actingAs($this->admin);

    $staff = User::factory()->create([
        'role_id' => $this->staffRole->id,
        'remember_token' => 'token-lama-email',
    ]);

    $this->put(route('users.update', $staff), [
        'fullname' => $staff->fullname,
        'username' => $staff->username,
        'email' => 'email-baru@example.test',
        'phone' => $staff->phone,
        'address' => $staff->address,
        'role_id' => $this->staffRole->id,
    ])->assertRedirect(route('users.index'));

    expect($staff->fresh()->remember_token)->not->toBe('token-lama-email');

    $adminRole = Role::where('role_name', 'admin')->firstOrFail();
    $otherAdmin = User::factory()->create([
        'role_id' => $adminRole->id,
        'remember_token' => 'token-lama-role',
    ]);

    $this->put(route('users.update', $otherAdmin), [
        'fullname' => $otherAdmin->fullname,
        'username' => $otherAdmin->username,
        'email' => $otherAdmin->email,
        'phone' => $otherAdmin->phone,
        'address' => $otherAdmin->address,
        'role_id' => $this->staffRole->id,
    ])->assertRedirect(route('users.index'));

    expect($otherAdmin->fresh()->remember_token)->not->toBe('token-lama-role');

    $otherAdmin->forceFill(['remember_token' => 'token-lama-hapus'])->save();

    $this->delete(route('users.destroy', $otherAdmin))
        ->assertRedirect(route('users.index'));

    expect(User::withTrashed()->find($otherAdmin->id)->remember_token)
        ->not->toBe('token-lama-hapus');
});

test('login failures are rate limited per IP across different email addresses', function () {
    $ip = '203.0.113.50';
    $ipKey = 'login-ip|'.$ip;
    RateLimiter::clear($ipKey);
    $throttlePrefix = trim(\Illuminate\Support\Str::before(
        __('auth.throttle', ['seconds' => 'N', 'minutes' => 'N']),
        'N'
    ));

    try {
        $blockedAt = null;

        for ($i = 1; $i <= 31; $i++) {
            $this->withServerVariables(['REMOTE_ADDR' => $ip])
                ->from('/admin/login')
                ->post('/admin/login', [
                    'email' => "spray{$i}@example.test",
                    'password' => 'salah',
                ])
                ->assertSessionHasErrors('email');

            $message = (string) session('errors')->first('email');

            if (str_contains($message, $throttlePrefix)) {
                $blockedAt = $i;
                break;
            }
        }

        expect($blockedAt)->toBe(31);
    } finally {
        RateLimiter::clear($ipKey);
    }
});

test('admin settings reject non http url schemes', function () {
    $this->actingAs($this->admin);

    foreach ([
        'javascript:alert(1)',
        'data:text/html,<script>alert(1)</script>',
        'file:///etc/passwd',
    ] as $url) {
        $this->from(route('settings.edit'))
            ->put(route('settings.update'), ['maps_url' => $url])
            ->assertSessionHasErrors('maps_url');
    }
});

test('sensitive application files are not exposed through public routes', function () {
    foreach ([
        '/.env',
        '/.env.example',
        '/.env.deploy',
        '/composer.json',
        '/artisan',
        '/.git/config',
        '/storage/logs/laravel.log',
    ] as $path) {
        $status = $this->get($path)->getStatusCode();

        expect(in_array($status, [403, 404], true))
            ->toBeTrue("Path {$path} mengembalikan status {$status}");
    }
});
