<?php

namespace Modules\Settings\Providers;

use App\Contracts\Settings\SettingRepositoryInterface;
use App\Events\Settings\AiSettingsUpdateRequested;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Modules\Settings\Listeners\PersistAiSettings;
use Modules\Settings\Repositories\SettingRepository;
use Modules\Settings\View\Composers\SiteSettingsComposer;

class SettingsServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(SettingRepositoryInterface::class, SettingRepository::class);
    }

    public function boot(): void
    {
        $this->loadRoutesFrom(__DIR__.'/../../routes/web.php');
        $this->loadViewsFrom(__DIR__.'/../../resources/views', 'settings');

        Event::listen(AiSettingsUpdateRequested::class, PersistAiSettings::class);
        View::composer('*', SiteSettingsComposer::class);
    }
}
