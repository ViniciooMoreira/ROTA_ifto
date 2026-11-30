<?php

namespace App\Providers;

use Illuminate\Support\Facades\Schema;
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
        if ($this->app->environment('production')) {
            Schema::defaultStringLength(191);
            URL::forceScheme('https');
        }

        View::composer('*', function ($view): void {
            $view->with(
                'isAdmin',
                (bool) session(config('admin.session_key'))
            );
        });
    }
}
