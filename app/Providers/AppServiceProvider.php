<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use App\Models\Page;
use App\Models\Setting;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        View::composer('*', function ($view) {

            $systemSlugs = ['home', 'about'];
            $navPages = Page::whereNotIn('slug', $systemSlugs)->get();      
            $view->with('navPages', $navPages);

            $siteSettings = Setting::pluck('value', 'key');
            $view->with('siteSettings', $siteSettings);
        });
    }
}