<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Carbon;
use App\Models\ShopSetting;
use App\Models\SocialLink;
use Illuminate\Support\Facades\View;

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
        Carbon::setLocale('id');

        View::composer('layouts.public', function ($view) {
            $view->with('shop', ShopSetting::first());
            $view->with(
                'socials',
                SocialLink::where('is_active', true)
                    ->where('url', '!=', '#')   // sembunyikan link placeholder
                    ->get()
            );
        });
    }
}
