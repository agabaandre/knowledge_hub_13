@props(['publication'])

@php
    use App\Support\HubMedia;
    $cover = HubMedia::publicationCover($publication->cover ?? null);
@endphp

<article class="bg-white rounded-xl border border-slate-200 p-6 shadow-sm">
    @if($cover)
        <img src="{{ $cover }}" alt="" class="w-full max-h-64 object-cover rounded-lg mb-6">
    @endif
    <header class="mb-4">
        <p class="text-xs uppercase tracking-wide text-primary font-medium">Publication</p>
        <h1 class="text-3xl font-bold text-slate-900 mt-1">{{ strip_tags((string) $publication->title) }}</h1>
        @if ($publication->year_published)
            <p class="text-sm text-slate-500 mt-2">Published {{ $publication->year_published }}</p>
        @endif
    </header>

    <div class="prose prose-slate max-w-none text-slate-700">
        {!! nl2br(e(strip_tags((string) $publication->description))) !!}
    </div>

    <footer class="mt-8 flex flex-wrap gap-3">
        @include('components.ui.button-secondary', ['slot' => 'Back to search', 'attrs' => 'type="button" onclick="window.location.href=\'' . route('search.landing') . '\'"'])
    </footer>
</article>
