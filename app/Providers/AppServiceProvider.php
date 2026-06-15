<?php

namespace App\Providers;

use App\Models\SocialLink;
use App\Models\HomeSetting;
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
        View::composer('*', function ($view) {
            $name = $view->name();
            if (is_string($name) && str_starts_with($name, 'admin.')) {
                return;
            }
            $view->with('socialLinks', once(fn () => SocialLink::query()->first()));
            $view->with('homeSetting', once(fn () => HomeSetting::query()->first()));
        });
    }
}
