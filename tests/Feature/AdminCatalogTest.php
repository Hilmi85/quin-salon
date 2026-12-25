<?php

use App\Models\Bundle;
use App\Models\Category;
use App\Models\Item;
use App\Models\ItemVariant;
use App\Models\Setting;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;

beforeEach(function () {
    $this->seed(DatabaseSeeder::class);

    $this->admin = User::where('email', 'admin@quinsalon.com')->firstOrFail();
    $this->actingAs($this->admin);
});

test('admin catalog pages render successfully', function () {
    $this->get(route('dashboard'))->assertOk()->assertSee('Dashboard');

    $this->get(route('categories.index'))->assertOk()->assertSee('Pakaian Adat');
    $this->get(route('categories.create'))->assertOk()->assertSee('Tambah Kategori');

    $this->get(route('items.index'))->assertOk()->assertSee('Kebaya Jawa Putri');
    $this->get(route('items.create'))->assertOk()->assertSee('Tambah Item');
    $this->get(route('items.edit', Item::firstOrFail()))->assertOk();

    $this->get(route('item-variants.index'))->assertOk()->assertSee('KJP-S');
    $this->get(route('item-variants.create'))->assertOk();
    $this->get(route('item-variants.edit', ItemVariant::firstOrFail()))->assertOk();

    $this->get(route('bundles.index'))->assertOk()->assertSee('Paket Pengantin Jawa Lengkap');
    $this->get(route('bundles.create'))->assertOk();
    $this->get(route('bundles.edit', Bundle::firstOrFail()))->assertOk();

    $this->get(route('settings.edit'))->assertOk()->assertSee('Pengaturan Situs');
});

test('admin can create, update, and delete a category', function () {
    $this->post(route('categories.store'), [
        'cat_name' => 'Baju Pengantin',
        'slug' => 'baju-pengantin',
        'description' => 'Koleksi khusus pengantin.',
        'show_in_navbar' => '1',
        'sort_order' => 7,
        'is_active' => '1',
    ])->assertRedirect(route('categories.index'));

    $category = Category::where('slug', 'baju-pengantin')->firstOrFail();
    expect($category->cat_name)->toBe('Baju Pengantin')
        ->and($category->show_in_navbar)->toBeTrue()
        ->and($category->sort_order)->toBe(7);

    $this->put(route('categories.update', $category), [
        'cat_name' => 'Baju Pengantin Adat',
        'slug' => 'baju-pengantin',
        'show_in_navbar' => '0',
        'sort_order' => 8,
        'is_active' => '0',
    ])->assertRedirect(route('categories.index'));

    $category->refresh();
    expect($category->cat_name)->toBe('Baju Pengantin Adat')
        ->and($category->show_in_navbar)->toBeFalse()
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

test('admin can manage item variants and duplicate variant is rejected', function () {
    $item = Item::where('name', 'Kebaya Jawa Putri')->firstOrFail();

    $this->post(route('item-variants.store'), [
        'item_id' => $item->id,
        'size' => 'XXL',
        'color' => 'Hijau',
        'price' => 300000,
        'stock' => 2,
        'is_active' => '1',
    ])->assertRedirect(route('item-variants.index'));

    $variant = ItemVariant::where('item_id', $item->id)->where('size', 'XXL')->firstOrFail();
    expect($variant->sku_code)->not->toBeEmpty()
        ->and($variant->stock)->toBe(2);

    $this->post(route('item-variants.store'), [
        'item_id' => $item->id,
        'size' => 'XXL',
        'color' => 'Hijau',
        'price' => 300000,
        'stock' => 1,
    ])->assertSessionHasErrors('size');

    $this->put(route('item-variants.update', $variant), [
        'item_id' => $item->id,
        'sku_code' => $variant->sku_code,
        'size' => 'XXL',
        'color' => 'Hijau',
        'price' => 310000,
        'stock' => 5,
        'is_active' => '1',
    ])->assertRedirect(route('item-variants.index'));

    expect($variant->fresh()->stock)->toBe(5);

    $this->delete(route('item-variants.destroy', $variant))
        ->assertRedirect(route('item-variants.index'));

    expect(ItemVariant::find($variant->id))->toBeNull();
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
        'site_name' => 'Quin Salon Jombang',
        'contact_name' => 'Kak Quin',
        'whatsapp_number' => '081200001111',
        'email' => 'halo@quinsalon.com',
        'address' => 'Jombang',
        'opening_hours' => 'Setiap hari 08.00 - 21.00',
        'hero_title' => 'Judul Baru',
        'hero_subtitle' => 'Subjudul baru',
        'about_text' => 'Tentang baru',
        'whatsapp_item_template' => 'Halo {contact_name}: {item_name} {item_link}',
    ])->assertRedirect(route('settings.edit'));

    expect(Setting::get('site_name'))->toBe('Quin Salon Jombang')
        ->and(Setting::get('contact_name'))->toBe('Kak Quin')
        ->and(Setting::get('whatsapp_number'))->toBe('081200001111')
        ->and(Setting::get('whatsapp_item_template'))->toBe('Halo {contact_name}: {item_name} {item_link}');

    $this->get(route('home'))
        ->assertOk()
        ->assertSee('Quin Salon Jombang')
        ->assertSee('Judul Baru')
        ->assertSee('wa.me/6281200001111', false);
});

test('admin dashboard warns when whatsapp number is empty', function () {
    Setting::set('whatsapp_number', null);

    $this->get(route('dashboard'))
        ->assertOk()
        ->assertSee('Nomor WhatsApp admin belum diatur');
});
