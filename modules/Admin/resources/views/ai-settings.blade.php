@extends('layouts.admin')

@section('title', 'AI Model Configuration')

@section('content')
<div id="ai-settings-app" class="max-w-4xl" v-cloak>
    <div class="mb-6">
        <h1 class="text-2xl font-semibold text-gray-900">AI Model Configuration</h1>
        <p class="text-sm text-gray-600 mt-1">Switch LLM providers and search parameters. Changes are saved via event bus to the Settings module.</p>
    </div>

    <form @submit.prevent="save" class="bg-white rounded-xl border border-gray-200 p-6 space-y-6 shadow-sm">
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Primary provider</label>
            <select v-model="form.ai_primary_provider" class="w-full rounded-lg border-gray-300">
                <option value="openai">OpenAI</option>
                <option value="gemini">Google Gemini</option>
                <option value="deepseek">DeepSeek</option>
                <option value="custom">Custom OpenAI-compatible</option>
            </select>
        </div>

        <div class="grid md:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">OpenAI model</label>
                <input v-model="form.ai_openai_model" type="text" class="w-full rounded-lg border-gray-300">
                <label class="inline-flex items-center gap-2 mt-2 text-sm">
                    <input v-model="form.ai_openai_enabled" type="checkbox" class="rounded border-gray-300 text-emerald-600">
                    Enabled
                </label>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Gemini model</label>
                <input v-model="form.ai_gemini_model" type="text" class="w-full rounded-lg border-gray-300">
                <label class="inline-flex items-center gap-2 mt-2 text-sm">
                    <input v-model="form.ai_gemini_enabled" type="checkbox" class="rounded border-gray-300 text-emerald-600">
                    Enabled
                </label>
            </div>
        </div>

        <div class="grid md:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">DeepSeek model</label>
                <input v-model="form.ai_deepseek_model" type="text" class="w-full rounded-lg border-gray-300">
                <label class="inline-flex items-center gap-2 mt-2 text-sm">
                    <input v-model="form.ai_deepseek_enabled" type="checkbox" class="rounded border-gray-300 text-emerald-600">
                    Enabled
                </label>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Custom base URL</label>
                <input v-model="form.ai_custom_base_url" type="url" class="w-full rounded-lg border-gray-300" placeholder="https://api.example.com/v1">
                <input v-model="form.ai_custom_model" type="text" class="w-full rounded-lg border-gray-300 mt-2" placeholder="Model name">
            </div>
        </div>

        <div class="flex flex-wrap gap-6 text-sm">
            <label class="inline-flex items-center gap-2">
                <input v-model="form.enable_ai_search" type="checkbox" class="rounded border-gray-300 text-emerald-600">
                Enable AI search
            </label>
            <label class="inline-flex items-center gap-2">
                <input v-model="form.ai_serper_enabled" type="checkbox" class="rounded border-gray-300 text-emerald-600">
                Serper web search
            </label>
            <label class="inline-flex items-center gap-2">
                <input v-model="form.ai_chatpdf_enabled" type="checkbox" class="rounded border-gray-300 text-emerald-600">
                ChatPDF
            </label>
        </div>

        <div class="flex items-center gap-3">
            @include('components.ui.button-primary', ['slot' => 'Save configuration', 'attrs' => 'type="submit" :disabled="saving"'])
            @include('components.ui.button-secondary', ['slot' => 'Reset', 'attrs' => '@click="reset"'])
            <span class="text-sm text-gray-500" v-if="message">@{{ message }}</span>
        </div>
    </form>
</div>

@push('scripts')
<script>
const { createApp } = Vue;
createApp({
    data() {
        return {
            form: @json($aiConfig),
            initial: @json($aiConfig),
            saving: false,
            message: '',
            updateUrl: @json(route('admin.ai-settings.update')),
        };
    },
    methods: {
        reset() {
            this.form = JSON.parse(JSON.stringify(this.initial));
        },
        async save() {
            this.saving = true;
            this.message = '';
            try {
                const { data } = await axios.put(this.updateUrl, this.form);
                this.message = data.message;
                this.initial = JSON.parse(JSON.stringify(this.form));
            } catch (e) {
                this.message = 'Failed to save settings.';
            } finally {
                this.saving = false;
            }
        },
    },
}).mount('#ai-settings-app');
</script>
@endpush
@endsection
