@if(($query ?? '') !== '')
    <p class="text-sm text-slate-500 mb-3">{{ count($results ?? []) }} result(s) for “{{ $query }}”</p>
@endif

<div class="space-y-3">
    @forelse ($results ?? [] as $item)
        @php
            $pub = (object) $item;
            $pub->slug = $item['slug'];
            $pub->title = $item['title'];
            $pub->description = $item['description'];
            $pub->year_published = $item['year_published'] ?? null;
            $pub->visits = $item['visits'] ?? 0;
            $pub->is_featured = $item['is_featured'] ?? false;
            $pub->cover = $item['cover'] ?? null;
            $pub->id = $item['id'];
        @endphp
        @include('components.publications.feed-card', ['publication' => $pub])
    @empty
        <div class="bg-white rounded-xl border border-slate-200 p-8 text-center text-slate-500">
            @if(($query ?? '') === '')
                Enter a search term or use the filters on the right.
            @else
                No publications matched your search.
            @endif
        </div>
    @endforelse
</div>
