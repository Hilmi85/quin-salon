<?php

use App\Models\Bundle;
use App\Models\Category;
use App\Models\Item;
use App\Models\ItemType;
use App\Models\Setting;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Support\Facades\Schema;

beforeEach(function () {
    $this->seed(DatabaseSeeder::class);

    $this->admin = User::where('email', 'admin@quinsalon.com')->firstOrFail();
    $this->actingAs($this->admin);
});

test('admin catalog pages render successfully', function () {
    $this->get(route('dashboard'))->assertOk()->assertSee('Dashboard');

    $this->get(route('categories.index'))->assertOk()->assertSee('Pakaian Adat')->assertSee('Pakaian Pernikahan')->assertSee('baju-pernikahan')
        ->assertDontSee('data-label="Navbar"', false);
    $this->get(route('categories.create'))->assertOk()->assertSee('Tambah Kategori')
        ->assertDontSee('Tampilkan di navbar')
        ->assertDontSee('show_in_navbar', false);
    $this->get(route('categories.edit', Category::firstOrFail()))->assertOk()
        ->assertDontSee('Tampilkan di navbar')
        ->assertDontSee('show_in_navbar', false);

    $this->get(route('item-types.index'))->assertOk()->assertSee('Pakaian');
    $this->get(route('item-types.create'))->assertOk()->assertSee('Tambah Jenis');

    $this->get(route('items.index'))->assertOk()->assertSee('Kebaya Jawa Putri')->assertSee('Pakaian Pernikahan');
    $this->get(route('items.create'))->assertOk()->assertSee('Tambah Item')->assertSee('Pakaian Pernikahan');
    $this->get(route('items.edit', Item::firstOrFail()))->assertOk();

    $this->get(route('dashboard'))->assertOk()->assertSee('Pakaian Pernikahan');

    $this->get(route('bundles.index'))->assertOk()->assertSee('Paket Pengantin Jawa Lengkap');
    $this->get(route('bundles.create'))->assertOk();
    $this->get(route('bundles.edit', Bundle::firstOrFail()))->assertOk();

    $this->get(route('settings.edit'))->assertOk()->assertSee('Pengaturan Situs')->assertSee('URL Google Maps');
});

test('admin can create, update, and delete a category', function () {
    $this->post(route('categories.store'), [
        'cat_name' => 'Baju Pengantin',
        'slug' => 'baju-pengantin',
        'description' => 'Koleksi khusus pengantin.',
        'sort_order' => 7,
        'is_active' => '1',
    ])->assertRedirect(route('categories.index'));

    $category = Category::where('slug', 'baju-pengantin')->firstOrFail();
    expect($category->cat_name)->toBe('Baju Pengantin')
        ->and($category->sort_order)->toBe(7)
        ->and($category->is_active)->toBeTrue()
        ->and(Schema::hasColumn('categories', 'show_in_navbar'))->toBeFalse();

    $this->put(route('categories.update', $category), [
        'cat_name' => 'Baju Pengantin Adat',
        'slug' => 'baju-pengantin',
        'sort_order' => 8,
        'is_active' => '0',
    ])->assertRedirect(route('categories.index'));

    $category->refresh();
    expect($category->cat_name)->toBe('Baju Pengantin Adat')
        ->and($category->is_active)->toBeFalse();

    $this->delete(route('categories.destroy', $category))
        ->assertRedirect(route('categories.index'));

    expect(Category::withTrashed()->find($category->id)->trashed())->toBeTrue();
});

test('category with items can not be deleted', function () {
    $category = Category::where('slug', 'baju-adat')->firstOrFail();

    $this->delete(route('categories.destroy', $category))
        ->assertRedirect(route('categories.index'))
        ->assertSessionHas('error');

    expect($category->fresh())->not->toBeNull();
});

test('admin can create and update an item', function () {
    $category = Category::where('slug', 'baju-adat')->firstOrFail();

    $this->post(route('items.store'), [
        'name' => 'Kebaya Modern Uji',
        'description' => 'Kebaya untuk acara resmi.',
        'price' => 320000,
        'price_unit' => 'per 3 hari',
        'category_id' => $category->id,
        'item_type' => 'pakaian',
        'adat_category' => 'Jawa',
        'gender' => 'Perempuan',
        'sort_order' => 11,
        'is_active' => '1',
    ])->assertRedirect(route('items.index'));

    $item = Item::where('name', 'Kebaya Modern Uji')->firstOrFail();
    expect((float) $item->price)->toBe(320000.0)
        ->and($item->price_unit)->toBe('per 3 hari')
        ->and($item->is_active)->toBeTrue();

    $this->put(route('items.update', $item), [
        'name' => 'Kebaya Modern Uji Update',
        'description' => 'Diperbarui.',
        'price' => 350000,
        'price_unit' => 'per hari',
        'category_id' => $category->id,
        'item_type' => 'pakaian',
        'sort_order' => 12,
        'is_active' => '0',
    ])->assertRedirect(route('items.index'));

    $item->refresh();
    expect($item->name)->toBe('Kebaya Modern Uji Update')
        ->and($item->price_unit)->toBe('per hari')
        ->and($item->is_active)->toBeFalse();

    $this->post(route('items.updateStatus', $item))
        ->assertRedirect();

    expect($item->fresh()->is_active)->toBeTrue();
});

test('item validation rejects invalid price unit and missing category', function () {
    $this->post(route('items.store'), [
        'name' => 'Item Invalid',
        'price' => 100000,
        'price_unit' => 'per abad',
        'category_id' => 999999,
        'item_type' => 'pakaian',
    ])->assertSessionHasErrors(['category_id', 'price_unit']);

    expect(Item::where('name', 'Item Invalid')->exists())->toBeFalse();
});

test('admin can create and update a bundle with its items', function () {
    $items = Item::whereIn('name', ['Kebaya Jawa Putri', 'Siger Pengantin'])->get();

    $this->post(route('bundles.store'), [
        'bundle_code' => 'paket_uji',
        'bundle_name' => 'Paket Uji',
        'package_category' => 'Uji',
        'description' => 'Paket untuk pengujian.',
        'price' => 450000,
        'rental_duration_days' => 2,
        'is_active' => '1',
        'bundle_items' => $items->pluck('id')->all(),
        'item_quantities' => [
            $items[0]->id => 1,
            $items[1]->id => 2,
        ],
    ])->assertRedirect(route('bundles.index'));

    $bundle = Bundle::where('bundle_code', 'PAKET_UJI')->firstOrFail();
    expect($bundle->bundleItems()->count())->toBe(2)
        ->and($bundle->bundleItems()->where('item_id', $items[1]->id)->value('quantity'))->toBe(2);

    $this->put(route('bundles.update', $bundle), [
        'bundle_code' => 'PAKET_UJI',
        'bundle_name' => 'Paket Uji Update',
        'price' => 475000,
        'is_active' => '0',
        'bundle_items' => [$items[0]->id],
        'item_quantities' => [$items[0]->id => 1],
    ])->assertRedirect(route('bundles.index'));

    $bundle->refresh();
    expect($bundle->bundle_name)->toBe('Paket Uji Update')
        ->and($bundle->is_active)->toBeFalse()
        ->and($bundle->bundleItems()->count())->toBe(1);

    $this->delete(route('bundles.destroy', $bundle))
        ->assertRedirect(route('bundles.index'));

    expect(Bundle::withTrashed()->find($bundle->id)->trashed())->toBeTrue();
});

test('admin can update site settings including whatsapp number and templates', function () {
    $this->put(route('settings.update'), [
        'site_name' => 'Quin Salon Pasuruan',
        'contact_name' => 'Kak Quin',
        'whatsapp_number' => '081200001111',
        'email' => 'halo@quinsalon.my.id',
        'address' => 'Sebani, Gadingrejo, Kota Pasuruan',
        'maps_url' => 'https://www.google.com/maps/place/Salon+cinta/@-7.6492846,112.8903835,17z',
        'opening_hours' => 'Setiap hari 08.00 - 21.00',
        'hero_title' => 'Judul Baru',
        'hero_subtitle' => 'Subjudul baru',
        'about_text' => 'Tentang baru',
        'whatsapp_item_template' => 'Halo {contact_name}: {item_name} {item_link}',
    ])->assertRedirect(route('settings.edit'));

    expect(Setting::get('site_name'))->toBe('Quin Salon Pasuruan')
        ->and(Setting::get('contact_name'))->toBe('Kak Quin')
        ->and(Setting::get('whatsapp_number'))->toBe('081200001111')
        ->and(Setting::get('maps_url'))->toBe('https://www.google.com/maps/place/Salon+cinta/@-7.6492846,112.8903835,17z')
        ->and(Setting::get('whatsapp_item_template'))->toBe('Halo {contact_name}: {item_name} {item_link}');

    $this->get(route('home'))
        ->assertOk()
        ->assertSee('Quin Salon Pasuruan')
        ->assertSee('Judul Baru')
        ->assertSee('wa.me/6281200001111', false);
});

test('admin dashboard warns when whatsapp number is empty', function () {
    Setting::set('whatsapp_number', null);

    $this->get(route('dashboard'))
        ->assertOk()
        ->assertSee('Nomor WhatsApp admin belum diatur');
});

test('admin can create, update, and delete an item type', function () {
    $this->post(route('item-types.store'), [
        'name' => 'Serum Wajah',
        'slug' => '',
        'description' => 'Produk perawatan wajah.',
        'sort_order' => 9,
        'is_active' => '1',
    ])->assertRedirect(route('item-types.index'));

    $itemType = ItemType::where('slug', 'serum-wajah')->firstOrFail();
    expect($itemType->name)->toBe('Serum Wajah')
        ->and($itemType->description)->toBe('Produk perawatan wajah.')
        ->and($itemType->sort_order)->toBe(9)
        ->and($itemType->is_active)->toBeTrue();

    $this->get(route('items.create'))
        ->assertOk()
        ->assertSee('Serum Wajah');

    $category = Category::where('slug', 'baju-adat')->firstOrFail();
    $this->post(route('items.store'), [
        'name' => 'Serum L2 Uji',
        'price' => 150000,
        'category_id' => $category->id,
        'item_type' => 'serum-wajah',
        'is_active' => '1',
    ])->assertRedirect(route('items.index'));

    $item = Item::where('name', 'Serum L2 Uji')->firstOrFail();
    expect($item->item_type)->toBe('serum-wajah');

    $this->delete(route('item-types.destroy', $itemType))
        ->assertRedirect(route('item-types.index'))
        ->assertSessionHas('error');
    expect($itemType->fresh())->not->toBeNull();

    $this->put(route('item-types.update', $itemType), [
        'name' => 'Serum Wajah Premium',
        'slug' => 'serum-wajah-premium',
        'description' => 'Diperbarui.',
        'sort_order' => 10,
        'is_active' => '0',
    ])->assertRedirect(route('item-types.index'));

    $itemType->refresh();
    expect($itemType->name)->toBe('Serum Wajah Premium')
        ->and($itemType->slug)->toBe('serum-wajah-premium')
        ->and($itemType->is_active)->toBeFalse()
        ->and($item->fresh()->item_type)->toBe('serum-wajah-premium');

    $unusedType = ItemType::create([
        'name' => 'Masker',
        'slug' => 'masker',
        'sort_order' => 11,
        'is_active' => true,
    ]);

    $this->delete(route('item-types.destroy', $unusedType))
        ->assertRedirect(route('item-types.index'));

    expect(ItemType::withTrashed()->find($unusedType->id)->trashed())->toBeTrue();
});

test('item validation rejects an unknown item type', function () {
    $category = Category::where('slug', 'baju-adat')->firstOrFail();

    $this->post(route('items.store'), [
        'name' => 'Item Jenis Asing',
        'price' => 100000,
        'category_id' => $category->id,
        'item_type' => 'jenis-tidak-ada',
    ])->assertSessionHasErrors('item_type');

    expect(Item::where('name', 'Item Jenis Asing')->exists())->toBeFalse();
});
