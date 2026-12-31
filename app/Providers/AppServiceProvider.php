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

        View::composer(['customer.*', 'customer.layouts.*'], function ($view): void {
            $shared = request()->attributes->get('qs_layout_data');

            if ($shared === null) {
                $shared = [
                    'publicCategories' => Category::active()->ordered()->get(),
                    'site' => Setting::allValues(),
                    'waService' => app(WhatsappRentalService::class),
                ];

                request()->attributes->set('qs_layout_data', $shared);
            }

            $view->with($shared);
        });
    }
}
