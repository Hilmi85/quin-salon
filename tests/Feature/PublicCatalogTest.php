<?php

use App\Models\Bundle;
use App\Models\Category;
use App\Models\Item;
use App\Models\ItemType;
use App\Models\Setting;
use App\Services\WhatsappRentalService;
use Database\Seeders\DatabaseSeeder;

beforeEach(function () {
    $this->seed(DatabaseSeeder::class);

    $this->category = Category::where('slug', 'baju-adat')->firstOrFail();
    $this->item = Item::where('name', 'Kebaya Jawa Putri')->firstOrFail();
    $this->bundle = Bundle::where('bundle_code', 'PAKET_PENGANTIN_JAWA')->firstOrFail();
});

test('home page shows rental information, categories, and navigation', function () {
    $this->get(route('home'))
        ->assertOk()
        ->assertSee('Quin Salon')
        ->assertSee('Pakaian Adat')
        ->assertSee('Pakaian Karnaval')
        ->assertSee('Pakaian Pernikahan')
        ->assertSee('Aksesoris')
        ->assertSee('Jasa Rias')
        ->assertSee('Jasa Lainnya')
        ->assertSee('Kebaya Jawa Putri')
        ->assertSee('Paket Pengantin Jawa Lengkap')
        ->assertSee('wa.me/6289662103060', false);
});

test('home page limits the featured items section to four cards', function () {
    $html = $this->get(route('home'))->assertOk()->getContent();

    $start = strpos($html, 'class="container-fluid qs-section-sheet qs-featured-section"');
    $end = strpos($html, 'class="container-fluid section-dark qs-bundle-section"', $start);

    expect($start)->not->toBeFalse()
        ->and($end)->not->toBeFalse();

    $section = substr($html, $start, $end - $start);

    expect(substr_count($section, '<article class="qs-item-card">'))->toBe(4)
        ->and($section)->toContain('Item paling diminati')
        ->and($section)->toContain('4 item paling diminati');
});

test('home page exposes a branded share image and complete social meta tags', function () {
    $shareImage = public_path('assets/customer/img/og-quin-salon.jpg');
    expect(is_file($shareImage))->toBeTrue();

    $size = getimagesize($shareImage);
    expect($size)->not->toBeFalse()
        ->and($size[0])->toBe(1200)
        ->and($size[1])->toBe(630)
        ->and(filesize($shareImage))->toBeLessThan(300 * 1024);

    $html = $this->get(route('home'))->assertOk()->getContent();
    $shareUrl = asset('assets/customer/img/og-quin-salon.jpg');

    expect($html)
        ->toContain('property="og:image" content="' . $shareUrl . '"')
        ->toContain('property="og:image:secure_url" content="' . $shareUrl . '"')
        ->toContain('property="og:image:type" content="image/jpeg"')
        ->toContain('property="og:image:width" content="1200"')
        ->toContain('property="og:image:height" content="630"')
        ->toContain('property="og:image:alt"')
        ->toContain('name="twitter:card" content="summary_large_image"')
        ->toContain('name="twitter:image" content="' . $shareUrl . '"')
        ->toContain('rel="apple-touch-icon"')
        ->toContain('favicon-32x32.png');

    expect(is_file(public_path('favicon.svg')))->toBeTrue()
        ->and(is_file(public_path('favicon.ico')))->toBeTrue()
        ->and(is_file(public_path('favicon-32x32.png')))->toBeTrue()
        ->and(is_file(public_path('apple-touch-icon.png')))->toBeTrue();

    $itemHtml = $this->get(route('catalog.item', $this->item))->assertOk()->getContent();
    expect($itemHtml)
        ->toContain('property="og:image" content="' . $this->item->image_url . '"')
        ->not->toContain('property="og:image:width" content="1200"');
});

test('mobile homepage hero wallpaper rotates through all slides even with reduced motion', function () {
    $html = $this->get(route('home'))->assertOk()->getContent();

    expect(substr_count($html, 'class="qs-hero-banner-slide"'))->toBe(5)
        ->and($html)->toContain('sizes="(max-width: 767.98px) 92vw, 1px"')
        ->and(substr_count($html, 'media="(max-width: 767.98px)"'))->toBeGreaterThanOrEqual(2);

    $css = (string) file_get_contents(public_path('assets/customer/css/customer-modern.css'));
    $builtHeadCss = (string) file_get_contents(public_path('assets/customer/css/customer.home.head.min.css'));
    $js = (string) file_get_contents(public_path('assets/customer/js/main.js'));
    $builtJs = (string) file_get_contents(public_path('assets/customer/js/main.min.js'));

    expect($css)
        ->toContain('.qs-hero-banner-track.is-managed')
        ->toContain('animation: none;')
        ->toContain('transition: transform 0.95s cubic-bezier(0.65, 0, 0.35, 1);')
        ->toContain('.qs-hero-banner-track.is-managed.is-reduced')
        ->toContain('transition: none;');
    expect($builtHeadCss)
        ->toContain('.qs-hero-banner-track.is-managed{animation:none;transition:transform .95s cubic-bezier(.65,0,.35,1)}')
        ->toContain('.qs-hero-banner-track.is-managed.is-reduced{transition:none}');
    expect($js)
        ->toContain('qs-hero-banner-track')
        ->toContain('is-managed')
        ->toContain('is-reduced')
        ->toContain('setInterval(advanceHeroSlide');
    expect($builtJs)
        ->toContain('is-managed')
        ->toContain('is-reduced');
});

test('desktop homepage hero showcase rotates through the four most popular items', function () {
    $html = $this->get(route('home'))->assertOk()->getContent();

    expect(substr_count($html, 'data-hero-showcase-slide'))->toBe(4)
        ->and(substr_count($html, 'data-hero-showcase-dot'))->toBe(4)
        ->and($html)->toContain('data-hero-showcase-secondary')
        ->and($html)->toContain('qs-hero-showcase-slide is-active')
        ->and($html)->toContain('data-name="Rias Pengantin"')
        ->and($html)->toContain('data-name="Rias Wisuda"')
        ->and($html)->toContain('data-name="Kebaya Jawa Putri"')
        ->and($html)->toContain('data-name="Dekorasi dan Dokumentasi"');

    $css = (string) file_get_contents(public_path('assets/customer/css/customer-modern.css'));
    $builtHomeCss = (string) file_get_contents(public_path('assets/customer/css/customer.home.head.min.css'));
    $js = (string) file_get_contents(public_path('assets/customer/js/main.js'));
    $builtJs = (string) file_get_contents(public_path('assets/customer/js/main.min.js'));

    expect($css)
        ->toContain('.qs-hero-image .qs-hero-showcase-slide')
        ->toContain('.qs-hero-image .qs-hero-showcase-slide.is-active')
        ->toContain('.qs-hero-showcase.is-reduced .qs-hero-showcase-slide');
    expect($builtHomeCss)
        ->toContain('.qs-hero-showcase-slide')
        ->toContain('.qs-hero-dot');
    expect($js)
        ->toContain('data-hero-showcase')
        ->toContain('applyShowcaseSlide')
        ->toContain('setInterval(advanceShowcaseSlide');
    expect($builtJs)
        ->toContain('data-hero-showcase')
        ->toContain('data-hero-showcase-slide');
});

test('homepage category section links use the same public routes as the navbar', function () {
    $response = $this->get(route('home'))->assertOk();

    $dom = new DOMDocument();
    @$dom->loadHTML($response->getContent());
    $xpath = new DOMXPath($dom);
    $sectionLinks = [];

    foreach ($xpath->query('//a[contains(concat(" ", normalize-space(@class), " "), " qs-category-row ")]') as $row) {
        $name = $xpath->query('.//strong', $row)->item(0);
        $sectionLinks[trim($name->textContent)] = $row->getAttribute('href');
    }

    expect(array_keys($sectionLinks))->toBe([
        'Pakaian Adat',
        'Pakaian Karnaval',
        'Pakaian Pernikahan',
        'Aksesoris',
        'Jasa Rias',
        'Jasa Lainnya',
        'L2 Skincare',
        'Layanan Perawatan',
    ])->and($sectionLinks)->toMatchArray([
        'Pakaian Adat' => route('catalog.category', 'baju-adat'),
        'Pakaian Karnaval' => route('catalog.category', 'baju-karnaval'),
        'Pakaian Pernikahan' => route('catalog.category', 'baju-pernikahan'),
        'Aksesoris' => route('catalog.category', 'aksesoris'),
        'Jasa Rias' => route('catalog.category', 'jasa-rias'),
        'Jasa Lainnya' => route('catalog.category', 'jasa-lainnya'),
        'L2 Skincare' => route('catalog.skincare'),
        'Layanan Perawatan' => route('catalog.treatments'),
    ]);

    expect(array_values($sectionLinks))
        ->not->toContain(route('catalog.category', 'l2-skincare'))
        ->not->toContain(route('catalog.category', 'layanan-perawatan'));

    $this->get($sectionLinks['L2 Skincare'])
        ->assertOk()
        ->assertSee('L2 Skincare')
        ->assertSee('qs-catalog-hero', false);

    $this->get($sectionLinks['Layanan Perawatan'])
        ->assertOk()
        ->assertSee('Layanan Perawatan')
        ->assertSee('qs-catalog-hero', false);
});

test('inactive categories are hidden from the customer catalog navigation', function () {
    Category::create([
        'cat_name' => 'Kategori Nonaktif',
        'slug' => 'kategori-nonaktif',
        'is_active' => false,
        'sort_order' => 100,
    ]);

    $this->get(route('home'))
        ->assertOk()
        ->assertDontSee('Kategori Nonaktif');

    $this->get(route('catalog.item', $this->item))
        ->assertOk()
        ->assertDontSee('Kategori Nonaktif');
});

test('catalog has wedding clothing group synced with category, admin data, and sitemap', function () {
    $weddingCategory = Category::where('slug', 'baju-pernikahan')->firstOrFail();

    expect($weddingCategory->cat_name)->toBe('Pakaian Pernikahan')
        ->and($weddingCategory->sort_order)->toBe(3)
        ->and($weddingCategory->is_active)->toBeTrue()
        ->and(Category::where('slug', 'aksesoris')->value('sort_order'))->toBe(4)
        ->and(Category::where('slug', 'jasa-rias')->value('sort_order'))->toBe(5)
        ->and(Category::where('slug', 'jasa-lainnya')->value('sort_order'))->toBe(6)
        ->and(Category::where('slug', 'l2-skincare')->value('sort_order'))->toBe(7);

    $weddingItem = Item::create([
        'name' => 'Kebaya Pengantin Modern',
        'description' => 'Kebaya pernikahan modern untuk akad dan resepsi.',
        'category_id' => $weddingCategory->id,
        'price' => 450000,
        'price_unit' => 'per 3 hari',
        'item_type' => 'pakaian',
        'adat_category' => 'Pernikahan',
        'is_active' => true,
        'sort_order' => 11,
    ]);

    $response = $this->get(route('catalog.pernikahan'))
        ->assertOk()
        ->assertSee('Pakaian Pernikahan')
        ->assertSee('Kebaya Pengantin Modern')
        ->assertDontSee('Kebaya Jawa Putri');

    expect(route('catalog.pernikahan'))->toBe(url('/katalog/pernikahan'))
        ->and($response->viewData('catalogGroup'))->toBe('pernikahan')
        ->and($response->viewData('items')->total())->toBe(1)
        ->and(collect($response->viewData('catalogGroups'))->firstWhere('key', 'pernikahan')['count'])->toBe(1);

    $this->get(route('catalog.pakaian'))
        ->assertOk()
        ->assertDontSee('Kebaya Pengantin Modern');

    $this->get(route('catalog.category', $weddingCategory->slug))
        ->assertOk()
        ->assertSee('Kebaya Pengantin Modern')
        ->assertDontSee('Kebaya Jawa Putri');

    $this->get(route('catalog'))
        ->assertOk()
        ->assertSee('Pakaian Pernikahan')
        ->assertSee('href="' . e(route('catalog.pernikahan')) . '"', false);

    $this->get(route('home'))
        ->assertOk()
        ->assertSee('Pakaian Pernikahan');

    $this->get(route('sitemap'))
        ->assertOk()
        ->assertSee(e(route('catalog.pernikahan')), false);
});

test('contact page shows address, map, whatsapp, and social channels', function () {
    $this->get(route('contact'))
        ->assertOk()
        ->assertSee('Kontak & Lokasi')
        ->assertSee('Sebani, Gadingrejo, Kota Pasuruan')
        ->assertSee('google.com/maps', false)
        ->assertSee('google.com/maps/place/Salon+cinta', false)
        ->assertSee('q=-7.6492846%2C112.8903835', false)
        ->assertSee('wa.me/6289662103060', false)
        ->assertSee('instagram.com/quiin_salon', false)
        ->assertSee('tiktok.com/@yanti.lana64', false)
        ->assertSee('@quiin_salon')
        ->assertSee('@yanti.lana64')
        ->assertSee('Buka rute')
        ->assertSee('Jam operasional')
        ->assertSee('qs-map-facade--static', false)
        ->assertSee('data-map-link="https://www.google.com/maps/place/Salon+cinta', false)
        ->assertSee('Buka di Google Maps')
        ->assertSee('qs-map-credit', false)
        ->assertSee('© OpenStreetMap contributors');
});

test('catalog lists active items and can filter by keyword, category, and type', function () {
    $inactive = Item::create([
        'name' => 'Item Nonaktif Uji',
        'category_id' => $this->category->id,
        'price' => 100000,
        'price_unit' => 'per 3 hari',
        'item_type' => 'pakaian',
        'is_active' => false,
        'sort_order' => 90,
    ]);

    $this->get(route('catalog'))
        ->assertOk()
        ->assertSee('Kebaya Jawa Putri')
        ->assertDontSee('Item Nonaktif Uji');

    $this->get(route('catalog', ['q' => 'Kebaya']))
        ->assertOk()
        ->assertSee('Kebaya Jawa Putri')
        ->assertDontSee('Siger Pengantin');

    $this->get(route('catalog.category', $this->category->slug))
        ->assertOk()
        ->assertSee('Kebaya Jawa Putri')
        ->assertDontSee('Siger Pengantin');

    $this->get(route('catalog', ['type' => 'jasa_rias']))
        ->assertOk()
        ->assertSee('Rias Pengantin')
        ->assertDontSee('Kebaya Jawa Putri');

    expect($inactive->exists)->toBeTrue();
});

test('catalog can be sorted by price', function () {
    $response = $this->get(route('catalog', ['sort' => 'price_low']))->assertOk();

    $response->assertSeeInOrder(['Selendang dan Bros', 'Siger Pengantin', 'Kebaya Jawa Putri']);
});

test('mobile catalog typography makes item titles more prominent than chips and price label', function () {
    $css = (string) file_get_contents(public_path('assets/customer/css/customer-modern.css'));

    expect($css)
        ->toMatch('/\.qs-catalog-section \.qs-item-title \{\s*font-size: clamp\(1\.05rem, 4\.8vw, 1\.125rem\);/')
        ->toMatch('/\.qs-catalog-section \.qs-item-chips \.catalog-chip \{\s*font-size: 0\.5rem;/')
        ->toMatch('/\.qs-catalog-section \.qs-item-price small \{\s*margin-bottom: 0\.15rem;\s*font-size: 0\.625rem;/')
        ->toMatch('/\.qs-page-home \.qs-item-title \{\s*font-size: clamp\(1\.05rem, 4\.8vw, 1\.125rem\);/')
        ->toMatch('/\.qs-page-home \.qs-item-chips \.catalog-chip \{\s*font-size: 0\.5rem;/')
        ->toMatch('/\.qs-page-home \.qs-item-price small \{\s*margin-bottom: 0\.15rem;\s*font-size: 0\.625rem;/');
});

test('customer and admin footers display QuinCode credit', function () {
    $this->get(route('home'))
        ->assertOk()
        ->assertSee('class="footer-credit">Crafted by QuinCode</span>', false);

    expect((string) file_get_contents(resource_path('views/admin/layouts/__footer.blade.php')))
        ->toContain('Crafted by QuinCode');
});

test('item cards omit price label text while bundle info stays visible', function () {
    $css = (string) file_get_contents(public_path('assets/customer/css/customer-modern.css'));

    expect($css)
        ->not->toMatch('/qs-item-price-label/')
        ->toMatch('/\.qs-catalog-section \.qs-item-price small \{\s*margin-bottom: 0\.15rem;\s*font-size: 0\.625rem;/')
        ->toMatch('/\.qs-page-home \.qs-item-price small \{\s*margin-bottom: 0\.15rem;\s*font-size: 0\.625rem;/');

    $this->get(route('catalog'))
        ->assertOk()
        ->assertDontSee('qs-item-price-label', false)
        ->assertDontSee('Harga sewa</small>', false)
        ->assertSee('class="qs-item-price-line"', false);

    $this->get(route('home'))
        ->assertOk()
        ->assertDontSee('qs-item-price-label', false)
        ->assertDontSee('Harga sewa</small>', false)
        ->assertSee('class="qs-item-price-line"', false);

    $skincareView = (string) file_get_contents(resource_path('views/customer/l2-skincare.blade.php'));
    expect($skincareView)
        ->not->toContain('qs-item-price-label')
        ->not->toContain('Harga</small>');
});

test('item card chips use compact pill borders with distinct category and type colors', function () {
    $css = (string) file_get_contents(public_path('assets/customer/css/customer-modern.css'));

    expect($css)
        ->toMatch('/\.qs-item-chips \.catalog-chip \{\s*padding: 0\.05rem 0\.42rem;\s*border: 1px solid #2563eb;\s*border-radius: 999px;\s*background: transparent;\s*color: var\(--qs-ink-2\);\s*font-size: 0\.5625rem;/')
        ->toMatch('/\.qs-item-chips \.catalog-chip-primary \{\s*border-color: #f59e0b;\s*\}/')
        ->toMatch('/\.qs-item-card-dark \.qs-item-chips \.catalog-chip \{\s*border-color: #60a5fa;/')
        ->toMatch('/\.qs-item-card-dark \.qs-item-chips \.catalog-chip-primary \{\s*border-color: #f59e0b;\s*\}/')
        ->toMatch('/\.qs-catalog-section \.qs-item-chips \.catalog-chip \{\s*font-size: 0\.5rem;\s*padding: 0\.03rem 0\.34rem;/')
        ->toMatch('/\.qs-page-home \.qs-item-chips \.catalog-chip \{\s*font-size: 0\.5rem;\s*padding: 0\.03rem 0\.34rem;/');
});

test('item cards render price amount and unit as separate elements', function () {
    $this->get(route('catalog'))
        ->assertOk()
        ->assertSee('class="qs-item-chips"', false)
        ->assertSee('class="qs-item-price-line"', false)
        ->assertSee('class="qs-item-price-amount">Rp250.000</span>', false)
        ->assertSee('class="qs-item-price-unit">per 3 hari</span>', false);

    $this->get(route('home'))
        ->assertOk()
        ->assertSee('class="qs-item-price-amount">Rp250.000</span>', false)
        ->assertSee('class="qs-item-price-unit">per 3 hari</span>', false);

    $this->get(route('catalog.bundles'))
        ->assertOk()
        ->assertSee('class="qs-item-price-amount">Rp', false);
});

test('bundle listing shows active bundles and supports search, category, and sort', function () {
    Bundle::create([
        'bundle_code' => 'PAKET_NONAKTIF_UJI',
        'bundle_name' => 'Paket Nonaktif Uji',
        'package_category' => 'Pernikahan',
        'price' => 100000,
        'is_active' => false,
    ]);

    $this->get(route('catalog.bundles'))
        ->assertOk()
        ->assertSee('Paket Bundling untuk Acara Anda')
        ->assertSee('Paket Pengantin Jawa Lengkap')
        ->assertSee('Paket Wisuda Lengkap')
        ->assertSee('Paket Karnaval Nusantara')
        ->assertSeeText('3 paket ditemukan')
        ->assertDontSee('Paket Nonaktif Uji');

    $this->get(route('catalog.bundles', ['q' => 'Kebaya']))
        ->assertOk()
        ->assertSee('Paket Pengantin Jawa Lengkap')
        ->assertDontSee('Paket Karnaval Nusantara');

    $this->get(route('catalog.bundles', ['kategori' => 'Wisuda']))
        ->assertOk()
        ->assertSee('Paket Wisuda Lengkap')
        ->assertDontSee('Paket Pengantin Jawa Lengkap')
        ->assertDontSee('Paket Karnaval Nusantara');

    $this->get(route('catalog.bundles', ['sort' => 'price_low']))
        ->assertOk()
        ->assertSeeInOrder(['Paket Karnaval Nusantara', 'Paket Wisuda Lengkap', 'Paket Pengantin Jawa Lengkap']);

    $this->get(route('catalog.bundles', ['q' => 'tidak-ada-yang-cocok']))
        ->assertOk()
        ->assertSee('Paket tidak ditemukan');
});

test('navbar links to bundle listing on customer pages', function () {
    $bundlesUrl = route('catalog.bundles');

    $this->get(route('home'))
        ->assertOk()
        ->assertSee('Paket Bundling')
        ->assertSee('href="' . e($bundlesUrl) . '"', false);

    $this->get(route('catalog.bundles'))
        ->assertOk()
        ->assertSee('aria-current="page"', false);

    $this->get(route('catalog.bundle', $this->bundle))
        ->assertOk()
        ->assertSee('href="' . e($bundlesUrl) . '"', false);
});

test('l2 skincare has a dedicated page that reuses the catalog layout', function () {
    $category = Category::firstOrCreate(
        ['slug' => 'l2-skincare'],
        [
            'cat_name' => 'L2 Skincare',
            'description' => 'Produk perawatan kulit L2 Skincare.',
            'sort_order' => 6,
            'is_active' => true,
        ]
    );

    $serumType = ItemType::create([
        'name' => 'Serum',
        'slug' => 'serum-l2',
        'description' => 'Serum perawatan wajah.',
        'sort_order' => 10,
        'is_active' => true,
    ]);

    Item::create([
        'name' => 'Serum L2 Skincare',
        'category_id' => $category->id,
        'price' => 150000,
        'price_unit' => 'per paket',
        'item_type' => $serumType->slug,
        'is_active' => true,
        'sort_order' => 1,
    ]);

    $skincareUrl = route('catalog.skincare');
    expect($skincareUrl)->toBe(url('/l2-skincare'));

    $totalSkincare = Item::where('category_id', $category->id)->where('is_active', true)->count();

    $this->get(route('home'))
        ->assertOk()
        ->assertSee('L2 Skincare')
        ->assertSee('href="' . e($skincareUrl) . '"', false);

    $this->get($skincareUrl)
        ->assertOk()
        ->assertSee('qs-catalog-hero', false)
        ->assertSee('qs-item-card', false)
        ->assertSee('L2 Skincare')
        ->assertSee('Serum L2 Skincare')
        ->assertSee($totalSkincare . '</strong> item ditemukan', false)
        ->assertSee('Serum')
        ->assertDontSee('Kebaya Jawa Putri')
        ->assertSee('href="' . e($skincareUrl) . '"', false);

    $this->get(route('catalog.skincare', ['jenis' => $serumType->slug]))
        ->assertOk()
        ->assertSee('Serum L2 Skincare')
        ->assertSee('aria-current="page"', false);

    $this->get('/katalog/l2-skincare')
        ->assertStatus(301)
        ->assertRedirect($skincareUrl);

    $this->get(route('catalog.category', $category->slug))
        ->assertStatus(301)
        ->assertRedirect($skincareUrl);
});

test('l2 skincare has dummy data, a dedicated detail page, and its own whatsapp inquiry', function () {
    $item = Item::where('name', 'L2 Gentle Facial Wash')->firstOrFail();
    $skincareCount = Item::whereHas('category', fn ($query) => $query->where('slug', 'l2-skincare'))->count();

    expect($skincareCount)->toBeGreaterThanOrEqual(7)
        ->and($item->category->slug)->toBe('l2-skincare');

    $detailUrl = route('catalog.skincare.detail', $item);
    expect($detailUrl)->toBe(url('/l2-skincare/' . $item->id));

    $this->get(route('catalog.skincare'))
        ->assertOk()
        ->assertSee('L2 Gentle Facial Wash')
        ->assertSee('Daily Sunscreen SPF 50')
        ->assertSee('href="' . e($detailUrl) . '"', false);

    $response = $this->get($detailUrl)
        ->assertOk()
        ->assertSee('L2 Gentle Facial Wash')
        ->assertSee('Informasi produk')
        ->assertSee('Rp85.000 per botol')
        ->assertSee('Pembersih Wajah')
        ->assertSee('Semua jenis kulit')
        ->assertSee('Kembali')
        ->assertSee('qs-detail-back', false)
        ->assertSee('Tanya Produk via WhatsApp')
        ->assertSee('og:type" content="product"', false)
        ->assertDontSee('Kebaya Jawa Putri');

    $expectedLink = app(WhatsappRentalService::class)->skincareInquiry($item);
    $response->assertSee(e($expectedLink), false);

    $decoded = urldecode($expectedLink);
    expect($decoded)
        ->toContain('L2 Gentle Facial Wash')
        ->toContain($detailUrl)
        ->toContain($item->image_url)
        ->not->toContain('tersedia untuk disewa');

    // URL katalog lama diarahkan ke halaman detail khusus.
    $this->get(route('catalog.item', $item))
        ->assertStatus(301)
        ->assertRedirect($detailUrl);
});

test('layanan perawatan has a listing, detail page, dummy data, and type filter', function () {
    $item = Item::where('name', 'Facial Brightening Glow')->firstOrFail();
    $treatmentCount = Item::whereHas('category', fn ($query) => $query->where('slug', 'layanan-perawatan'))->count();
    $listingUrl = route('catalog.treatments');
    $detailUrl = route('catalog.treatment', $item);

    expect($listingUrl)->toBe(url('/layanan-perawatan'))
        ->and($detailUrl)->toBe(url('/layanan-perawatan/' . $item->id))
        ->and($treatmentCount)->toBeGreaterThanOrEqual(7)
        ->and(Category::where('slug', 'layanan-perawatan')->value('sort_order'))->toBe(8);

    $this->get(route('home'))
        ->assertOk()
        ->assertSee('Layanan Perawatan')
        ->assertSee('href="' . e($listingUrl) . '"', false);

    $this->get($listingUrl)
        ->assertOk()
        ->assertSee('qs-catalog-hero', false)
        ->assertSee('Layanan Perawatan')
        ->assertSee('Facial Brightening Glow')
        ->assertSee('Body Scrub &amp; Brightening', false)
        ->assertSee($treatmentCount . '</strong> layanan ditemukan', false)
        ->assertSee('Perawatan Wajah')
        ->assertSee('Perawatan Tubuh')
        ->assertSee('Perawatan Rambut')
        ->assertSee('href="' . e($detailUrl) . '"', false)
        ->assertDontSee('Kebaya Jawa Putri');

    $this->get(route('catalog.treatments', ['jenis' => 'perawatan-tubuh']))
        ->assertOk()
        ->assertSee('Body Scrub &amp; Brightening', false)
        ->assertSee('Body Spa &amp; Relaxing Massage', false)
        ->assertSee('aria-current="page"', false)
        ->assertDontSee('Facial Brightening Glow');

    $response = $this->get($detailUrl)
        ->assertOk()
        ->assertSee('Facial Brightening Glow')
        ->assertSee('Informasi layanan')
        ->assertSee('Rp120.000 per sesi')
        ->assertSee('60 menit')
        ->assertSee('Perawatan Wajah')
        ->assertSee('Kembali')
        ->assertSee('qs-detail-back', false)
        ->assertSee('Pesan Layanan via WhatsApp')
        ->assertSee('og:type" content="product"', false)
        ->assertDontSee('Kebaya Jawa Putri');

    $expectedLink = app(WhatsappRentalService::class)->treatmentInquiry($item);
    $response->assertSee(e($expectedLink), false);

    $decoded = urldecode($expectedLink);
    expect($decoded)
        ->toContain('Facial Brightening Glow')
        ->toContain($detailUrl)
        ->toContain($item->image_url);

    $this->get(route('catalog.category', 'layanan-perawatan'))
        ->assertStatus(301)
        ->assertRedirect($listingUrl);

    $this->get('/katalog/layanan-perawatan')
        ->assertStatus(301)
        ->assertRedirect($listingUrl);

    $this->get(route('catalog.item', $item))
        ->assertStatus(301)
        ->assertRedirect($detailUrl);
});

test('skincare and treatment detail pages reject items from other categories or inactive data', function () {
    $skincare = Item::where('name', 'L2 Gentle Facial Wash')->firstOrFail();
    $treatment = Item::where('name', 'Facial Brightening Glow')->firstOrFail();

    $this->get(route('catalog.treatment', $skincare))->assertNotFound();
    $this->get(route('catalog.skincare.detail', $treatment))->assertNotFound();

    $skincare->update(['is_active' => false]);
    $treatment->update(['is_active' => false]);

    $this->get(route('catalog.skincare.detail', $skincare))->assertNotFound();
    $this->get(route('catalog.treatment', $treatment))->assertNotFound();
});

test('general catalog and sitemap route dedicated care items to their own pages', function () {
    $skincare = Item::where('name', 'L2 Gentle Facial Wash')->firstOrFail();
    $treatment = Item::where('name', 'Facial Brightening Glow')->firstOrFail();

    $this->get(route('catalog'))
        ->assertOk()
        ->assertSee('Kebaya Jawa Putri')
        ->assertDontSee('L2 Gentle Facial Wash')
        ->assertDontSee('Facial Brightening Glow');

    $this->get(route('sitemap'))
        ->assertOk()
        ->assertSee(route('catalog.skincare'), false)
        ->assertSee(route('catalog.treatments'), false)
        ->assertSee(route('catalog.skincare.detail', $skincare), false)
        ->assertSee(route('catalog.treatment', $treatment), false)
        ->assertDontSee(route('catalog.item', $skincare), false)
        ->assertDontSee(route('catalog.item', $treatment), false)
        ->assertDontSee(route('catalog.category', 'layanan-perawatan'), false);
});

test('bundle detail has a back button like item detail', function () {
    $bundlesUrl = route('catalog.bundles');

    $this->get(route('catalog.bundle', $this->bundle))
        ->assertOk()
        ->assertSee('qs-detail-topbar', false)
        ->assertSee('qs-detail-back', false)
        ->assertSee('data-history-back', false)
        ->assertSee('Kembali')
        ->assertSee('href="' . e($bundlesUrl) . '"', false)
        ->assertSee('Paket Pengantin Jawa Lengkap');
});

test('inactive category and item detail pages return 404', function () {
    $category = Category::create([
        'cat_name' => 'Arsip',
        'slug' => 'arsip',
        'is_active' => false,
    ]);

    $item = Item::create([
        'name' => 'Item Arsip',
        'category_id' => $this->category->id,
        'price' => 50000,
        'item_type' => 'pakaian',
        'is_active' => false,
    ]);

    $this->get(route('catalog.category', $category->slug))->assertNotFound();
    $this->get(route('catalog.item', $item))->assertNotFound();
});

test('item detail shows price and a whatsapp rental button', function () {
    $response = $this->get(route('catalog.item', $this->item))
        ->assertOk()
        ->assertSee('Kebaya Jawa Putri')
        ->assertSee('Rp250.000 per 3 hari')
        ->assertSee('og:image', false)
        ->assertSee('property="og:type" content="product"', false);

    $expectedLink = app(WhatsappRentalService::class)->itemInquiry($this->item);

    $response->assertSee(e($expectedLink), false);
    $response->assertSee('wa.me/6289662103060', false);

    $decoded = urldecode($expectedLink);
    expect($decoded)
        ->toContain('Kebaya Jawa Putri')
        ->toContain(route('catalog.item', $this->item))
        ->toContain($this->item->image_url)
        ->toContain('tersedia untuk disewa');
});

test('bundle detail shows components and a whatsapp rental button', function () {
    $response = $this->get(route('catalog.bundle', $this->bundle))
        ->assertOk()
        ->assertSee('Paket Pengantin Jawa Lengkap')
        ->assertSee('Kebaya Jawa Putri')
        ->assertSee('Siger Pengantin')
        ->assertSee('Rias Pengantin');

    $expectedLink = app(WhatsappRentalService::class)->bundleInquiry($this->bundle);

    $response->assertSee(e($expectedLink), false);

    $decoded = urldecode($expectedLink);
    expect($decoded)
        ->toContain('Paket Pengantin Jawa Lengkap')
        ->toContain(route('catalog.bundle', ['bundle' => $this->bundle->bundle_code]))
        ->toContain($this->bundle->image_url)
        ->toContain('tersedia untuk disewa');
});

test('inactive bundle detail page returns 404', function () {
    $bundle = Bundle::create([
        'bundle_code' => 'PAKET_ARSIP',
        'bundle_name' => 'Paket Arsip',
        'price' => 100000,
        'is_active' => false,
    ]);

    $this->get(route('catalog.bundle', $bundle))->assertNotFound();
});

test('whatsapp buttons are hidden when admin number is not configured', function () {
    Setting::set('whatsapp_number', null);

    $this->get(route('home'))->assertOk()->assertDontSee('wa.me/', false);
    $this->get(route('catalog.item', $this->item))->assertOk()->assertDontSee('wa.me/', false);
    $this->get(route('catalog.bundles'))->assertOk()->assertDontSee('wa.me/', false);
    $this->get(route('catalog.bundle', $this->bundle))->assertOk()->assertDontSee('wa.me/', false);
});

test('whatsapp service normalizes indonesian phone numbers and formats price', function () {
    $service = app(WhatsappRentalService::class);

    expect($service->normalizePhone('0812-3456-7890'))->toBe('6281234567890')
        ->and($service->normalizePhone('+62 812 3456 7890'))->toBe('6281234567890')
        ->and($service->normalizePhone('6281234567890'))->toBe('6281234567890')
        ->and($service->normalizePhone(''))->toBeNull()
        ->and($service->formatPrice(250000, 'per 3 hari'))->toBe('Rp250.000 per 3 hari');
});

test('admin can customize whatsapp templates through settings', function () {
    Setting::set('whatsapp_item_template', 'Halo {contact_name}, cek {item_name} di {item_link} ({item_image})');
    Setting::set('whatsapp_number', '081299998888');

    $url = app(WhatsappRentalService::class)->itemInquiry($this->item);

    expect($url)->toStartWith('https://wa.me/6281299998888?text=')
        ->and(urldecode($url))->toContain('cek Kebaya Jawa Putri di')
        ->toContain($this->item->image_url);
});
