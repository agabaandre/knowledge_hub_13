@extends('layouts.front')

@section('title', $siteSettings->site_name ?? 'Knowledge Hub')

@section('content')
    @include('home::partials.spotlight')

    @if(($healthEmergencies ?? collect())->isNotEmpty())
        <section class="max-w-7xl mx-auto px-4 py-4">
            <div class="flex flex-wrap gap-2">
                @foreach($healthEmergencies as $tag)
                    <a href="{{ route('search.landing', ['tag' => $tag->slug]) }}" class="text-xs px-3 py-1 rounded-full bg-red-50 text-red-800 border border-red-200">{{ $tag->tag_text }}</a>
                @endforeach
            </div>
        </section>
    @endif

    @if($showEvents && ($events ?? collect())->isNotEmpty())
        <section id="home-events" class="max-w-7xl mx-auto px-4 py-8">
            <h2 class="text-xl font-semibold text-slate-800 mb-4">Upcoming events</h2>
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-4">
                @foreach($events as $event)
                    <article class="bg-white rounded-xl border border-slate-200 p-4">
                        <h3 class="font-semibold text-slate-900">{{ $event->title }}</h3>
                        @if($event->startdate)<p class="text-sm text-slate-500 mt-1">{{ \Illuminate\Support\Carbon::parse($event->startdate)->format('M j, Y') }}</p>@endif
                        <p class="text-sm text-slate-600 mt-2 line-clamp-3">{{ strip_tags((string) ($event->description ?? '')) }}</p>
                    </article>
                @endforeach
            </div>
        </section>
    @endif

    <section class="max-w-7xl mx-auto px-4 py-8">
        <h2 class="text-xl font-semibold text-slate-800 mb-4">Explore key sections</h2>
        <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-4">
            @foreach($categories as $card)
                <a href="{{ $card['href'] }}" class="block bg-white rounded-xl border border-slate-200 p-5 hover:shadow-md transition">
                    <i class="fa {{ $card['icon'] }} text-primary text-2xl mb-3"></i>
                    <h3 class="font-semibold text-slate-900">{{ $card['title'] }}</h3>
                    <p class="text-sm text-slate-600 mt-2">{{ $card['description'] }}</p>
                </a>
            @endforeach
        </div>
    </section>

    @if(($initiatives ?? collect())->isNotEmpty())
        <section class="max-w-7xl mx-auto px-4 py-8">
            <h2 class="text-xl font-semibold text-slate-800 mb-4">{{ $sectionTitles['flagship'] }}</h2>
            <div class="space-y-3">
                @foreach($initiatives as $publication)
                    @include('components.publications.feed-card', ['publication' => $publication])
                @endforeach
            </div>
        </section>
    @endif

    @if($showFeatured && ($featured ?? collect())->isNotEmpty())
        <section class="max-w-7xl mx-auto px-4 py-8">
            <h2 class="text-xl font-semibold text-slate-800 mb-4">{{ $sectionTitles['recommended'] }}</h2>
            <div class="space-y-3">
                @foreach($featured as $publication)
                    @include('components.publications.feed-card', ['publication' => $publication])
                @endforeach
            </div>
        </section>
    @endif

    @if($showTopSearches && ($recent ?? collect())->isNotEmpty())
        <section class="max-w-7xl mx-auto px-4 py-8" id="top-searches">
            <h2 class="text-xl font-semibold text-slate-800 mb-4">{{ $sectionTitles['top_searches'] }}</h2>
            <div id="top-searches-list" class="space-y-3">
                @include('home::partials.top_searches_items', ['recent' => $recent])
            </div>
            <button type="button" id="load-more-searches" class="mt-4 text-sm font-medium text-primary hover:underline">Load more</button>
        </section>
    @endif
@endsection

@push('scripts')
<script>
document.getElementById('load-more-searches')?.addEventListener('click', async function () {
    const list = document.getElementById('top-searches-list');
    const offset = list.querySelectorAll('[data-publication-id]').length;
    const { data } = await axios.get(@json(route('home.top-searches-page')), { params: { offset, limit: 8 } });
    if (data.ok) {
        list.insertAdjacentHTML('beforeend', data.html);
        if (!data.has_more) this.remove();
    }
});
</script>
@endpush
