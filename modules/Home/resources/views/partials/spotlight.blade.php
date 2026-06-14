@php
    use App\Support\HubMedia;
    $banner = ! empty($siteSettings->spotlight_banner) ? HubMedia::url('uploads/config/'.ltrim($siteSettings->spotlight_banner, '/')) : null;
    $primary = $hubConfig['primary_color'] ?? '#119A48';
@endphp
<section class="theme1-spotlight py-10 @if($banner) theme1-spotlight--has-banner @endif" @if($banner) style="background-image:url('{{ $banner }}')" @endif>
    <div class="max-w-7xl mx-auto px-4 theme1-spotlight-inner">
        <div class="grid lg:grid-cols-12 gap-8 items-start">
            <div class="lg:col-span-7">
                <div class="banner-headline text-slate-800 mb-4">
                    {!! $siteSettings->site_description ?? 'Search the Africa CDC Knowledge Hub for publications, guidelines, and evidence.' !!}
                </div>
                <form action="{{ route('search.landing') }}" method="get" class="theme1-spotlight-search" id="home-search-form">
                    <div class="flex rounded-lg overflow-hidden shadow-sm border-2 border-slate-200 bg-white">
                        <input type="search" name="term" class="flex-1 h-[52px] px-4 text-base border-0 focus:ring-2 focus:ring-primary outline-none" placeholder="Search publications, topics, authors…" value="{{ request('term') }}">
                        <button type="submit" class="h-[52px] px-6 text-white font-medium shrink-0" style="background: {{ $primary }}">
                            <i class="fa fa-search me-1"></i> Search
                        </button>
                    </div>
                </form>
            </div>
            @if($showHealthThemes ?? true)
                <div class="lg:col-span-5">
                    <div class="bg-white/90 backdrop-blur rounded-xl border border-slate-200 p-4 text-sm">
                        <p class="font-semibold text-slate-800 mb-2">Quick browse</p>
                        <div class="flex flex-wrap gap-2">
                            <a href="{{ route('search.landing') }}" class="px-3 py-1 rounded-full bg-emerald-50 text-emerald-800">All resources</a>
                            @foreach(($dataCategories ?? collect())->take(4) as $cat)
                                <a href="{{ route('search.landing', ['category' => $cat->id]) }}" class="px-3 py-1 rounded-full bg-slate-100 text-slate-700 hover:bg-emerald-50">{{ $cat->category_name }}</a>
                            @endforeach
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>
</section>
