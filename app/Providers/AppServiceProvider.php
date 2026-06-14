<?php

namespace App\Providers;

use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        $prefix = rtrim((string) config('hub.url_prefix', ''), '/');

        if ($prefix !== '') {
            URL::forceRootUrl(rtrim((string) config('app.url'), '/'));
        }

        if (config('app.url')) {
            URL::forceRootUrl((string) config('app.url'));
        }
    }
}
