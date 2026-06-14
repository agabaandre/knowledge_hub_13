<?php

namespace App\Providers;

use App\View\Composers\FrontNavComposer;
use Illuminate\Support\Facades\URL;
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
        if (config('app.url')) {
            URL::forceRootUrl((string) config('app.url'));
        }

        View::composer([
            'layouts.front',
            'layouts.search',
            'layouts.minimal',
            'layouts.dashboard',
            'home::*',
            'search::*',
            'publications::*',
            'forums::*',
            'communities::*',
            'pages.*',
        ], FrontNavComposer::class);
    }
}
