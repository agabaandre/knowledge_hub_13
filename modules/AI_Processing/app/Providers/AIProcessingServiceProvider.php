<?php

namespace Modules\AI_Processing\Providers;

use App\Events\Publications\PublicationDocumentUploaded;
use App\Events\Settings\SettingsUpdated;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\ServiceProvider;
use Modules\AI_Processing\Listeners\ProcessPublicationDocument;
use Modules\AI_Processing\Listeners\RefreshAiRuntimeConfig;

class AIProcessingServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        $this->loadRoutesFrom(__DIR__.'/../../routes/web.php');

        Event::listen(PublicationDocumentUploaded::class, ProcessPublicationDocument::class);
        Event::listen(SettingsUpdated::class, RefreshAiRuntimeConfig::class);
    }
}
