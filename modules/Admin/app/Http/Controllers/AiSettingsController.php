<?php

namespace Modules\Admin\Http\Controllers;

use App\Contracts\Settings\SettingRepositoryInterface;
use App\Events\Settings\AiSettingsUpdateRequested;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class AiSettingsController extends Controller
{
    public function __construct(
        protected SettingRepositoryInterface $settings,
    ) {}

    public function edit()
    {
        return view('admin::ai-settings', [
            'aiConfig' => $this->settings->getAiConfiguration(),
        ]);
    }

    public function update(Request $request): JsonResponse
    {
        $payload = $request->validate([
            'ai_primary_provider' => ['required', 'string', 'max:40'],
            'ai_openai_model' => ['nullable', 'string', 'max:80'],
            'ai_openai_enabled' => ['boolean'],
            'ai_gemini_model' => ['nullable', 'string', 'max:80'],
            'ai_gemini_enabled' => ['boolean'],
            'ai_deepseek_model' => ['nullable', 'string', 'max:80'],
            'ai_deepseek_enabled' => ['boolean'],
            'ai_custom_model' => ['nullable', 'string', 'max:120'],
            'ai_custom_base_url' => ['nullable', 'string', 'max:500'],
            'ai_custom_enabled' => ['boolean'],
            'ai_chatpdf_enabled' => ['boolean'],
            'ai_serper_enabled' => ['boolean'],
            'enable_ai_search' => ['boolean'],
            'ai_source_priority' => ['nullable', 'array'],
            'ai_feature_routing' => ['nullable', 'array'],
        ]);

        event(new AiSettingsUpdateRequested($payload, $request->user()?->id));

        return response()->json([
            'message' => 'AI settings update dispatched to Settings module.',
            'config' => $this->settings->getAiConfiguration(),
        ]);
    }
}
