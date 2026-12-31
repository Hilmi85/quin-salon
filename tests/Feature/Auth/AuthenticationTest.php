<?php

use App\Models\Role;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

beforeEach(function () {
    $this->adminRole = Role::query()->create([
        'role_name' => 'admin',
        'description' => 'Administrator',
    ]);

    $this->staffRole = Role::query()->create([
        'role_name' => 'staff',
        'description' => 'Staf',
    ]);
});

test('admin login screen can be rendered from its canonical route', function () {
    $response = $this->get(route('admin.login'));

    $response
        ->assertStatus(200)
        ->assertSee('action="'.route('admin.login.store').'"', false)
        ->assertSee('assets/auth/css/auth-rose-theme.css', false)
        ->assertSee('name="theme-color" content="#fbeff2"', false)
        ->assertSee('assets/auth/js/auth.js', false)
        ->assertSee('data-toggle-password="password"', false);

    expect((string) $response->headers->get('Cache-Control'))
        ->toContain('no-store')
        ->toContain('no-cache');
});

test('legacy login route redirects to the canonical admin login', function () {
    $this->get('/login')
        ->assertRedirect(route('admin.login', absolute: false));
});

test('authenticated admin is redirected from login to the dashboard', function () {
    $admin = User::factory()->create([
        'role_id' => $this->adminRole->id,
    ]);

    $this->actingAs($admin)
        ->get(route('admin.login'))
        ->assertRedirect(route('dashboard', absolute: false));
});

test('admin can authenticate and the session id is regenerated', function () {
    $admin = User::factory()->create([
        'role_id' => $this->adminRole->id,
    ]);

    $this->withSession([
        'login_probe' => 'before-login',
        'url.intended' => route('home'),
    ]);
    $previousSessionId = $this->app['session']->getId();

    $response = $this->post(route('admin.login.store'), [
        'email' => $admin->email,
        'password' => 'password',
    ]);

    $this->assertAuthenticatedAs($admin);
    $response->assertRedirect(route('dashboard', absolute: false));
    expect($this->app['session']->getId())->not->toBe($previousSessionId);
});

test('remember me restores the admin after the normal session is lost', function () {
    $admin = User::factory()->create([
        'role_id' => $this->adminRole->id,
    ]);
    $guard = Auth::guard('web');
    $recallerName = $guard->getRecallerName();

    $response = $this->post(route('admin.login.store'), [
        'email' => $admin->email,
        'password' => 'password',
        'remember' => '1',
    ]);

    $response->assertCookieNotExpired($recallerName);
    $recallerValue = $response->getCookie($recallerName)?->getValue();

    expect($recallerValue)->not->toBeNull()
        ->and($admin->fresh()->remember_token)->not->toBeNull()
        ->and(config('auth.guards.web.remember'))->toBe(43200);

    $this->app['session']->invalidate();
    $this->app['auth']->forgetGuards();

    $this->withCookie($recallerName, $recallerValue)
        ->get(route('dashboard'))
        ->assertOk();

    expect(Auth::guard('web')->viaRemember())->toBeTrue();
    $this->assertAuthenticatedAs($admin);
});

test('non admin account can not authenticate through the admin login', function () {
    $staff = User::factory()->create([
        'role_id' => $this->staffRole->id,
    ]);

    $this->post(route('admin.login.store'), [
        'email' => $staff->email,
        'password' => 'password',
    ])->assertSessionHasErrors('email');

    $this->assertGuest();
});

test('admin can not authenticate with invalid password', function () {
    $admin = User::factory()->create([
        'role_id' => $this->adminRole->id,
    ]);

    $this->post(route('admin.login.store'), [
        'email' => $admin->email,
        'password' => 'wrong-password',
    ]);

    $this->assertGuest();
});

test('admin logout invalidates session data and regenerates the csrf token', function () {
    $admin = User::factory()->create([
        'role_id' => $this->adminRole->id,
    ]);

    $this->actingAs($admin)->withSession(['admin_probe' => 'authenticated']);
    $previousToken = $this->app['session']->token();

    $response = $this->post(route('admin.logout'));

    $this->assertGuest();
    $response->assertRedirect(route('admin.login', absolute: false));
    $response->assertSessionHas('status', 'Anda telah berhasil logout.');
    $response->assertSessionMissing('admin_probe');
    expect($this->app['session']->token())->not->toBe($previousToken);
});

test('admin session is invalidated after the password changes', function () {
    $admin = User::factory()->create([
        'role_id' => $this->adminRole->id,
    ]);

    $this->actingAs($admin)
        ->get(route('dashboard'))
        ->assertOk();

    $admin->forceFill([
        'password' => Hash::make('new-password'),
    ])->save();

    $this->get(route('dashboard'))
        ->assertRedirect(route('admin.login', absolute: false));

    $this->assertGuest();
});

test('guest is redirected from admin pages to the login page', function () {
    $this->get(route('dashboard'))
        ->assertRedirect(route('admin.login', absolute: false));

    $this->get(route('items.index'))
        ->assertRedirect(route('admin.login', absolute: false));
});

test('non admin account receives forbidden response on admin pages', function () {
    $staff = User::factory()->create([
        'role_id' => $this->staffRole->id,
    ]);

    $this->actingAs($staff)
        ->get(route('dashboard'))
        ->assertForbidden();

    $this->actingAs($staff)
        ->get(route('items.index'))
        ->assertForbidden();
});

test('admin pages are not cached by the browser', function () {
    $admin = User::factory()->create([
        'role_id' => $this->adminRole->id,
    ]);

    $response = $this->actingAs($admin)->get(route('dashboard'));

    $response->assertOk();
    $response->assertSee('action="'.route('admin.logout').'"', false);
    expect($response->headers->get('Cache-Control'))
        ->toContain('no-store')
        ->toContain('no-cache')
        ->toContain('private');
});
