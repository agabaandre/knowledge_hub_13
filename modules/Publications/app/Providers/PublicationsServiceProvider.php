<?php

namespace Modules\Publications\Providers;

use Illuminate\Support\Facades\Event;
use Illuminate\Support\ServiceProvider;
use Modules\Publications\Listeners\DispatchSearchIndexOnPublicationCreated;

class PublicationsServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(
            \App\Contracts\Publications\PublicationSearchGatewayInterface::class,
            \Modules\Publications\Services\PublicationSearchGateway::class,
        );
    }

    public function boot(): void
    {
        $this->loadRoutesFrom(__DIR__.'/../../routes/web.php');
        $this->loadViewsFrom(__DIR__.'/../../resources/views', 'publications');

        Event::listen(
            \App\Events\Publications\PublicationCreated::class,
            DispatchSearchIndexOnPublicationCreated::class,
        );
    }
}
