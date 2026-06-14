<footer class="border-t border-slate-200 bg-white mt-auto">
    <div class="max-w-7xl mx-auto px-4 py-8 grid md:grid-cols-3 gap-6 text-sm text-slate-600">
        <div>
            @if($logoUrl ?? null)
                <img src="{{ $logoUrl }}" alt="" class="mb-3 max-h-12 {{ ($siteSettings->footer_logo_inverse ?? false) ? 'logo-inverse' : '' }}">
            @endif
            <p class="font-semibold text-slate-800">{{ $siteSettings->site_name ?? config('hub.site_name') }}</p>
            <p class="mt-2">{{ $siteSettings->site_description ?? '' }}</p>
        </div>
        <div>
            <p class="font-semibold text-slate-800 mb-2">Quick links</p>
            <ul class="space-y-1">
                <li><a href="{{ route('search.landing') }}" class="hover:text-primary">Search</a></li>
                <li><a href="{{ route('forums.index') }}" class="hover:text-primary">Forums</a></li>
                <li><a href="{{ route('communities.index') }}" class="hover:text-primary">Communities</a></li>
                <li><a href="{{ route('faqs.index') }}" class="hover:text-primary">FAQs</a></li>
            </ul>
        </div>
        <div>
            <p class="font-semibold text-slate-800 mb-2">Contact</p>
            @if($siteSettings->email ?? null)<p>{{ $siteSettings->email }}</p>@endif
            @if($siteSettings->phone ?? null)<p>{{ $siteSettings->phone }}</p>@endif
            @if($siteSettings->address ?? null)<p class="mt-2 whitespace-pre-line">{{ $siteSettings->address }}</p>@endif
        </div>
    </div>
    <div class="border-t py-4 text-center text-xs text-slate-500">
        &copy; {{ date('Y') }} {{ $siteSettings->site_name ?? config('hub.site_name') }}
    </div>
</footer>
