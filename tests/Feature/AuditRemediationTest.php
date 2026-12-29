<?php

use App\Models\Bundle;
use App\Models\BundleItem;
use App\Models\Category;
use App\Models\Item;
use App\Models\ItemType;
use App\Models\Role;
use App\Models\Setting;
use App\Models\User;
use App\Services\WhatsappRentalService;
use App\Support\ItemImage;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;

beforeEach(function () {
    $this->seed(DatabaseSeeder::class);

    $this->admin = User::where('email', 'admin@quinsalon.com')->firstOrFail();
    $this->category = Category::where('slug', 'baju-adat')->firstOrFail();
    $this->item = Item::where('name', 'Kebaya Jawa Putri')->firstOrFail();
    $this->bundle = Bundle::where('bundle_code', 'PAKET_PENGANTIN_JAWA')->firstOrFail();
});

test('komponen paket nonaktif, terhapus, atau berkategori nonaktif tidak tampil di publik dan WhatsApp', function () {
    $inactiveItem = Item::create([
        'name' => 'Item Nonaktif Paket',
        'category_id' => $this->category->id,
        'price' => 50000,
        'item_type' => 'pakaian',
        'is_active' => false,
    ]);

    $inactiveCategory = Category::create([
        'cat_name' => 'Kategori Nonaktif Paket',
        'slug' => 'kategori-nonaktif-paket',
        'is_active' => false,
    ]);

    $itemWithInactiveCategory = Item::create([
        'name' => 'Item Kategori Nonaktif Paket',
        'category_id' => $inactiveCategory->id,
        'price' => 50000,
        'item_type' => 'pakaian',
        'is_active' => true,
    ]);

    $deletedItem = Item::create([
        'name' => 'Item Terhapus Paket',
        'category_id' => $this->category->id,
        'price' => 50000,
        'item_type' => 'pakaian',
        'is_active' => true,
    ]);
    $deletedItem->delete();

    foreach ([$inactiveItem, $itemWithInactiveCategory, $deletedItem] as $hidden) {
        BundleItem::create([
            'bundle_id' => $this->bundle->id,
            'item_id' => $hidden->id,
            'quantity' => 1,
        ]);
    }

    Setting::set('whatsapp_bundle_template', 'Paket {bundle_name}: {bundle_items}');

    $this->get(route('catalog.bundle', $this->bundle))
        ->assertOk()
        ->assertSee('Kebaya Jawa Putri')
        ->assertSee('3 komponen')
        ->assertDontSee('Item Nonaktif Paket')
        ->assertDontSee('Item Kategori Nonaktif Paket')
        ->assertDontSee('Item Terhapus Paket');

    $message = urldecode((string) app(WhatsappRentalService::class)->bundleInquiry($this->bundle));
    expect($message)
        ->toContain('Kebaya Jawa Putri')
        ->not->toContain('Item Nonaktif Paket')
        ->not->toContain('Item Kategori Nonaktif Paket')
        ->not->toContain('Item Terhapus Paket');

    // Pencarian paket berdasarkan nama item nonaktif tidak boleh menemukan paket.
    $this->get(route('catalog.bundles', ['q' => 'Item Nonaktif Paket']))
        ->assertOk()
        ->assertDontSee($this->bundle->bundle_name);

    $visibleBundle = Bundle::create([
        'bundle_code' => 'PAKET_HITUNG_VISIBLE',
        'bundle_name' => 'Paket Hitung Visible',
        'price' => 100000,
        'is_active' => true,
    ]);
    BundleItem::create(['bundle_id' => $visibleBundle->id, 'item_id' => $this->item->id, 'quantity' => 1]);
    BundleItem::create(['bundle_id' => $visibleBundle->id, 'item_id' => $inactiveItem->id, 'quantity' => 1]);

    $listing = $this->get(route('catalog.bundles', ['q' => 'Paket Hitung Visible']))->assertOk();
    $listed = collect($listing->viewData('bundles')->items())->firstWhere('bundle_code', 'PAKET_HITUNG_VISIBLE');
    expect($listed)->not->toBeNull()
        ->and($listed->bundle_items_count)->toBe(1);
});

test('item pada kategori nonaktif atau terhapus tidak tampil di katalog, beranda, sitemap, dan detail 404', function () {
    $inactiveCategory = Category::create([
        'cat_name' => 'Kategori Arsip Uji',
        'slug' => 'kategori-arsip-uji',
        'is_active' => false,
    ]);

    $itemInInactiveCategory = Item::create([
        'name' => 'Item Kategori Nonaktif',
        'category_id' => $inactiveCategory->id,
        'price' => 75000,
        'item_type' => 'pakaian',
        'is_active' => true,
        'sort_order' => 0,
    ]);

    $trashedCategory = Category::create([
        'cat_name' => 'Kategori Terhapus Uji',
        'slug' => 'kategori-terhapus-uji',
        'is_active' => true,
    ]);

    $itemInTrashedCategory = Item::create([
        'name' => 'Item Kategori Terhapus',
        'category_id' => $trashedCategory->id,
        'price' => 75000,
        'item_type' => 'pakaian',
        'is_active' => true,
        'sort_order' => 0,
    ]);
    $trashedCategory->delete();

    $this->get(route('catalog'))
        ->assertOk()
        ->assertDontSee('Item Kategori Nonaktif')
        ->assertDontSee('Item Kategori Terhapus');

    $this->get(route('home'))
        ->assertOk()
        ->assertDontSee('Item Kategori Nonaktif')
        ->assertDontSee('Item Kategori Terhapus');

    $this->get(route('sitemap'))
        ->assertOk()
        ->assertDontSee(route('catalog.item', $itemInInactiveCategory), false)
        ->assertDontSee(route('catalog.item', $itemInTrashedCategory), false);

    $this->get(route('catalog.item', $itemInInactiveCategory))->assertNotFound();
    $this->get(route('catalog.item', $itemInTrashedCategory))->assertNotFound();
});

test('administrator terakhir tidak dapat dihapus', function () {
    $this->actingAs($this->admin);

    $adminRole = Role::where('role_name', 'admin')->firstOrFail();
    $staffRole = Role::firstOrCreate(['role_name' => 'staff'], ['description' => 'Staf']);
    $otherAdmin = User::factory()->create([
        'role_id' => $adminRole->id,
        'email' => 'admin-kedua@example.test',
    ]);

    // Simulasikan sesi admin yang role-nya di database sudah diturunkan
    // (mis. oleh admin lain), sehingga target adalah administrator terakhir.
    DB::table('users')->where('id', $this->admin->id)->update(['role_id' => $staffRole->id]);

    $this->delete(route('users.destroy', $otherAdmin))
        ->assertRedirect(route('users.index'))
        ->assertSessionHas('error');

    expect(User::find($otherAdmin->id))->not->toBeNull();
});

test('paket menolak item terhapus atau nonaktif baru tetapi mempertahankan item nonaktif yang sudah ada', function () {
    $this->actingAs($this->admin);

    $deletedItem = Item::create([
        'name' => 'Item Dihapus Paket',
        'category_id' => $this->category->id,
        'price' => 50000,
        'item_type' => 'pakaian',
        'is_active' => true,
    ]);
    $deletedItem->delete();

    $inactiveItem = Item::create([
        'name' => 'Item Nonaktif Baru Paket',
        'category_id' => $this->category->id,
        'price' => 50000,
        'item_type' => 'pakaian',
        'is_active' => false,
    ]);

    $this->post(route('bundles.store'), [
        'bundle_code' => 'PAKET_DIHAPUS',
        'bundle_name' => 'Paket Dihapus',
        'price' => 100000,
        'is_active' => '1',
        'bundle_items' => [$deletedItem->id],
    ])->assertSessionHasErrors('bundle_items.0');

    expect(Bundle::where('bundle_code', 'PAKET_DIHAPUS')->exists())->toBeFalse();

    $this->post(route('bundles.store'), [
        'bundle_code' => 'PAKET_NONAKTIF_BARU',
        'bundle_name' => 'Paket Nonaktif Baru',
        'price' => 100000,
        'is_active' => '1',
        'bundle_items' => [$inactiveItem->id],
    ])->assertSessionHasErrors('bundle_items.0');

    expect(Bundle::where('bundle_code', 'PAKET_NONAKTIF_BARU')->exists())->toBeFalse();

    BundleItem::create([
        'bundle_id' => $this->bundle->id,
        'item_id' => $inactiveItem->id,
        'quantity' => 1,
    ]);

    $this->put(route('bundles.update', $this->bundle), [
        'bundle_code' => $this->bundle->bundle_code,
        'bundle_name' => $this->bundle->bundle_name,
        'price' => 850000,
        'is_active' => '1',
        'bundle_items' => [$this->item->id, $inactiveItem->id],
        'item_quantities' => [$this->item->id => 1, $inactiveItem->id => 1],
    ])->assertRedirect(route('bundles.index'));

    expect($this->bundle->bundleItems()->where('item_id', $inactiveItem->id)->exists())->toBeTrue();
});

test('data yang di-soft-delete membebaskan nama, slug, atau kode untuk dibuat ulang', function () {
    $this->actingAs($this->admin);

    // Kategori
    $category = Category::create([
        'cat_name' => 'Kategori Ulang',
        'slug' => 'kategori-ulang',
        'is_active' => true,
    ]);
    $this->delete(route('categories.destroy', $category))->assertRedirect(route('categories.index'));
    expect(Category::withTrashed()->find($category->id)->cat_name)->toContain('#deleted-');

    $this->post(route('categories.store'), [
        'cat_name' => 'Kategori Ulang',
        'slug' => 'kategori-ulang',
        'is_active' => '1',
        'show_in_navbar' => '1',
    ])->assertRedirect(route('categories.index'));
    expect(Category::where('slug', 'kategori-ulang')->whereNull('deleted_at')->exists())->toBeTrue();

    // Jenis item
    $type = ItemType::create([
        'name' => 'Jenis Ulang',
        'slug' => 'jenis-ulang',
        'is_active' => true,
    ]);
    $this->delete(route('item-types.destroy', $type))->assertRedirect(route('item-types.index'));
    $this->post(route('item-types.store'), [
        'name' => 'Jenis Ulang',
        'slug' => 'jenis-ulang',
        'is_active' => '1',
    ])->assertRedirect(route('item-types.index'));
    expect(ItemType::where('slug', 'jenis-ulang')->exists())->toBeTrue();

    // Paket bundling
    $bundle = Bundle::create([
        'bundle_code' => 'PAKET_ULANG',
        'bundle_name' => 'Paket Ulang',
        'price' => 100000,
        'is_active' => true,
    ]);
    $this->delete(route('bundles.destroy', $bundle))->assertRedirect(route('bundles.index'));
    $this->post(route('bundles.store'), [
        'bundle_code' => 'PAKET_ULANG',
        'bundle_name' => 'Paket Ulang Baru',
        'price' => 120000,
        'is_active' => '1',
        'bundle_items' => [$this->item->id],
    ])->assertRedirect(route('bundles.index'));
    expect(Bundle::where('bundle_code', 'PAKET_ULANG')->whereNull('deleted_at')->exists())->toBeTrue();

    // Role
    $role = Role::create(['role_name' => 'operator', 'description' => 'Operator']);
    $this->delete(route('roles.destroy', $role))->assertRedirect(route('roles.index'));
    $this->post(route('roles.store'), [
        'role_name' => 'operator',
        'description' => 'Operator baru',
    ])->assertRedirect(route('roles.index'));
    $newRole = Role::where('role_name', 'operator')->firstOrFail();

    // Pengguna: username dan email bisa dipakai ulang setelah soft delete
    $user = User::factory()->create([
        'role_id' => $newRole->id,
        'username' => 'operator-ulang',
        'email' => 'operator-ulang@example.test',
    ]);
    $this->delete(route('users.destroy', $user))->assertRedirect(route('users.index'));

    $this->post(route('users.store'), [
        'fullname' => 'Operator Baru',
        'username' => 'operator-ulang',
        'email' => 'operator-ulang@example.test',
        'password' => 'rahasia123',
        'password_confirmation' => 'rahasia123',
        'role_id' => $newRole->id,
    ])->assertRedirect(route('users.index'));
    expect(User::where('email', 'operator-ulang@example.test')->exists())->toBeTrue();
});

test('menghapus item atau paket menghapus berkas gambarnya bila tidak dipakai data lain', function () {
    $this->actingAs($this->admin);
    $cleanup = [];

    try {
        $this->post(route('items.store'), [
            'name' => 'Item Gambar Hapus',
            'price' => 100000,
            'category_id' => $this->category->id,
            'item_type' => 'pakaian',
            'is_active' => '1',
            'img' => UploadedFile::fake()->image('foto.jpg', 800, 600),
        ])->assertRedirect(route('items.index'));

        $item = Item::where('name', 'Item Gambar Hapus')->firstOrFail();
        $imageName = $item->img;
        $cleanup[] = $imageName;

        $itemFiles = [
            public_path(ItemImage::DIRECTORY.'/'.$imageName),
            public_path(ItemImage::DIRECTORY.'/'.ItemImage::optimizedFilename($imageName)),
            public_path(ItemImage::DIRECTORY.'/'.basename($imageName.'.'.ItemImage::RESPONSIVE_DIMENSION.'.optimized.webp')),
            public_path(ItemImage::DIRECTORY.'/'.basename($imageName.'.'.ItemImage::THUMBNAIL_DIMENSION.'.optimized.webp')),
        ];

        foreach ($itemFiles as $file) {
            expect(is_file($file))->toBeTrue();
        }

        $this->delete(route('items.destroy', $item))->assertRedirect(route('items.index'));

        foreach ($itemFiles as $file) {
            expect(is_file($file))->toBeFalse();
        }

        $this->post(route('bundles.store'), [
            'bundle_code' => 'PAKET_GAMBAR_HAPUS',
            'bundle_name' => 'Paket Gambar Hapus',
            'price' => 150000,
            'is_active' => '1',
            'bundle_items' => [$this->item->id],
            'image' => UploadedFile::fake()->image('paket.jpg', 800, 600),
        ])->assertRedirect(route('bundles.index'));

        $bundle = Bundle::where('bundle_code', 'PAKET_GAMBAR_HAPUS')->firstOrFail();
        $bundleImage = $bundle->image_path;
        $cleanup[] = $bundleImage;

        expect(is_file(public_path(ItemImage::DIRECTORY.'/'.$bundleImage)))->toBeTrue()
            ->and(is_file(public_path(ItemImage::DIRECTORY.'/'.ItemImage::optimizedFilename($bundleImage))))->toBeTrue();

        $this->delete(route('bundles.destroy', $bundle))->assertRedirect(route('bundles.index'));

        expect(is_file(public_path(ItemImage::DIRECTORY.'/'.$bundleImage)))->toBeFalse()
            ->and(is_file(public_path(ItemImage::DIRECTORY.'/'.ItemImage::optimizedFilename($bundleImage))))->toBeFalse();
    } finally {
        foreach (array_filter($cleanup) as $name) {
            ItemImage::delete($name);
        }
    }
});

test('menghapus paket tidak menghapus gambar yang masih dipakai item lain', function () {
    $this->actingAs($this->admin);

    $sharedName = 'qa-shared-'.uniqid().'.jpg';
    $sharedPath = public_path(ItemImage::DIRECTORY.'/'.$sharedName);
    file_put_contents($sharedPath, 'placeholder');

    $bundle = Bundle::create([
        'bundle_code' => 'PAKET_GAMBAR_BERSAMA',
        'bundle_name' => 'Paket Gambar Bersama',
        'price' => 100000,
        'is_active' => true,
        'image_path' => $sharedName,
    ]);

    $item = Item::create([
        'name' => 'Item Gambar Bersama',
        'category_id' => $this->category->id,
        'price' => 50000,
        'item_type' => 'pakaian',
        'is_active' => true,
        'img' => $sharedName,
    ]);

    try {
        $this->delete(route('bundles.destroy', $bundle))->assertRedirect(route('bundles.index'));
        expect(is_file($sharedPath))->toBeTrue();
    } finally {
        @unlink($sharedPath);
        $item->forceFill(['img' => null])->saveQuietly();
    }
});

test('jejak audit admin tetap tercatat saat level log default warning', function () {
    $path = storage_path('logs/audit-test-'.bin2hex(random_bytes(4)).'.log');

    config([
        'logging.channels.audit.path' => $path,
        'logging.channels.single.level' => 'warning',
    ]);

    $this->actingAs($this->admin);

    try {
        $this->post(route('categories.store'), [
            'cat_name' => 'Kategori Audit Log',
            'slug' => 'kategori-audit-log',
            'is_active' => '1',
        ])->assertRedirect(route('categories.index'));

        expect(is_file($path))->toBeTrue()
            ->and(file_get_contents($path))->toContain('admin.audit.mutation');
    } finally {
        @unlink($path);
    }
});

test('role yang hanya dipakai pengguna terhapus tetap tidak dapat dihapus', function () {
    $this->actingAs($this->admin);

    $role = Role::create(['role_name' => 'staff-terhapus', 'description' => 'Staf']);
    $user = User::factory()->create([
        'role_id' => $role->id,
        'email' => 'staff-terhapus@example.test',
    ]);
    $user->delete();

    $this->delete(route('roles.destroy', $role))
        ->assertRedirect(route('roles.index'))
        ->assertSessionHas('error');

    expect(Role::find($role->id))->not->toBeNull();
});

test('halaman indeks katalog admin mengunci zoom out mobile dengan tetap mempertahankan tabel', function () {
    $this->actingAs($this->admin);

    $viewport = 'width=device-width, initial-scale=1.0, minimum-scale=1.0, maximum-scale=1.0, user-scalable=no';

    foreach (['categories.index', 'item-types.index', 'items.index', 'bundles.index'] as $routeName) {
        $html = (string) $this->get(route($routeName))->assertOk()->getContent();

        expect($html)
            ->toContain('<html lang="id" class="admin-lock-zoom">')
            ->toContain('<meta name="viewport" content="'.$viewport.'">')
            ->toContain('table-responsive');
    }

    $css = (string) file_get_contents(public_path('assets/admin/css/admin-responsive.css'));
    expect($css)
        ->toContain('html:root.admin-lock-zoom')
        ->toContain('touch-action: pan-x pan-y');

    expect((string) file_get_contents(public_path('assets/admin/css/admin.head.min.css')))
        ->toContain('admin-lock-zoom');

    $js = (string) file_get_contents(public_path('assets/admin/js/admin-ui.js'));
    expect($js)
        ->toContain('admin-lock-zoom')
        ->toContain('gesturestart')
        ->toContain('touchstart')
        ->toContain('touchmove')
        ->toContain('dblclick')
        ->toContain('ctrlKey');
});

test('kunci zoom tetap terpasang setelah tambah, ubah, dan hapus data katalog', function () {
    $this->actingAs($this->admin);

    $assertLockedIndex = function ($response): void {
        $response->assertOk()
            ->assertSee('<html lang="id" class="admin-lock-zoom">', false)
            ->assertSee('user-scalable=no', false)
            ->assertSee('minimum-scale=1.0', false)
            ->assertSee('table-responsive', false);
    };

    // Kategori: tambah, ubah, hapus
    $assertLockedIndex($this->followingRedirects()->post(route('categories.store'), [
        'cat_name' => 'Kategori Kunci Zoom',
        'slug' => 'kategori-kunci-zoom',
        'show_in_navbar' => '1',
        'is_active' => '1',
    ]));
    $category = Category::where('slug', 'kategori-kunci-zoom')->firstOrFail();
    $assertLockedIndex($this->followingRedirects()->put(route('categories.update', $category), [
        'cat_name' => 'Kategori Kunci Zoom Ubah',
        'slug' => 'kategori-kunci-zoom',
        'show_in_navbar' => '0',
        'is_active' => '1',
    ]));
    $assertLockedIndex($this->followingRedirects()->delete(route('categories.destroy', $category)));

    // Jenis: tambah, hapus
    $assertLockedIndex($this->followingRedirects()->post(route('item-types.store'), [
        'name' => 'Jenis Kunci Zoom',
        'slug' => 'jenis-kunci-zoom',
        'is_active' => '1',
    ]));
    $type = ItemType::where('slug', 'jenis-kunci-zoom')->firstOrFail();
    $assertLockedIndex($this->followingRedirects()->delete(route('item-types.destroy', $type)));

    // Item: tambah, ubah, hapus
    $itemPayload = [
        'name' => 'Item Kunci Zoom',
        'price' => 100000,
        'category_id' => $this->category->id,
        'item_type' => 'pakaian',
        'is_active' => '1',
    ];
    $assertLockedIndex($this->followingRedirects()->post(route('items.store'), $itemPayload));
    $item = Item::where('name', 'Item Kunci Zoom')->firstOrFail();
    $itemPayload['name'] = 'Item Kunci Zoom Ubah';
    $assertLockedIndex($this->followingRedirects()->put(route('items.update', $item), $itemPayload));
    $assertLockedIndex($this->followingRedirects()->delete(route('items.destroy', $item)));

    // Paket: tambah, hapus
    $assertLockedIndex($this->followingRedirects()->post(route('bundles.store'), [
        'bundle_code' => 'PAKET_KUNCI_ZOOM',
        'bundle_name' => 'Paket Kunci Zoom',
        'price' => 150000,
        'is_active' => '1',
        'bundle_items' => [$this->item->id],
    ]));
    $bundle = Bundle::where('bundle_code', 'PAKET_KUNCI_ZOOM')->firstOrFail();
    $assertLockedIndex($this->followingRedirects()->delete(route('bundles.destroy', $bundle)));
});

test('deskripsi item dan paket mempertahankan baris baru dan ditampilkan sebagai pre-line', function () {
    $this->actingAs($this->admin);

    $this->post(route('items.store'), [
        'name' => 'Item Multi Baris',
        'description' => "Baris pertama\r\nBaris kedua\n\n\nBaris ketiga",
        'price' => 100000,
        'category_id' => $this->category->id,
        'item_type' => 'pakaian',
        'is_active' => '1',
    ])->assertRedirect(route('items.index'));

    $item = Item::where('name', 'Item Multi Baris')->firstOrFail();
    expect($item->description)->toBe("Baris pertama\nBaris kedua\n\nBaris ketiga");

    $this->get(route('catalog.item', $item))
        ->assertOk()
        ->assertSee('qs-desc-multiline')
        ->assertSee("Baris pertama\nBaris kedua", false);

    $this->post(route('bundles.store'), [
        'bundle_code' => 'PAKET_MULTI_BARIS',
        'bundle_name' => 'Paket Multi Baris',
        'description' => "Baris A\r\nBaris B",
        'price' => 150000,
        'is_active' => '1',
        'bundle_items' => [$this->item->id],
    ])->assertRedirect(route('bundles.index'));

    $bundle = Bundle::where('bundle_code', 'PAKET_MULTI_BARIS')->firstOrFail();
    expect($bundle->description)->toBe("Baris A\nBaris B");

    $this->get(route('catalog.bundle', $bundle))
        ->assertOk()
        ->assertSee('qs-desc-multiline')
        ->assertSee("Baris A\nBaris B", false);
});

test('locale aplikasi indonesia dan pesan validasi memakai bahasa indonesia', function () {
    expect(app()->getLocale())->toBe('id');

    $this->actingAs($this->admin);
    $this->from(route('categories.create'))
        ->post(route('categories.store'), ['cat_name' => '', 'slug' => ''])
        ->assertSessionHasErrors('cat_name');

    expect((string) session('errors')->first('cat_name'))->toContain('wajib diisi');

    auth()->logout();

    $this->from('/admin/login')
        ->post('/admin/login', ['email' => 'tidak-ada@example.test', 'password' => 'salah'])
        ->assertSessionHasErrors('email');

    expect((string) session('errors')->first('email'))->toBe(__('auth.failed'));
});

test('pengguna wajib memiliki email dan password memenuhi aturan default', function () {
    $this->actingAs($this->admin);
    $role = Role::firstOrCreate(['role_name' => 'staff'], ['description' => 'Staf']);

    $payload = [
        'fullname' => 'Tanpa Email',
        'username' => 'tanpa-email',
        'email' => '',
        'password' => 'rahasia123',
        'password_confirmation' => 'rahasia123',
        'role_id' => $role->id,
    ];

    $this->post(route('users.store'), $payload)->assertSessionHasErrors('email');

    $payload['email'] = 'dengan-email@example.test';
    $payload['password'] = 'pendek';
    $payload['password_confirmation'] = 'pendek';
    $this->post(route('users.store'), $payload)->assertSessionHasErrors('password');
    expect(User::where('username', 'tanpa-email')->exists())->toBeFalse();

    $payload['password'] = 'rahasia123';
    $payload['password_confirmation'] = 'rahasia123';
    $this->post(route('users.store'), $payload)->assertRedirect(route('users.index'));
    expect(User::where('email', 'dengan-email@example.test')->exists())->toBeTrue();
});

test('update pengaturan parsial tidak mengosongkan pengaturan lain', function () {
    $this->actingAs($this->admin);

    $originalNumber = Setting::get('whatsapp_number');
    expect($originalNumber)->not->toBeNull();

    $this->put(route('settings.update'), ['site_name' => 'Nama Baru Parsial'])
        ->assertRedirect(route('settings.edit'));

    expect(Setting::get('site_name'))->toBe('Nama Baru Parsial')
        ->and(Setting::get('whatsapp_number'))->toBe($originalNumber);
});

test('pencarian memperlakukan karakter wildcard sebagai teks biasa', function () {
    $this->actingAs($this->admin);

    Category::create(['cat_name' => 'Promo 100% Spesial', 'slug' => 'promo-100-persen', 'is_active' => true]);
    Category::create(['cat_name' => 'Promo 1000 Spesial', 'slug' => 'promo-1000', 'is_active' => true]);
    Category::create(['cat_name' => 'Kode A_B Spesial', 'slug' => 'kode-a-b', 'is_active' => true]);
    Category::create(['cat_name' => 'Kode AXB Spesial', 'slug' => 'kode-axb', 'is_active' => true]);
    Category::create(['cat_name' => 'Tanda ! Spesial', 'slug' => 'tanda-seru', 'is_active' => true]);

    $this->get(route('categories.index', ['search' => '100%']))
        ->assertOk()
        ->assertSee('Promo 100% Spesial')
        ->assertDontSee('Promo 1000 Spesial');

    $this->get(route('categories.index', ['search' => 'A_B']))
        ->assertOk()
        ->assertSee('Kode A_B Spesial')
        ->assertDontSee('Kode AXB Spesial');

    $this->get(route('categories.index', ['search' => '!']))
        ->assertOk()
        ->assertSee('Tanda ! Spesial')
        ->assertDontSee('Promo 100% Spesial');

    $itemPercent = Item::create([
        'name' => 'Item Diskon 100% Spesial',
        'category_id' => $this->category->id,
        'price' => 10000,
        'item_type' => 'pakaian',
        'is_active' => true,
    ]);
    $itemThousand = Item::create([
        'name' => 'Item Diskon 1000 Spesial',
        'category_id' => $this->category->id,
        'price' => 10000,
        'item_type' => 'pakaian',
        'is_active' => true,
    ]);

    $this->get(route('catalog', ['q' => '100%']))
        ->assertOk()
        ->assertSee($itemPercent->name)
        ->assertDontSee($itemThousand->name);

    $this->get(route('catalog', ['q' => 'A_B']))
        ->assertOk()
        ->assertDontSee('Item Diskon 100% Spesial');
});

test('aturan hsts di htaccess hanya aktif untuk koneksi https', function () {
    $htaccess = (string) file_get_contents(public_path('.htaccess'));

    expect($htaccess)->toMatch('/Header always set Strict-Transport-Security "max-age=31536000; includeSubDomains" env=HTTPS/');
});

test('jenis item nonaktif ditolak untuk item baru tetapi boleh dipertahankan saat edit', function () {
    $this->actingAs($this->admin);

    $type = ItemType::create([
        'name' => 'Jenis Nonaktif Uji',
        'slug' => 'jenis-nonaktif-uji',
        'is_active' => false,
    ]);

    $this->post(route('items.store'), [
        'name' => 'Item Jenis Nonaktif Baru',
        'price' => 100000,
        'category_id' => $this->category->id,
        'item_type' => $type->slug,
        'is_active' => '1',
    ])->assertSessionHasErrors('item_type');

    expect(Item::where('name', 'Item Jenis Nonaktif Baru')->exists())->toBeFalse();

    $existing = Item::create([
        'name' => 'Item Lama Jenis Nonaktif',
        'category_id' => $this->category->id,
        'item_type' => $type->slug,
        'price' => 100000,
        'is_active' => true,
    ]);

    $this->put(route('items.update', $existing), [
        'name' => 'Item Lama Jenis Nonaktif Update',
        'price' => 120000,
        'category_id' => $this->category->id,
        'item_type' => $type->slug,
        'is_active' => '1',
    ])->assertRedirect(route('items.index'));

    expect($existing->fresh()->name)->toBe('Item Lama Jenis Nonaktif Update');
});
