@props(['type' => 'button', 'attrs' => ''])

<{{ $type }}
    {!! $attrs !!}
    {{ $attributes->merge(['class' => 'inline-flex items-center justify-center rounded-lg bg-emerald-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-emerald-700 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:ring-offset-2 disabled:opacity-50']) }}
>
    {{ $slot ?? 'Submit' }}
</{{ $type }}>
