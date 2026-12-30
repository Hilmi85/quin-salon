<?php

use App\Models\User;
use Database\Seeders\DatabaseSeeder;

beforeEach(function () {
    $this->seed(DatabaseSeeder::class);

    $this->admin = User::where('email', 'admin@quinsalon.com')->firstOrFail();
    $this->actingAs($this->admin);
});

test('admin layout renders the mobile account dropdown on every admin page', function () {
    foreach (['dashboard', 'items.index', 'settings.edit'] as $routeName) {
        $response = $this->get(route($routeName))->assertOk();

        $response
            ->assertSee('admin-mobile-account.css', false)
            ->assertSee('class="admin-topbar-avatar admin-account-toggle"', false)
            ->assertSee('id="admin-account-toggle"', false)
            ->assertSee('aria-controls="admin-account-card"', false)
            ->assertSee('aria-expanded="false"', false)
            ->assertSee('aria-hidden="true"', false)
            ->assertSee('disabled', false)
            ->assertSee('id="admin-account-card"', false)
            ->assertSee('admin-account-card__item', false)
            ->assertSee('bi bi-chevron-right', false)
            ->assertSee('bi bi-gear', false)
            ->assertSee('bi bi-box-arrow-right', false)
            ->assertSee('href="' . route('settings.edit') . '"', false)
            ->assertSee('action="' . route('admin.logout') . '"', false)
            ->assertSee('name="_token"', false)
            ->assertSee('Setting')
            ->assertSee('Logout');
    }
});

test('mobile account dropdown stylesheet is a transparent glass card with dark mode and mobile rules', function () {
    $cssPath = public_path('assets/admin/css/admin-mobile-account.css');

    expect(is_file($cssPath))->toBeTrue();

    $css = file_get_contents($cssPath);

    expect($css)
        ->toContain('backdrop-filter: blur(18px) saturate(155%)')
        ->toContain('background: rgba(252, 250, 245, 0.58)')
        ->toContain('html:root[data-bs-theme="dark"] .admin-account-card')
        ->toContain('background: rgba(24, 27, 23, 0.58)')
        ->toContain('@media (max-width: 767.98px)')
        ->toContain('.admin-account-card:not([hidden])')
        ->toContain('prefers-reduced-motion')
        ->toContain('display: none;')
        ->not->toContain('.admin-dashboard')
        ->not->toContain('.table-responsive');
});

test('mobile account dropdown script handles toggle, outside click, escape, and viewport changes', function () {
    $js = (string) file_get_contents(public_path('assets/admin/js/admin-ui.js'));

    expect($js)
        ->toContain('function initAdminAccountMenu()')
        ->toContain('admin-account-toggle')
        ->toContain('admin-account-card')
        ->toContain('(max-width: 767.98px)')
        ->toContain('aria-expanded')
        ->toContain('closest(".admin-account-menu")')
        ->toContain('event.key !== "Escape"')
        ->toContain('initAdminAccountMenu();');
});

test('mobile account dropdown keeps inline script and style restrictions intact', function () {
    $html = (string) $this->get(route('dashboard'))->assertOk()->getContent();

    expect($html)
        ->not->toMatch('/\sstyle\s*=\s*["\']/i')
        ->not->toMatch('/\son[a-z]+\s*=\s*["\']/i')
        ->not->toMatch('/<script(?![^>]*\bsrc=)[^>]*>/i');
});
