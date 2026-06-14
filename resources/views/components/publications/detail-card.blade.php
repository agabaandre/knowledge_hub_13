@props(['publication'])

<article class="bg-white rounded-xl border border-gray-200 p-6 shadow-sm">
    <header class="mb-4">
        <p class="text-xs uppercase tracking-wide text-emerald-700 font-medium">Publication</p>
        <h1 class="text-3xl font-bold text-gray-900 mt-1">{{ $publication->title }}</h1>
        @if ($publication->year_published)
            <p class="text-sm text-gray-500 mt-2">Published {{ $publication->year_published }}</p>
        @endif
    </header>

    <div class="prose prose-emerald max-w-none text-gray-700">
        {!! nl2br(e(strip_tags((string) $publication->description))) !!}
    </div>

    <footer class="mt-8 flex flex-wrap gap-3">
        @include('components.ui.button-primary', ['slot' => 'Download', 'attrs' => 'type="button"'])
        @include('components.ui.button-secondary', ['slot' => 'Back to search', 'attrs' => 'type="button" onclick="window.location.href=\'' . route('search.landing') . '\'"'])
    </footer>
</article>
