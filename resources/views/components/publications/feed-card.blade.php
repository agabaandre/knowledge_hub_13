@props(['publication'])

@php
    use App\Support\HubMedia;
    $cover = HubMedia::publicationCover($publication->cover ?? null);
    $title = strip_tags((string) ($publication->title ?? ''));
    $description = \Illuminate\Support\Str::limit(strip_tags((string) ($publication->description ?? '')), 180);
    $detailUrl = route('publications.resource', $publication->slug);
@endphp

<article class="community-pub-card bg-white rounded-xl border border-slate-200 overflow-hidden" data-publication-id="{{ $publication->id }}">
    <div class="flex flex-col sm:flex-row gap-0 sm:gap-4 p-0">
        <a href="{{ $detailUrl }}" class="sm:w-48 shrink-0 block bg-slate-100">
            <img src="{{ $cover }}" alt="" class="w-full h-40 sm:h-full object-cover" loading="lazy" onerror="this.src='{{ asset('images/cover.png') }}'">
        </a>
        <div class="flex-1 p-4 sm:py-4 sm:pr-4">
            <h3 class="text-lg font-semibold text-slate-900 leading-snug">
                <a href="{{ $detailUrl }}" class="hover:text-primary">{{ $title }}</a>
            </h3>
            <p class="text-sm text-slate-600 mt-2 line-clamp-3">
                <a href="{{ $detailUrl }}" class="hover:text-primary">{{ $description }}</a>
            </p>
            <div class="flex flex-wrap items-center gap-4 mt-3 pt-3 border-t border-slate-100 text-xs text-slate-500">
                @if($publication->year_published)<span><i class="fa fa-calendar me-1"></i>{{ $publication->year_published }}</span>@endif
                <span><i class="fa fa-eye me-1"></i>{{ number_format((int) ($publication->visits ?? 0)) }} views</span>
                @if($publication->is_featured)<span class="text-primary font-medium">Featured</span>@endif
            </div>
        </div>
    </div>
</article>
