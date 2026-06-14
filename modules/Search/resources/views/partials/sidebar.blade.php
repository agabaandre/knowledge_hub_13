<div class="bg-white rounded-xl border border-slate-200 p-4">
    <h2 class="font-semibold text-slate-800 mb-3">Popular tags</h2>
    <div class="flex flex-wrap gap-2">
        @foreach($popularTags ?? [] as $tag)
            <a href="{{ route('search.landing', ['term' => $tag->tag_text]) }}" class="text-xs px-2 py-1 rounded-full bg-slate-100 text-slate-700 hover:bg-primary/10 hover:text-primary">{{ $tag->tag_text }}</a>
        @endforeach
    </div>
</div>

<div class="bg-white rounded-xl border border-slate-200 p-4">
    <h2 class="font-semibold text-slate-800 mb-3">Facets</h2>
    <form action="{{ route('search.landing') }}" method="get" class="space-y-3 text-sm">
        @if($query ?? null)<input type="hidden" name="term" value="{{ $query }}">@endif
        <div>
            <label class="block text-slate-600 mb-1">Year</label>
            <input type="number" name="year" value="{{ $filters['year'] ?? '' }}" class="w-full rounded-lg border-slate-300">
        </div>
        <div>
            <label class="block text-slate-600 mb-1">Category ID</label>
            <input type="number" name="category" value="{{ $filters['category'] ?? '' }}" class="w-full rounded-lg border-slate-300">
        </div>
        @include('components.ui.button-secondary', ['slot' => 'Apply filters', 'attrs' => 'type="submit" class="w-full"'])
    </form>
</div>

@if($aiEnabled ?? false)
    <div class="bg-emerald-50 border border-emerald-200 rounded-xl p-4 text-sm text-emerald-900">
        Semantic AI search uses your configured LLM and vector index.
    </div>
@endif
