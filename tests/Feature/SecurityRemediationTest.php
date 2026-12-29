<?php

use App\Models\Bundle;
use App\Models\Category;
use App\Models\Item;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;

beforeEach(function () {
    $this->seed(DatabaseSeeder::class);

    $this->category = Category::where('slug', 'baju-adat')->firstOrFail();
    $this->item = Item::where('name', 'Kebaya Jawa Putri')->firstOrFail();
    $this->bundle = Bundle::where('bundle_code', 'PAKET_PENGANTIN_JAWA')->firstOrFail();
});

test('health endpoint lokal mengembalikan plain text tanpa aset eksternal', function () {
    $response = $this->get('/up');

    $response->assertOk();
    expect($response->getContent())->toBe('OK');
    expect((string) $response->headers->get('Content-Type'))->toContain('text/plain');
});

test('detail katalog hanya menerima id numerik', function () {
    $this->get('/katalog/'.$this->item->id)->assertOk();
    $this->get('/katalog/'.$this->item->id.'-suffix')->assertNotFound();
    $this->get('/katalog/bukan-angka')->assertNotFound();
});

test('sitemap xml memuat halaman publik utama', function () {
    $response = $this->get('/sitemap.xml');

    $response->assertOk();
    expect((string) $response->headers->get('Content-Type'))
        ->toContain('application/xml');

    $content = $response->getContent();

    expect($content)
        ->toStartWith('<?xml version="1.0" encoding="UTF-8"?>')
        ->toContain('<urlset')
        ->toContain(e(route('home')))
        ->toContain(e(route('catalog')))
        ->toContain(e(route('catalog.item', $this->item)))
        ->toContain(e(route('catalog.bundle', $this->bundle)))
        ->not->toContain('/admin')
        ->not->toContain('/login');
});

test('public routes memakai rate limiter bernama', function () {
    $response = $this->get('/');

    $response->assertOk();
    $response->assertHeader('X-RateLimit-Limit', '120');
});

test('robots, security.txt, dan aturan server tersedia di public', function () {
    expect(public_path('robots.txt'))->toBeReadableFile();
    expect(public_path('.well-known/security.txt'))->toBeReadableFile();
    expect(base_path('.well-known/security.txt'))->toBeReadableFile();
    expect(public_path('.htaccess'))->toBeReadableFile();

    expect(file_get_contents(public_path('robots.txt')))
        ->toContain('Disallow: /admin')
        ->toContain('Disallow: /storage')
        ->toContain('Sitemap:');

    expect(file_get_contents(public_path('.htaccess')))
        ->toContain('build/manifest')
        ->toContain('storage');
});

test('halaman publik dan auth tidak memuat script atau handler inline', function () {
    $pages = [
        $this->get('/')->assertOk()->getContent(),
        $this->get('/katalog/'.$this->item->id)->assertOk()->getContent(),
        $this->get('/admin/login')->assertOk()->getContent(),
    ];

    foreach ($pages as $html) {
        expect($html)
            ->not->toMatch('/<script(?![^>]*\bsrc=)[^>]*>/i')
            ->not->toMatch('/\son(?:error|click|submit|load)\s*=/i')
            ->not->toContain('<style')
            ->not->toMatch('/\sstyle\s*=\s*[\'"]/i');
    }
});

test('halaman admin tidak memuat script, style, atau handler inline', function () {
    $admin = User::where('email', 'admin@quinsalon.com')->firstOrFail();

    $pages = [
        $this->actingAs($admin)->get('/admin/dashboard')->assertOk()->getContent(),
        $this->actingAs($admin)->get('/admin/items')->assertOk()->getContent(),
        $this->actingAs($admin)->get('/admin/settings')->assertOk()->getContent(),
    ];

    foreach ($pages as $html) {
        expect($html)
            ->not->toMatch('/<script(?![^>]*\bsrc=)[^>]*>/i')
            ->not->toMatch('/\son(?:error|click|submit|load)\s*=/i')
            ->not->toContain('<style')
            ->not->toMatch('/\sstyle\s*=\s*[\'"]/i');
    }
});
