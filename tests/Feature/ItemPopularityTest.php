<?php

use App\Models\Category;
use App\Models\Item;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Support\Facades\DB;

beforeEach(function () {
    $this->seed(DatabaseSeeder::class);

    // Mulai dari nol agar setiap test mengatur sendiri data klik yang diuji.
    DB::table('items')->update(['inquiry_clicks' => 0]);

    $this->item = Item::where('name', 'Kebaya Jawa Putri')->firstOrFail();
});

test('seeded popular items have dummy inquiry clicks between 30 and 300', function () {
    $this->seed(\Database\Seeders\ItemSeeder::class);

    $html = $this->get(route('home'))->assertOk()->getContent();

    $start = strpos($html, 'class="container-fluid qs-section-sheet qs-featured-section"');
    $end = strpos($html, 'class="container-fluid section-dark qs-bundle-section"', $start);
    $section = substr($html, $start, $end - $start);

    preg_match_all('/<span class="qs-item-interest"[^>]*>.*?([\d.]+)x ditanyakan/s', $section, $matches);

    expect($matches[1])->toHaveCount(4);

    $counts = array_map(fn (string $value) => (int) str_replace('.', '', $value), $matches[1]);

    foreach ($counts as $count) {
        expect($count)->toBeGreaterThanOrEqual(30)
            ->toBeLessThanOrEqual(300);
    }

    expect($counts)->toBe([287, 150, 120, 95]);
});

test('home page orders the most wanted items by message-to-admin click frequency', function () {
    $mostClicked = Item::where('name', 'Rias Pengantin')->firstOrFail();
    $secondMostClicked = Item::where('name', 'Siger Pengantin')->firstOrFail();

    DB::table('items')->where('id', $mostClicked->id)->update(['inquiry_clicks' => 7]);
    DB::table('items')->where('id', $secondMostClicked->id)->update(['inquiry_clicks' => 3]);

    $html = $this->get(route('home'))->assertOk()->getContent();

    $start = strpos($html, 'class="container-fluid qs-section-sheet qs-featured-section"');
    $end = strpos($html, 'class="container-fluid section-dark qs-bundle-section"', $start);

    expect($start)->not->toBeFalse()
        ->and($end)->not->toBeFalse();

    $section = substr($html, $start, $end - $start);
    $mostClickedPosition = strpos($section, $mostClicked->name);
    $secondMostClickedPosition = strpos($section, $secondMostClicked->name);
    $defaultFirstPosition = strpos($section, 'Kebaya Jawa Putri');

    expect($section)
        ->toContain('Item paling diminati')
        ->toContain('4 item paling diminati')
        ->toContain('data-item-inquiry="' . $mostClicked->id . '"')
        ->and($mostClickedPosition)->not->toBeFalse()
        ->and($secondMostClickedPosition)->not->toBeFalse()
        ->and($mostClickedPosition)->toBeLessThan($secondMostClickedPosition)
        ->and($secondMostClickedPosition)->toBeLessThan($defaultFirstPosition);
});

test('item cards show how many times an item was asked only when clicked at least five times', function () {
    $popular = Item::where('name', 'Rias Pengantin')->firstOrFail();

    DB::table('items')->where('id', $popular->id)->update(['inquiry_clicks' => 4]);

    $html = $this->get(route('home'))->assertOk()->getContent();

    $start = strpos($html, 'class="container-fluid qs-section-sheet qs-featured-section"');
    $end = strpos($html, 'class="container-fluid section-dark qs-bundle-section"', $start);
    $section = substr($html, $start, $end - $start);

    expect($section)
        ->not->toContain('4x ditanyakan')
        ->and(substr_count($section, 'class="qs-item-interest"'))->toBe(0);

    DB::table('items')->where('id', $popular->id)->update(['inquiry_clicks' => 5]);

    $html = $this->get(route('home'))->assertOk()->getContent();

    $start = strpos($html, 'class="container-fluid qs-section-sheet qs-featured-section"');
    $end = strpos($html, 'class="container-fluid section-dark qs-bundle-section"', $start);
    $section = substr($html, $start, $end - $start);

    expect($section)
        ->toContain('5x ditanyakan')
        ->and(substr_count($section, 'class="qs-item-interest"'))->toBe(1);

    DB::table('items')->where('id', $popular->id)->update(['inquiry_clicks' => 230]);

    $html = $this->get(route('home'))->assertOk()->getContent();

    $start = strpos($html, 'class="container-fluid qs-section-sheet qs-featured-section"');
    $end = strpos($html, 'class="container-fluid section-dark qs-bundle-section"', $start);
    $section = substr($html, $start, $end - $start);

    expect($section)
        ->toContain('230x ditanyakan')
        ->and(substr_count($section, 'class="qs-item-interest"'))->toBe(1);

    $this->get(route('catalog'))->assertOk()
        ->assertSee('230x ditanyakan');

    $css = (string) file_get_contents(public_path('assets/customer/css/customer-modern.css'));
    $builtHomeCss = (string) file_get_contents(public_path('assets/customer/css/customer.home.head.min.css'));

    expect($css)->toContain('.qs-item-interest')
        ->and($builtHomeCss)->toContain('.qs-item-interest');
});

test('message-to-admin clicks are counted for visible items only', function () {
    $this->post(route('catalog.item.inquiry-click', $this->item))
        ->assertNoContent();

    expect($this->item->fresh()->inquiry_clicks)->toBe(1);

    $this->item->update(['is_active' => false]);

    $this->post(route('catalog.item.inquiry-click', $this->item))
        ->assertNotFound();

    expect($this->item->fresh()->inquiry_clicks)->toBe(1);

    $itemInInactiveCategory = Item::where('name', 'Beskap Jawa Putra')->firstOrFail();
    Category::whereKey($itemInInactiveCategory->category_id)->update(['is_active' => false]);

    $this->post(route('catalog.item.inquiry-click', $itemInInactiveCategory))
        ->assertNotFound();

    expect($itemInInactiveCategory->fresh()->inquiry_clicks)->toBe(0);
});

test('item WhatsApp links and the pick list expose inquiry click tracking', function () {
    $homeHtml = $this->get(route('home'))->assertOk()->getContent();

    expect($homeHtml)
        ->toContain('name="item-inquiry-click-url" content="/katalog/__ITEM__/klik-pesan"')
        ->toContain('data-item-inquiry="' . $this->item->id . '"');

    $this->get(route('catalog'))->assertOk()
        ->assertSee('data-item-inquiry="' . $this->item->id . '"', false);

    $this->get(route('catalog.item', $this->item))->assertOk()
        ->assertSee('data-item-inquiry="' . $this->item->id . '"', false);

    $mainJs = (string) file_get_contents(public_path('assets/customer/js/main.js'));
    $builtJs = (string) file_get_contents(public_path('assets/customer/js/main.min.js'));

    expect($mainJs)
        ->toContain('trackItemInquiryClick')
        ->toContain('data-item-inquiry')
        ->toContain('data-pick-send')
        ->toContain('item-inquiry-click-url');
    expect($builtJs)
        ->toContain('data-item-inquiry')
        ->toContain('item-inquiry-click-url');
});
