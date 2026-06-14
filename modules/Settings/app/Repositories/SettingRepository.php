<?php

namespace Modules\Settings\Repositories;

use App\Contracts\Settings\SettingRepositoryInterface;
use App\Events\Settings\SettingsUpdated;
use Modules\Settings\Models\Setting;

class SettingRepository implements SettingRepositoryInterface
{
    public function getActive(): ?object
    {
        return Setting::active();
    }

    public function updateActive(array $attributes): object
    {
        $setting = Setting::active();

        if (! $setting) {
            throw new \RuntimeException('No active site setting record found.');
        }

        $setting->fill($attributes);
        $setting->save();

        event(new SettingsUpdated(array_keys($attributes)));

        return $setting->fresh();
    }

    public function getAiConfiguration(): array
    {
        $setting = Setting::active();

        if (! $setting) {
            return [];
        }

        return [
            'ai_primary_provider' => $setting->ai_primary_provider ?? 'openai',
            'ai_openai_model' => $setting->ai_openai_model ?? 'gpt-4o-mini',
            'ai_openai_enabled' => (bool) ($setting->ai_openai_enabled ?? false),
            'ai_gemini_model' => $setting->ai_gemini_model ?? 'gemini-2.0-flash',
            'ai_gemini_enabled' => (bool) ($setting->ai_gemini_enabled ?? false),
            'ai_deepseek_model' => $setting->ai_deepseek_model ?? 'deepseek-chat',
            'ai_deepseek_enabled' => (bool) ($setting->ai_deepseek_enabled ?? false),
            'ai_custom_model' => $setting->ai_custom_model,
            'ai_custom_base_url' => $setting->ai_custom_base_url,
            'ai_custom_enabled' => (bool) ($setting->ai_custom_enabled ?? false),
            'ai_chatpdf_enabled' => (bool) ($setting->ai_chatpdf_enabled ?? false),
            'ai_serper_enabled' => (bool) ($setting->ai_serper_enabled ?? false),
            'enable_ai_search' => (bool) ($setting->enable_ai_search ?? true),
            'ai_feature_routing' => $setting->ai_feature_routing ?? [],
            'ai_source_priority' => $setting->ai_source_priority ?? ['local', 'vector', 'web'],
            'ai_custom_integrations' => $setting->ai_custom_integrations ?? [],
            'search_pagination_mode' => $setting->search_pagination_mode ?? 'pagination',
        ];
    }
}
