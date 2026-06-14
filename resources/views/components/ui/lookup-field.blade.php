@props(['name' => 'lookup', 'label' => 'Lookup', 'placeholder' => 'Search...', 'model' => 'lookupValue'])

<div class="space-y-1">
    <label class="block text-sm font-medium text-gray-700">{{ $label }}</label>
    <div class="relative">
        <input
            type="text"
            name="{{ $name }}"
            placeholder="{{ $placeholder }}"
            v-model="{{ $model }}"
            class="w-full rounded-lg border-gray-300 pr-10 shadow-sm focus:border-emerald-500 focus:ring-emerald-500"
        >
        <span class="absolute inset-y-0 right-3 flex items-center text-gray-400">
            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35M11 18a7 7 0 100-14 7 7 0 000 14z"/></svg>
        </span>
    </div>
</div>
