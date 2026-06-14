<?php

namespace Modules\Settings\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $table = 'setting';

    public $timestamps = false;

    protected $guarded = [];

    protected $casts = [
        'ai_openai_enabled' => 'boolean',
        'ai_gemini_enabled' => 'boolean',
        'ai_deepseek_enabled' => 'boolean',
        'ai_chatpdf_enabled' => 'boolean',
        'ai_custom_enabled' => 'boolean',
        'ai_serper_enabled' => 'boolean',
        'enable_ai_search' => 'boolean',
        'enable_ai_chat_prune' => 'boolean',
        'ai_feature_routing' => 'array',
        'ai_custom_integrations' => 'array',
        'ai_source_priority' => 'array',
        'ai_settings_saved_at' => 'datetime',
    ];

    public static function active(): ?self
    {
        return static::query()->where('status', 'active')->first();
    }
}
