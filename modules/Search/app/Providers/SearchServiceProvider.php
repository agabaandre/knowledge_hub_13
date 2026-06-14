<?php

namespace Modules\Search\Providers;

use App\Events\Settings\SettingsUpdated;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\ServiceProvider;
use Modules\Search\Listeners\RefreshSearchConfig;

class SearchServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        $this->loadRoutesFrom(__DIR__.'/../../routes/web.php');
        $this->loadViewsFrom(__DIR__.'/../../resources/views', 'search');

        Event::listen(SettingsUpdated::class, RefreshSearchConfig::class);
    }
}
