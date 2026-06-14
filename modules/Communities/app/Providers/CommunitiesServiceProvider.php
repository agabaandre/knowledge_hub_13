<?php

namespace Modules\Communities\Providers;

use Illuminate\Support\ServiceProvider;

class CommunitiesServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        $this->loadRoutesFrom(__DIR__.'/../../routes/web.php');
        $this->loadViewsFrom(__DIR__.'/../../resources/views', 'communities');
    }
}
