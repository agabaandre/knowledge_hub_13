<?php

namespace Modules\Search\Listeners;

use App\Events\Settings\SettingsUpdated;
use Illuminate\Support\Facades\Cache;

class RefreshSearchConfig
{
    public function handle(SettingsUpdated $event): void
    {
        if (array_intersect($event->changedKeys, ['enable_ai_search', 'search_pagination_mode', 'ai_source_priority'])) {
            Cache::forget('search.module.config');
        }
    }
}
