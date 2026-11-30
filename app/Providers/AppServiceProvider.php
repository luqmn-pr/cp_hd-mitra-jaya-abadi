<?php

namespace App\Providers;

use App\Models\Service;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        if ($this->app->environment('production') || request()->header('x-forwarded-proto') === 'https') {
            URL::forceScheme('https');
        }

        View::composer('layouts.app', function ($view): void {
            if (! array_key_exists('footerServices', $view->getData())) {
                $view->with(
                    'footerServices',
                    Service::where('is_active', true)->orderBy('sort_order')->get()
                );
            }
        });
    }
}
