<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use App\Models\Page;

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
        });
    }
}