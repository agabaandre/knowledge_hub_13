<?php

namespace Modules\AI_Processing\Listeners;

use App\Events\Settings\SettingsUpdated;
use Illuminate\Support\Facades\Cache;

class RefreshAiRuntimeConfig
{
    public function handle(SettingsUpdated $event): void
    {
        if (array_intersect($event->changedKeys, [
            'ai_primary_provider', 'ai_openai_model', 'ai_gemini_model', 'ai_deepseek_model',
            'enable_ai_search', 'ai_feature_routing', 'ai_source_priority',
        ])) {
            Cache::forget('ai.processing.runtime');
        }
    }
}
