<?php

namespace App\Providers;

use App\Models\Category;
use App\Models\Setting;
use App\Services\WhatsappRentalService;
use Illuminate\Pagination\Paginator;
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

        View::composer(['customer.*', 'customer.layouts.*'], function ($view): void {
            $shared = request()->attributes->get('qs_layout_data');

            if ($shared === null) {
                $shared = [
                    'navCategories' => Category::navbar()->get(),
                    'site' => Setting::allValues(),
                    'waService' => app(WhatsappRentalService::class),
                ];

                request()->attributes->set('qs_layout_data', $shared);
            }

            $view->with($shared);
        });
    }
}
