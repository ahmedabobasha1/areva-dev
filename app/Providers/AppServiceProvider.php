<?php

namespace App\Providers;

use App\Models\ErrorPage;
use App\Models\SiteSetting;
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
        View::composer(['layouts.front', 'front.*', 'partials.*', 'errors.*', 'errors::*'], function ($view) {
            $view->with('siteSettings', SiteSetting::current());
        });

        View::composer(['errors.*', 'errors::*'], function ($view) {
            $view->with('errorPage', ErrorPage::current());
        });
    }
}
