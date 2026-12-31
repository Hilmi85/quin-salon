<?php

use App\Models\Item;
use App\Models\Setting;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;

beforeEach(function () {
    $this->seed(DatabaseSeeder::class);

    $this->admin = User::where('email', 'admin@quinsalon.com')->firstOrFail();
    $this->actingAs($this->admin);
});

test('admin dashboard renders the colorful overview and dashboard stylesheet', function () {
    $response = $this->get(route('dashboard'))->assertOk();

    $response
        ->assertSee('admin-dashboard.css', false)
        ->assertSee('page-content admin-dashboard', false)
        ->assertSee('qd-hero', false)
        ->assertSee('qd-stats', false)
        ->assertSee('qd-stat is-sky', false)
        ->assertSee('qd-stat is-emerald', false)
        ->assertSee('qd-stat is-amber', false)
        ->assertDontSee('qd-stat is-rose', false)
        ->assertDontSee('Tampil di navbar')
        ->assertSee('qd-items-card', false)
        ->assertSee('qd-cat-card', false)
        ->assertSee('qd-bundle-card', false)
        ->assertSee('data-bar-width=', false);

    expect($response->getContent())
        ->not->toMatch('/\sstyle\s*=\s*["\']/i')
        ->not->toMatch('/<script(?![^>]*\bsrc=)[^>]*>/i');
});

test('admin dashboard shows live catalog counts and percentages', function () {
    Item::query()->firstOrFail()->update(['is_active' => false]);

    $itemsTotal = Item::count();
    $itemsActive = Item::where('is_active', true)->count();
    $itemsPercent = (int) round(($itemsActive / max(1, $itemsTotal)) * 100);

    $this->get(route('dashboard'))
        ->assertOk()
        ->assertSee('Kategori aktif')
        ->assertSee('Item aktif')
        ->assertSee('Paket aktif')
        ->assertDontSee('Tampil di navbar')
        ->assertSee('dari ' . $itemsTotal . ' item')
        ->assertSee($itemsPercent . '%')
        ->assertSee('Item terbaru')
        ->assertSee('Sebaran kategori')
        ->assertSee('Paket terbaru');
});

test('admin dashboard warning uses dashboard alert component when whatsapp is empty', function () {
    Setting::set('whatsapp_number', null);

    $this->get(route('dashboard'))
        ->assertOk()
        ->assertSee('qd-alert', false)
        ->assertSee('Nomor WhatsApp admin belum diatur')
        ->assertSee('Atur sekarang');
});

test('dashboard stylesheet stays scoped and responsive', function () {
    $cssPath = public_path('assets/admin/css/admin-dashboard.css');

    expect(is_file($cssPath))->toBeTrue();

    $css = file_get_contents($cssPath);

    expect($css)
        ->toContain('.admin-dashboard')
        ->toContain('@media (max-width: 991.98px)')
        ->toContain('@media (max-width: 767.98px)')
        ->toContain('@media (max-width: 575.98px)')
        ->toContain('prefers-reduced-motion')
        ->toContain('html:root .admin-dashboard .bi')
        ->toContain('html:root .admin-dashboard .bi::before')
        ->toContain('width: 1em;')
        ->toContain('grid-template-columns: repeat(3, minmax(0, 1fr));')
        ->not->toContain('.admin-page-head')
        ->not->toContain('.admin-panel')
        ->not->toContain('.table-responsive');
});

test('other admin pages do not load dashboard styles', function () {
    $this->get(route('categories.index'))
        ->assertOk()
        ->assertDontSee('admin-dashboard.css', false)
        ->assertDontSee('page-content admin-dashboard', false);

    $this->get(route('items.index'))
        ->assertOk()
        ->assertDontSee('admin-dashboard.css', false)
        ->assertDontSee('page-content admin-dashboard', false);
});
