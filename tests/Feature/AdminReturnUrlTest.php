<?php

use App\Models\Category;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;

beforeEach(function () {
    $this->seed(DatabaseSeeder::class);

    $this->admin = User::where('email', 'admin@quinsalon.com')->firstOrFail();
    $this->actingAs($this->admin);
});

test('admin action redirects back to the preserved table page', function () {
    $returnUrl = route('categories.index', [
        'page' => 4,
        'search' => 'adat',
        'per_page' => 25,
    ]);

    $this->post(route('categories.store'), [
        'cat_name' => 'Kategori Halaman Empat',
        'slug' => 'kategori-halaman-empat',
        'sort_order' => 99,
        'is_active' => '1',
        'return_to' => $returnUrl,
    ])->assertRedirect($returnUrl);

    $category = Category::where('slug', 'kategori-halaman-empat')->firstOrFail();

    $this->put(route('categories.update', $category), [
        'cat_name' => 'Kategori Halaman Empat Update',
        'slug' => 'kategori-halaman-empat',
        'sort_order' => 100,
        'is_active' => '1',
        'return_to' => $returnUrl,
    ])->assertRedirect($returnUrl);

    $this->delete(route('categories.destroy', $category), [
        'return_to' => $returnUrl,
    ])->assertRedirect($returnUrl);
});

test('redirect falls back to the last visited table url from session', function () {
    $listUrl = route('categories.index', [
        'page' => 4,
        'search' => 'adat',
        'per_page' => 25,
    ]);

    $this->get($listUrl)->assertOk();

    $response = $this->post(route('categories.store'), [
        'cat_name' => 'Kategori Session Fallback',
        'slug' => 'kategori-session-fallback',
        'sort_order' => 99,
        'is_active' => '1',
    ]);

    $response->assertRedirect();

    $location = $response->headers->get('Location');
    parse_str((string) parse_url($location, PHP_URL_QUERY), $query);

    expect(parse_url($location, PHP_URL_PATH))->toBe(parse_url($listUrl, PHP_URL_PATH))
        ->and($query)->toMatchArray([
            'page' => '4',
            'search' => 'adat',
            'per_page' => '25',
        ]);
});

test('return_to only allows internal admin urls', function (string $unsafeUrl) {
    $this->post(route('categories.store'), [
        'cat_name' => 'Kategori URL Aman',
        'slug' => 'kategori-url-aman',
        'sort_order' => 99,
        'is_active' => '1',
        'return_to' => $unsafeUrl,
    ])->assertRedirect(route('categories.index'));
})->with([
    'external domain' => 'https://evil.example/admin/categories?page=4',
    'protocol relative' => '//evil.example/admin/categories?page=4',
    'non admin path' => '/katalog?page=4',
    'javascript scheme' => 'javascript:alert(1)',
    'backslash bypass' => '/\\evil.example/admin/categories',
]);
