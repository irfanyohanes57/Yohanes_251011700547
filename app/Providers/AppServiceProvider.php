<?php

namespace App\Providers;

use App\Models\Setting;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Throwable;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Paginator::useBootstrapFive();

        // Data pengaturan website ($site) tersedia di SEMUA view.
        // Di-cache per request, dan dibungkus try/catch supaya tidak
        // error sebelum database di-import.
        View::composer('*', function ($view) {
            static $site = null;

            if ($site === null) {
                try {
                    $site = Setting::allWithDefaults();
                } catch (Throwable $e) {
                    $site = Setting::DEFAULTS;
                }
            }

            $view->with('site', $site);
        });
    }
}
