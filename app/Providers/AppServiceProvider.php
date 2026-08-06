<?php

namespace App\Providers;

use App\Services\sheetLine1;
use App\Services\sheetLine2;
use App\Services\sheetLine3;
use App\Services\sheetLine4;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->singleton(sheetLine1::class);
        $this->app->singleton(sheetLine2::class);
        $this->app->singleton(sheetLine3::class);
        $this->app->singleton(sheetLine4::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        if ($this->app->environment('production') && str_starts_with((string) config('app.url'), 'https://')) {
            URL::forceScheme('https');
        }
    }
}
