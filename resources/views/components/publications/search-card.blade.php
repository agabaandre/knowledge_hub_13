@props(['publication'])

<article class="bg-white rounded-xl border border-gray-200 overflow-hidden hover:shadow-md transition">
    <div class="p-5 space-y-3">
        <h3 class="text-lg font-semibold text-gray-900 leading-snug">
            <a href="{{ route('publications.resource', $publication->slug) }}" class="hover:text-emerald-700">
                {{ $publication->title }}
            </a>
        </h3>
        <p class="text-sm text-gray-600 line-clamp-3">
            {{ \Illuminate\Support\Str::limit(strip_tags((string) $publication->description), 180) }}
        </p>
        <div class="flex items-center justify-between text-xs text-gray-500 pt-2 border-t border-gray-100">
            <span>{{ $publication->year_published ?: '—' }}</span>
            <a href="{{ route('publications.resource', $publication->slug) }}" class="text-emerald-700 font-medium">Read more →</a>
        </div>
    </div>
</article>
