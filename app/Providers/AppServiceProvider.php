<?php

namespace App\Providers;

use App\Models\Category;
use App\Models\Setting;
use App\Services\WhatsappRentalService;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Paginator::useBootstrapFive();

        RateLimiter::for('public', function (Request $request): Limit {
            return Limit::perMinute(120)->by($request->ip() ?: 'guest');
        });

        RateLimiter::for('inquiry-clicks', function (Request $request): Limit {
            $bundle = $request->route('bundle');
            $target = $bundle ?? $request->route('item');
            $targetId = is_object($target) && method_exists($target, 'getKey')
                ? (string) $target->getKey()
                : (string) $target;
            $targetKey = $bundle !== null ? 'bundle|'.$targetId : $targetId;

            return Limit::perMinute(12)->by('inquiry-click|'.($request->ip() ?: 'guest').'|'.$targetKey);
        });

        View::composer(['customer.*', 'customer.layouts.*'], function ($view): void {
            $shared = (array) (request()->attributes->get('qs_layout_data') ?? []);

            // Data yang sudah dimuat controller (mis. daftar kategori) dipakai ulang
            // agar tidak ada query kategori kedua pada request yang sama.
            if (! array_key_exists('publicCategories', $shared)) {
                $shared['publicCategories'] = Category::active()->ordered()->get();
            }

            if (! array_key_exists('site', $shared)) {
                $shared['site'] = Setting::allValues();
            }

            if (! array_key_exists('waService', $shared)) {
                $shared['waService'] = app(WhatsappRentalService::class);
            }

            request()->attributes->set('qs_layout_data', $shared);

            $view->with($shared);
        });
    }
}
