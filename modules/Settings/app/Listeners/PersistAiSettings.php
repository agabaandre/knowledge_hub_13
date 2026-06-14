<?php

namespace Modules\Settings\Listeners;

use App\Contracts\Settings\SettingRepositoryInterface;
use App\Events\Settings\AiSettingsUpdateRequested;
use App\Events\Settings\SettingsUpdated;

class PersistAiSettings
{
    public function __construct(
        protected SettingRepositoryInterface $settings,
    ) {}

    public function handle(AiSettingsUpdateRequested $event): void
    {
        $payload = array_merge($event->payload, [
            'ai_settings_saved_at' => now(),
        ]);

        $this->settings->updateActive($payload);

        event(new SettingsUpdated(array_keys($payload)));
    }
}
