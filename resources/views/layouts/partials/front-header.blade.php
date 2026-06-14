@php
    $logoPx = in_array($logoScale ?? 80, [40,50,60,70,80,100,120]) ? ($logoScale ?? 80) : 80;
    $navColored = ($navStyle ?? 'colored') !== 'light';
@endphp
<header id="header" class="sticky top-0 z-40 border-b {{ $navColored ? 'nav-colored' : 'bg-white border-slate-200' }}">
    <div class="max-w-7xl mx-auto px-4">
        <div class="flex items-center gap-4 py-2">
            <a href="{{ route('home') }}" class="flex items-center shrink-0">
                @if($logoUrl ?? null)
                    <img src="{{ $logoUrl }}" alt="{{ $siteSettings->site_name ?? 'Knowledge Hub' }}" class="{{ ($siteSettings->header_logo_inverse ?? false) ? 'logo-inverse' : '' }}" style="max-height: {{ $logoPx }}px; width: auto;">
                @else
                    <span class="font-semibold site-name-text text-lg">{{ $siteSettings->site_name ?? config('hub.site_name') }}</span>
                @endif
            </a>

            <div class="flex-1 hidden lg:flex justify-center" id="khub-theme1-nav">
                @include('layouts.partials.nav-linkedin')
            </div>

            <div class="flex items-center gap-2 ms-auto">
                <a href="{{ url('/login') }}" class="hidden md:inline-flex text-sm px-3 py-1.5 rounded-lg border border-current opacity-90 hover:opacity-100">Log in</a>
                <a href="{{ url('/register') }}" class="text-sm px-3 py-1.5 rounded-lg bg-white text-primary font-medium shadow-sm hover:bg-slate-50">Sign up</a>
                <button type="button" class="lg:hidden p-2" onclick="document.getElementById('mobile-nav').classList.toggle('hidden')" aria-label="Menu">
                    <i class="fa fa-bars"></i>
                </button>
            </div>
        </div>

        <div id="mobile-nav" class="lg:hidden hidden pb-3 border-t border-white/20">
            @include('layouts.partials.nav-linkedin')
        </div>
    </div>
</header>
