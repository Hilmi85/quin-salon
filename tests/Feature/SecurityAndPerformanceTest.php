<?php

use App\Models\Bundle;
use App\Models\BundleItem;
use App\Models\Category;
use App\Models\Item;
use App\Models\User;
use App\Support\ItemImage;
use App\Support\PublicRedirect;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Http\UploadedFile;

beforeEach(function () {
    $this->seed(DatabaseSeeder::class);

    $this->admin = User::where('email', 'admin@quinsalon.com')->firstOrFail();
    $this->category = Category::where('slug', 'baju-adat')->firstOrFail();
    $this->item = Item::where('name', 'Kebaya Jawa Putri')->firstOrFail();
});

test('redirect prefix public selalu mengarah ke path lokal satu garis miring', function () {
    expect(PublicRedirect::location('/public//evil.com'))->toBe('/evil.com')
        ->and(PublicRedirect::location('/public/\\evil.com'))->toBe('/evil.com')
        ->and(PublicRedirect::location('/public///contoh.test/path'))->toBe('/contoh.test/path')
        ->and(PublicRedirect::location('/public/index.php//evil.com'))->toBe('/evil.com')
        ->and(PublicRedirect::location('/public/katalog?q=adat'))->toBe('/katalog?q=adat')
        ->and(PublicRedirect::location('/public?q=1'))->toBe('/?q=1')
        ->and(PublicRedirect::location('/public'))->toBe('/')
        ->and(PublicRedirect::location('/katalog'))->toBeNull()
        ->and(PublicRedirect::location('/public/katalog?x=%0d%0aSet-Cookie:a'))->not->toContain("\r")
        ->and(PublicRedirect::location('/public/katalog?x=%0d%0aSet-Cookie:a'))->not->toContain("\n")
        ->and(PublicRedirect::location('/public//evil.com'))->not->toStartWith('//');
});

test('aturan htaccess unggahan mematikan eksekusi skrip', function () {
    $htaccess = (string) file_get_contents(public_path('img_item_upload/.htaccess'));

    expect($htaccess)
        ->toContain('php_flag engine off')
        ->toContain('RemoveHandler')
        ->toContain('RemoveType')
        ->toContain('Require all denied')
        ->toContain('Options -Indexes');
});

test('header keamanan pada htaccess selaras dengan middleware', function () {
    $htaccess = (string) file_get_contents(public_path('.htaccess'));

    expect($htaccess)
        ->toContain('Header always set X-Frame-Options "DENY"')
        ->toContain('browsing-topics=()')
        ->toContain('display-capture=()')
        ->toContain('Header always set Cross-Origin-Opener-Policy "same-origin"')
        ->toContain('Header always set Cross-Origin-Resource-Policy "same-origin"')
        ->toContain('Header always set X-Permitted-Cross-Domain-Policies "none"');
});

test('cache status gambar lokal dibersihkan setelah berkas dihapus', function () {
    $name = 'qa-cache-'.uniqid().'.jpg';
    $path = public_path(ItemImage::DIRECTORY.'/'.$name);
    file_put_contents($path, 'placeholder');

    try {
        expect(ItemImage::url($name))->toContain($name);
        expect(ItemImage::dimensions($name))->toBeArray();

        ItemImage::delete($name);

        expect(is_file($path))->toBeFalse()
            ->and(ItemImage::url($name))->toContain(ItemImage::DEFAULT_FILENAME);
    } finally {
        ItemImage::delete($name);
    }
});

test('mengganti gambar tidak menghapus berkas yang masih dipakai data lain', function () {
    $this->actingAs($this->admin);

    $sharedName = 'qa-shared-update-'.uniqid().'.jpg';
    $sharedPath = public_path(ItemImage::DIRECTORY.'/'.$sharedName);
    file_put_contents($sharedPath, 'placeholder');

    $createdImages = [];
    $item = null;
    $bundle = null;

    try {
        $item = Item::create([
            'name' => 'Item Gambar Bersama Update',
            'category_id' => $this->category->id,
            'price' => 50000,
            'item_type' => 'pakaian',
            'is_active' => true,
            'img' => $sharedName,
        ]);

        $bundle = Bundle::create([
            'bundle_code' => 'QA_SHARED_UPDATE',
            'bundle_name' => 'Paket Gambar Bersama Update',
            'price' => 100000,
            'is_active' => true,
            'image_path' => $sharedName,
        ]);

        BundleItem::create([
            'bundle_id' => $bundle->id,
            'item_id' => $this->item->id,
            'quantity' => 1,
        ]);

        // Ganti gambar item: berkas lama masih dipakai paket, jadi harus dipertahankan.
        $this->put(route('items.update', $item), [
            'name' => $item->name,
            'price' => 50000,
            'category_id' => $this->category->id,
            'item_type' => 'pakaian',
            'is_active' => '1',
            'img' => UploadedFile::fake()->image('item-baru.jpg', 400, 300),
        ])->assertRedirect(route('items.index'));

        $item->refresh();
        $createdImages[] = $item->img;

        expect($item->img)->not->toBe($sharedName)
            ->and(is_file($sharedPath))->toBeTrue();

        // Ganti gambar paket: kini tidak ada data lain yang memakai berkas lama.
        $this->put(route('bundles.update', $bundle), [
            'bundle_code' => $bundle->bundle_code,
            'bundle_name' => $bundle->bundle_name,
            'price' => 100000,
            'is_active' => '1',
            'bundle_items' => [$this->item->id],
            'image' => UploadedFile::fake()->image('paket-baru.jpg', 400, 300),
        ])->assertRedirect(route('bundles.index'));

        $bundle->refresh();
        $createdImages[] = $bundle->image_path;

        expect($bundle->image_path)->not->toBe($sharedName)
            ->and(is_file($sharedPath))->toBeFalse();
    } finally {
        foreach (array_filter($createdImages) as $name) {
            ItemImage::delete($name);
        }

        ItemImage::delete($sharedName);
    }
});

test('sesi memakai enkripsi dan atribut cookie aman secara default', function () {
    expect(config('session.encrypt'))->toBeTrue()
        ->and(config('session.http_only'))->toBeTrue()
        ->and(config('session.same_site'))->toBe('lax')
        ->and(config('session.expire_on_close'))->toBeTrue();
});

test('klik pesan dibatasi per item dan per IP', function () {
    \Illuminate\Support\Facades\RateLimiter::clear('inquiry-click|127.0.0.1|'.$this->item->id);

    for ($i = 1; $i <= 12; $i++) {
        $this->post(route('catalog.item.inquiry-click', $this->item))->assertNoContent();
    }

    $this->post(route('catalog.item.inquiry-click', $this->item))->assertStatus(429);

    // Item lain tetap memiliki kuota sendiri.
    $other = Item::where('id', '!=', $this->item->id)->where('is_active', true)->firstOrFail();
    $this->post(route('catalog.item.inquiry-click', $other))->assertNoContent();

    \Illuminate\Support\Facades\RateLimiter::clear('inquiry-click|127.0.0.1|'.$this->item->id);
    \Illuminate\Support\Facades\RateLimiter::clear('inquiry-click|127.0.0.1|'.$other->id);
    \Illuminate\Support\Facades\RateLimiter::clear('inquiry-click|127.0.0.1');
});

test('halaman paket publik tidak melakukan query komponen berulang per paket', function () {
    for ($i = 1; $i <= 4; $i++) {
        $bundle = Bundle::create([
            'bundle_code' => 'QA_PAKET_'.$i,
            'bundle_name' => 'Paket QA '.$i,
            'price' => 100000 + $i,
            'is_active' => true,
        ]);

        BundleItem::create([
            'bundle_id' => $bundle->id,
            'item_id' => $this->item->id,
            'quantity' => 1,
        ]);
    }

    $queries = [];
    DB::listen(function ($query) use (&$queries): void {
        $queries[] = $query->sql;
    });

    $this->get(route('catalog.bundles'))->assertOk();

    $perBundleQueries = collect($queries)
        ->filter(fn (string $sql) => str_contains($sql, 'from "bundle_items"')
            && str_contains($sql, '"bundle_id" = ?'))
        ->count();

    expect($perBundleQueries)->toBe(0);
});
