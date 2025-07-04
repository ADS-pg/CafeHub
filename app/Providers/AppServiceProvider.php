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
        try {
            View::composer('*', function ($view) {
               
                $systemSlugs = ['home', 'about', 'contact'];
                
                $navPages = Page::whereNotIn('slug', $systemSlugs)->get();
                
                $siteSettings = Setting::pluck('value', 'key');

                $view->with(compact('navPages', 'siteSettings'));
            });
        } catch (\Exception $e) {
            
        }
    }
}