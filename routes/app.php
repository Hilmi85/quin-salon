<?php

use App\Http\Controllers\BundleController;
use App\Http\Controllers\BundleInquiryController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\IndexController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\ItemInquiryController;
use App\Http\Controllers\ItemTypeController;
use App\Http\Controllers\L2SkincareController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\TestimonialController;
use App\Http\Controllers\TestimonialSubmissionController;
use App\Http\Controllers\TreatmentController;
use App\Http\Controllers\UserController;
use App\Http\Middleware\AdminAuditLog;
use App\Http\Middleware\EnforceAdminIdleTimeout;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Halaman publik (katalog & informasi persewaan)
|--------------------------------------------------------------------------
*/

Route::get('/up', fn () => response('OK', 200, ['Content-Type' => 'text/plain; charset=UTF-8']))
    ->name('health');

Route::middleware('throttle:public')->group(function () {
    Route::get('/', [IndexController::class, 'index'])->name('home');
    Route::get('/katalog', [IndexController::class, 'catalog'])->name('catalog');
    Route::get('/katalog/pakaian', [IndexController::class, 'catalogGroup'])->defaults('group', 'pakaian')->name('catalog.pakaian');
    Route::get('/katalog/pernikahan', [IndexController::class, 'catalogGroup'])->defaults('group', 'pernikahan')->name('catalog.pernikahan');
    Route::get('/katalog/aksesoris', [IndexController::class, 'catalogGroup'])->defaults('group', 'aksesoris')->name('catalog.aksesoris');
    Route::get('/katalog/rias', [IndexController::class, 'catalogGroup'])->defaults('group', 'rias')->name('catalog.rias');
    Route::get('/l2-skincare', [L2SkincareController::class, 'index'])->name('catalog.skincare');
    Route::get('/l2-skincare/{item}', [L2SkincareController::class, 'show'])
        ->whereNumber('item')
        ->name('catalog.skincare.detail');
    Route::get('/katalog/l2-skincare', fn () => redirect()->route('catalog.skincare', [], 301));
    Route::get('/layanan-perawatan', [TreatmentController::class, 'index'])->name('catalog.treatments');
    Route::get('/layanan-perawatan/{item}', [TreatmentController::class, 'show'])
        ->whereNumber('item')
        ->name('catalog.treatment');
    Route::get('/katalog/layanan-perawatan', fn () => redirect()->route('catalog.treatments', [], 301));
    Route::get('/kategori/{category:slug}', [IndexController::class, 'category'])->name('catalog.category');
    Route::get('/katalog/{item}', [IndexController::class, 'showItem'])
        ->whereNumber('item')
        ->name('catalog.item');
    Route::post('/katalog/{item}/klik-pesan', [ItemInquiryController::class, 'store'])
        ->whereNumber('item')
        ->middleware('throttle:inquiry-clicks')
        ->name('catalog.item.inquiry-click');
    Route::get('/paket', [IndexController::class, 'bundles'])->name('catalog.bundles');
    Route::get('/paket/{bundle:bundle_code}', [IndexController::class, 'showBundle'])->name('catalog.bundle');
    Route::post('/paket/{bundle}/klik-pesan', [BundleInquiryController::class, 'store'])
        ->whereNumber('bundle')
        ->middleware('throttle:inquiry-clicks')
        ->name('catalog.bundle.inquiry-click');
    Route::redirect('/testimoni', '/#home-testimoni-title', 301);
    Route::post('/testimoni', [TestimonialSubmissionController::class, 'store'])
        ->middleware('throttle:5,10')
        ->name('testimonials.submit');
    Route::get('/kontak', [IndexController::class, 'contact'])->name('contact');
    Route::get('/sitemap.xml', [IndexController::class, 'sitemap'])->name('sitemap');
});

/*
|--------------------------------------------------------------------------
| Panel admin
|--------------------------------------------------------------------------
*/

Route::middleware([
    'auth',
    'role:admin',
    EnforceAdminIdleTimeout::class,
    'cache.headers:no_store;no_cache;must_revalidate;max_age=0;private',
    AdminAuditLog::class,
])->prefix('admin')->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('categories', CategoryController::class)->except(['show']);
    Route::resource('item-types', ItemTypeController::class)
        ->parameters(['item-types' => 'itemType'])
        ->except(['show']);
    Route::resource('roles', RoleController::class)->except(['show']);
    Route::resource('users', UserController::class)->except(['show']);

    Route::post('/items/{item}/toggle-status', [ItemController::class, 'updateStatus'])->name('items.updateStatus');
    Route::resource('items', ItemController::class)->except(['show']);

    Route::resource('bundles', BundleController::class)->except(['show']);

    Route::resource('testimonials', TestimonialController::class)->except(['show']);

    Route::get('/settings', [SettingController::class, 'edit'])->name('settings.edit');
    Route::put('/settings', [SettingController::class, 'update'])->name('settings.update');
});

// Alias nama route lama agar tautan/redirect yang masih memakai name('dashboard') tetap berjalan.
Route::get('/admin', fn () => redirect()->route('dashboard'))->middleware([
    'auth',
    'role:admin',
    EnforceAdminIdleTimeout::class,
    'cache.headers:no_store;no_cache;must_revalidate;max_age=0;private',
]);
