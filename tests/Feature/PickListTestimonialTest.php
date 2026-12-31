<?php

use App\Models\Bundle;
use App\Models\Item;
use App\Models\Setting;
use App\Models\Testimonial;
use App\Models\User;
use App\Support\ItemImage;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Carbon;

beforeEach(function () {
    $this->seed(DatabaseSeeder::class);

    $this->item = Item::where('name', 'Kebaya Jawa Putri')->firstOrFail();
    $this->bundle = Bundle::where('bundle_code', 'PAKET_PENGANTIN_JAWA')->firstOrFail();
});

test('public catalog pages provide WhatsApp pick list controls and assets', function () {
    $homeHtml = $this->get(route('home'))->assertOk()->getContent();

    expect($homeHtml)
        ->toContain('data-pick-root')
        ->toContain('data-pick-wa="6289662103060"')
        ->toContain('data-pick-storage="quin_pick_list_v1"')
        ->toContain('data-pick-id="item-' . $this->item->id . '"')
        ->toContain('data-pick-name="Kebaya Jawa Putri"')
        ->toContain('data-pick-type="bundle"')
        ->toContain('data-pick-id="bundle-' . $this->bundle->id . '"')
        ->toContain('Kirim ke WhatsApp')
        ->toContain('Tambah ke daftar');

    $pickStart = strpos($homeHtml, 'id="qsPick"');
    $lightboxStart = strpos($homeHtml, 'id="qsLightbox"');

    expect($pickStart)->not->toBeFalse()
        ->and($lightboxStart)->not->toBeFalse();

    $pickMarkup = substr($homeHtml, $pickStart, $lightboxStart - $pickStart);

    expect($pickMarkup)
        ->not->toContain('style=')
        ->not->toContain('onclick=')
        ->not->toContain('<script');

    $this->get(route('catalog'))->assertOk()
        ->assertSee('data-pick-id="item-' . $this->item->id . '"', false);
    $this->get(route('catalog.bundles'))->assertOk()
        ->assertSee('data-pick-id="bundle-' . $this->bundle->id . '"', false);
    $this->get(route('catalog.item', $this->item))->assertOk()
        ->assertSee('qs-detail-pick', false)
        ->assertSee('data-pick-id="item-' . $this->item->id . '"', false);
    $this->get(route('catalog.bundle', $this->bundle))->assertOk()
        ->assertSee('data-pick-id="bundle-' . $this->bundle->id . '"', false);
    $this->get(route('catalog.skincare'))->assertOk()
        ->assertSee('data-pick-add', false);
    $this->get(route('catalog.treatments'))->assertOk()
        ->assertSee('data-pick-add', false);

    $mainJs = (string) file_get_contents(public_path('assets/customer/js/main.js'));
    $builtJs = (string) file_get_contents(public_path('assets/customer/js/main.min.js'));
    $roseCss = (string) file_get_contents(public_path('assets/customer/css/customer-rose-theme.css'));
    $iconsCss = (string) file_get_contents(public_path('assets/customer/css/customer-icons.css'));

    expect($mainJs)
        ->toContain('quin_pick_list_v1')
        ->toContain('data-pick-add')
        ->toContain('https://wa.me/')
        ->toContain('data-gallery-open')
        ->toContain('initTestimonialMarquee')
        ->toContain('--qs-testimonial-marquee-duration')
        ->not->toContain('if (motionQuery.matches) return;');
    expect($builtJs)
        ->toContain('quin_pick_list_v1')
        ->toContain('data-pick-add')
        ->toContain('data-gallery-open')
        ->toContain('data-testimonial-marquee')
        ->toContain('--qs-testimonial-marquee-duration');
    expect($roseCss)
        ->toContain('.qs-pick-panel')
        ->toContain('.qs-testimonial-grid')
        ->toContain('.qs-testimonial-marquee')
        ->toContain('@keyframes qs-testimonial-marquee')
        ->toContain('container-type: inline-size')
        ->toContain('.qs-lightbox');

    foreach (['plus', 'minus', 'trash', 'star', 'quote-left', 'xmark', 'check', 'bag-shopping'] as $icon) {
        expect($iconsCss)->toContain('.fa-' . $icon . '::before');
    }
});

test('pick list renders without a WhatsApp link when the admin number is empty', function () {
    Setting::set('whatsapp_number', null);

    $html = $this->get(route('home'))->assertOk()->getContent();

    expect($html)
        ->toContain('data-pick-wa=""')
        ->not->toContain('wa.me/');
});

test('home page shows active testimonials with gallery triggers and hides inactive ones', function () {
    Testimonial::create([
        'name' => 'Tersembunyi QA',
        'event_label' => 'Acara Rahasia',
        'quote' => 'Tidak boleh tampil di publik.',
        'rating' => 5,
        'sort_order' => 0,
        'is_active' => false,
    ]);

    Testimonial::create([
        'name' => 'Tampil QA',
        'event_label' => 'Akad Nikah',
        'quote' => 'Pelayanan ramah dan hasil riasan memuaskan.',
        'rating' => 4,
        'sort_order' => 2,
        'is_active' => true,
    ]);

    $this->get(route('home'))
        ->assertOk()
        ->assertSee('Testimoni & galeri pelanggan')
        ->assertSee('Rina')
        ->assertSee('Pernikahan Adat Jawa')
        ->assertSee('Tampil QA')
        ->assertSee('Akad Nikah')
        ->assertSee('Pelayanan ramah dan hasil riasan memuaskan.')
        ->assertDontSee('Tersembunyi QA')
        ->assertDontSee('Tidak boleh tampil di publik.')
        ->assertSee('data-gallery-open', false)
        ->assertSee('data-gallery-name="Rina"', false)
        ->assertSee('data-gallery-date=', false)
        ->assertSee('class="qs-testimonial-date"', false)
        ->assertSee('data-testimonial-marquee', false)
        ->assertSee('data-testimonial-track', false)
        ->assertSee('data-testimonial-clone aria-hidden="true"', false)
        ->assertSee('tabindex="-1"', false)
        ->assertDontSee('class="qs-testimonial-grid"', false)
        ->assertSee('data-lightbox', false)
        ->assertDontSee('Lihat semua testimoni')
        ->assertSee(route('home') . '#home-testimoni-title', false);
});

test('testimonials page is removed and active testimonials only render on the home page', function () {
    Testimonial::create([
        'name' => 'Hanya Teks QA',
        'event_label' => 'Lamaran',
        'quote' => 'Tanpa foto tetapi tetap tampil.',
        'rating' => 5,
        'sort_order' => 3,
        'is_active' => true,
    ]);

    Testimonial::create([
        'name' => 'Nonaktif QA',
        'event_label' => 'Wisuda',
        'quote' => 'Disembunyikan dari halaman testimoni.',
        'rating' => 5,
        'sort_order' => 4,
        'is_active' => false,
    ]);

    $this->get('/testimoni')
        ->assertStatus(301)
        ->assertRedirect(url('/') . '/#home-testimoni-title');

    $this->get(route('home'))
        ->assertOk()
        ->assertSee('Hanya Teks QA')
        ->assertSee('Tanpa foto tetapi tetap tampil.')
        ->assertSee('is-text-only', false)
        ->assertSee('Rina')
        ->assertSee('data-gallery-open', false)
        ->assertSee('data-testimonial-marquee', false)
        ->assertSee('data-lightbox', false)
        ->assertSee('data-testimonial-form', false)
        ->assertSee(route('testimonials.submit'), false)
        ->assertDontSee('Nonaktif QA')
        ->assertDontSee('Disembunyikan dari halaman testimoni.');

    $this->get(route('sitemap'))
        ->assertOk()
        ->assertDontSee('<loc>' . url('/testimoni') . '</loc>', false);
});

test('home page places the testimonial section below the three-step flow and keeps the form visible when empty', function () {
    $html = $this->get(route('home'))->assertOk()->getContent();

    $flowPosition = strpos($html, 'Tiga langkah, langsung terhubung ke admin.');
    $testimonialPosition = strpos($html, 'Testimoni &amp; galeri pelanggan');

    expect($flowPosition)->not->toBeFalse()
        ->and($testimonialPosition)->not->toBeFalse()
        ->and($testimonialPosition)->toBeGreaterThan($flowPosition)
        ->and($html)
            ->toContain('data-testimonial-form')
            ->toContain('Langsung tampil di kartu bergerak beranda')
            ->toContain('action="' . route('testimonials.submit') . '"')
            ->toContain('enctype="multipart/form-data"')
            ->toContain('name="website"')
            ->toContain('name="quote"')
            ->toContain('name="rating"')
            ->toContain('name="image"')
            ->toContain('Kirim testimoni');

    Testimonial::query()->update(['is_active' => false]);

    $emptyHtml = $this->get(route('home'))->assertOk()->getContent();

    expect($emptyHtml)
        ->toContain('Belum ada testimoni yang tampil.')
        ->toContain('data-testimonial-form')
        ->not->toContain('data-testimonial-marquee');

    $mainJs = (string) file_get_contents(public_path('assets/customer/js/main.js'));
    $builtJs = (string) file_get_contents(public_path('assets/customer/js/main.min.js'));
    $roseCss = (string) file_get_contents(public_path('assets/customer/css/customer-rose-theme.css'));

    expect($mainJs)
        ->toContain('initTestimonialForm')
        ->toContain('data-testimonial-preview')
        ->and($builtJs)
        ->toContain('data-testimonial-form')
        ->toContain('data-testimonial-count')
        ->and($roseCss)
        ->toContain('.qs-testimonial-form-card')
        ->toContain('.qs-rating-option')
        ->toContain('.qs-testimonial-hp')
        ->toContain('flex-basis: calc((100cqw - 3rem) / 4)')
        ->toContain('grid-template-columns: repeat(4, minmax(0, 1fr))')
        ->toContain('width: 25%')
        ->toContain('aspect-ratio: 1 / 1')
        ->toContain('aspect-ratio: 3 / 2')
        ->and($html)
        ->toContain('sizes="(max-width: 575.98px) 46vw, (max-width: 767.98px) 31vw, (max-width: 991.98px) 29vw, 23vw"');
});

test('customer can submit a testimonial with a photo and it appears immediately in the home marquee', function () {
    $admin = User::where('email', 'admin@quinsalon.com')->firstOrFail();
    $cleanup = [];

    try {
        $this->from(route('home'))
            ->post(route('testimonials.submit'), [
                'name' => '  Sari   Pelanggan  ',
                'event_label' => '  Akad   Nikah ',
                'quote' => "  Riasan rapi dan tahan lama.\nTerima kasih Quin Salon!  ",
                'rating' => 5,
                'image' => UploadedFile::fake()->image('testimoni-publik.jpg', 800, 600),
            ])
            ->assertRedirect(route('home') . '#home-testimoni-title')
            ->assertSessionHas('testimonial_success');

        $testimonial = Testimonial::where('name', 'Sari Pelanggan')->firstOrFail();
        $cleanup[] = $testimonial->image_path;

        expect($testimonial->is_active)->toBeTrue()
            ->and($testimonial->event_label)->toBe('Akad Nikah')
            ->and($testimonial->quote)->toBe("Riasan rapi dan tahan lama.\nTerima kasih Quin Salon!")
            ->and($testimonial->rating)->toBe(5)
            ->and($testimonial->image_path)->not->toBeNull()
            ->and($testimonial->sort_order)->toBe(0);

        $homeHtml = $this->get(route('home'))->assertOk()->getContent();

        expect($homeHtml)
            ->toContain('Sari Pelanggan')
            ->toContain('Akad Nikah')
            ->toContain('Riasan rapi dan tahan lama.')
            ->toContain('data-testimonial-marquee')
            ->toContain('Terima kasih!')
            ->and(strpos($homeHtml, 'Sari Pelanggan'))->toBeLessThan(strpos($homeHtml, 'Rina'));

        $this->actingAs($admin)
            ->put(route('testimonials.update', $testimonial), [
                'name' => 'Sari Pelanggan',
                'event_label' => 'Akad Nikah',
                'quote' => "Riasan rapi dan tahan lama.\nTerima kasih Quin Salon!",
                'rating' => 5,
                'sort_order' => $testimonial->sort_order,
                'is_active' => '0',
            ])
            ->assertRedirect(route('testimonials.index'));

        $testimonial->refresh();

        expect($testimonial->is_active)->toBeFalse()
            ->and($testimonial->image_path)->not->toBeNull();

        $this->get(route('home'))->assertOk()
            ->assertDontSee('Sari Pelanggan');
    } finally {
        foreach (array_filter($cleanup) as $name) {
            ItemImage::delete($name);
        }
    }
});

test('testimonial seeder provides active gallery cards for the home page', function () {
    $seeded = Testimonial::query()
        ->whereIn('name', ['Rina', 'Dewi', 'Siti', 'Nurul', 'Lestari', 'Ayu'])
        ->where('is_active', true)
        ->get();

    expect($seeded)->toHaveCount(6);

    foreach ($seeded as $testimonial) {
        expect($testimonial->image_path)->not->toBeNull()
            ->and(is_file(public_path(ItemImage::DIRECTORY . '/' . $testimonial->image_path)))->toBeTrue();
    }

    $this->get(route('home'))
        ->assertOk()
        ->assertSee('Rina')
        ->assertSee('data-testimonial-marquee', false);
});

test('testimonial cards display the submission date and time in WIB', function () {
    $this->travelTo(Carbon::parse('2026-12-31 22:56:00', 'Asia/Jakarta'));

    Testimonial::query()->update(['is_active' => false]);

    Testimonial::create([
        'name' => 'Waktu QA',
        'event_label' => 'Akad Nikah',
        'quote' => 'Testimoni dengan waktu kirim.',
        'rating' => 5,
        'sort_order' => 0,
        'is_active' => true,
    ]);

    $this->get(route('home'))
        ->assertOk()
        ->assertSee('Waktu QA')
        ->assertSee('31 Des 2026, 22.56 WIB')
        ->assertSee('datetime="2026-12-31T22:56:00+07:00"', false)
        ->assertSee('class="qs-testimonial-date"', false);

    $admin = User::where('email', 'admin@quinsalon.com')->firstOrFail();

    $this->actingAs($admin)
        ->get(route('testimonials.index'))
        ->assertOk()
        ->assertSee('31 Des 2026, 22.56 WIB');
});

test('customer submitted testimonial is stored on the admin page and can be deleted by admin', function () {
    $admin = User::where('email', 'admin@quinsalon.com')->firstOrFail();
    $cleanup = [];

    try {
        $this->post(route('testimonials.submit'), [
            'name' => 'Hapus Admin QA',
            'event_label' => 'Akad Nikah',
            'quote' => 'Testimoni pelanggan yang nanti dihapus admin.',
            'rating' => 5,
            'image' => UploadedFile::fake()->image('testimoni-hapus-admin.jpg', 800, 600),
        ])->assertRedirect(route('home') . '#home-testimoni-title');

        $testimonial = Testimonial::where('name', 'Hapus Admin QA')->firstOrFail();
        $cleanup[] = $testimonial->image_path;

        $this->get(route('home'))->assertOk()->assertSee('Hapus Admin QA');

        $this->actingAs($admin)
            ->get(route('testimonials.index'))
            ->assertOk()
            ->assertSee('Hapus Admin QA')
            ->assertSee(route('testimonials.destroy', $testimonial), false)
            ->assertSee('data-confirm="Yakin ingin menghapus testimoni ini?"', false);

        $this->delete(route('testimonials.destroy', $testimonial))
            ->assertRedirect(route('testimonials.index'));

        expect(Testimonial::withTrashed()->find($testimonial->id)?->trashed())->toBeTrue();

        $this->get(route('home'))->assertOk()->assertDontSee('Hapus Admin QA');
        $this->get(route('testimonials.index'))->assertOk()->assertDontSee('Hapus Admin QA');
    } finally {
        foreach (array_filter($cleanup) as $name) {
            ItemImage::delete($name);
        }
    }
});

test('public testimonial submission validates input and silently drops honeypot spam', function () {
    $before = Testimonial::count();

    $this->from(route('home'))
        ->post(route('testimonials.submit'), [
            'name' => '',
            'event_label' => str_repeat('a', 81),
            'quote' => 'x',
            'rating' => 9,
            'image' => UploadedFile::fake()->create('dokumen.pdf', 100, 'application/pdf'),
        ])
        ->assertRedirect(route('home') . '#form-testimoni')
        ->assertSessionHasErrors(['name', 'event_label', 'quote', 'rating', 'image']);

    expect(Testimonial::count())->toBe($before);

    $this->from(route('home'))
        ->post(route('testimonials.submit'), [
            'name' => 'Spam Bot',
            'event_label' => 'Promo',
            'quote' => 'Isi spam yang tidak boleh tersimpan.',
            'rating' => 5,
            'website' => 'https://spam.example',
        ])
        ->assertRedirect(route('home') . '#home-testimoni-title')
        ->assertSessionHas('testimonial_success');

    expect(Testimonial::count())->toBe($before)
        ->and(Testimonial::where('name', 'Spam Bot')->exists())->toBeFalse();
});

test('guest is redirected from admin testimonials', function () {
    $this->get(route('testimonials.index'))->assertRedirect();
});

test('admin testimonial pages render with sidebar menu and preview', function () {
    $admin = User::where('email', 'admin@quinsalon.com')->firstOrFail();
    $this->actingAs($admin);

    $this->get(route('testimonials.index'))
        ->assertOk()
        ->assertSee('Data Testimoni Pelanggan')
        ->assertSee('Rina')
        ->assertSee('Tambah Testimoni')
        ->assertSee('Testimoni');

    $this->get(route('testimonials.create'))
        ->assertOk()
        ->assertSee('Tambah Testimoni')
        ->assertSee('testimonial-image-preview', false)
        ->assertSee('name="image"', false);

    $testimonial = Testimonial::firstOrFail();

    $this->get(route('testimonials.edit', $testimonial))
        ->assertOk()
        ->assertSee('Edit Testimoni')
        ->assertSee($testimonial->name);
});

test('admin can create, update, and delete a testimonial with an uploaded image', function () {
    $admin = User::where('email', 'admin@quinsalon.com')->firstOrFail();
    $this->actingAs($admin);

    $cleanup = [];

    try {
        $this->post(route('testimonials.store'), [
            'name' => 'Nadia',
            'event_label' => 'Wisuda',
            'quote' => 'Riasannya rapi dan tahan lama.',
            'rating' => 5,
            'sort_order' => 2,
            'is_active' => '1',
            'image' => UploadedFile::fake()->image('testimoni.jpg', 800, 600),
        ])->assertRedirect(route('testimonials.index'));

        $testimonial = Testimonial::where('name', 'Nadia')->firstOrFail();
        $cleanup[] = $testimonial->image_path;

        expect($testimonial->is_active)->toBeTrue()
            ->and($testimonial->event_label)->toBe('Wisuda')
            ->and($testimonial->rating)->toBe(5)
            ->and($testimonial->quote)->toBe('Riasannya rapi dan tahan lama.')
            ->and($testimonial->image_path)->not->toBeNull();

        $originalImage = $testimonial->image_path;

        expect(is_file(public_path(ItemImage::DIRECTORY . '/' . $originalImage)))->toBeTrue()
            ->and(is_file(public_path(ItemImage::DIRECTORY . '/' . ItemImage::optimizedFilename($originalImage))))->toBeTrue();

        $this->put(route('testimonials.update', $testimonial), [
            'name' => 'Nadia Putri',
            'event_label' => 'Wisuda UI',
            'quote' => 'Isi testimoni diperbarui.',
            'rating' => 4,
            'sort_order' => 3,
            'is_active' => '0',
        ])->assertRedirect(route('testimonials.index'));

        $testimonial->refresh();

        expect($testimonial->name)->toBe('Nadia Putri')
            ->and($testimonial->event_label)->toBe('Wisuda UI')
            ->and($testimonial->quote)->toBe('Isi testimoni diperbarui.')
            ->and($testimonial->rating)->toBe(4)
            ->and($testimonial->is_active)->toBeFalse()
            ->and($testimonial->image_path)->toBe($originalImage);

        $this->get(route('home'))->assertOk()->assertDontSee('Nadia Putri');

        $this->delete(route('testimonials.destroy', $testimonial))->assertRedirect(route('testimonials.index'));

        expect(Testimonial::withTrashed()->find($testimonial->id)?->trashed())->toBeTrue()
            ->and(is_file(public_path(ItemImage::DIRECTORY . '/' . $originalImage)))->toBeFalse()
            ->and(is_file(public_path(ItemImage::DIRECTORY . '/' . ItemImage::optimizedFilename($originalImage))))->toBeFalse();
    } finally {
        foreach (array_filter($cleanup) as $name) {
            ItemImage::delete($name);
        }
    }
});

test('admin testimonial validation requires content or photo and a valid rating', function () {
    $admin = User::where('email', 'admin@quinsalon.com')->firstOrFail();
    $this->actingAs($admin);

    $this->from(route('testimonials.create'))
        ->post(route('testimonials.store'), [
            'name' => 'Tanpa Isi',
            'rating' => 5,
            'is_active' => '1',
        ])
        ->assertRedirect(route('testimonials.create'))
        ->assertSessionHasErrors('quote');

    $this->from(route('testimonials.create'))
        ->post(route('testimonials.store'), [
            'name' => 'Rating Salah',
            'quote' => 'Isi testimoni.',
            'rating' => 9,
            'is_active' => '1',
        ])
        ->assertRedirect(route('testimonials.create'))
        ->assertSessionHasErrors('rating');

    expect(Testimonial::where('name', 'Tanpa Isi')->exists())->toBeFalse()
        ->and(Testimonial::where('name', 'Rating Salah')->exists())->toBeFalse();
});
