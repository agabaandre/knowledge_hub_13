@php
    $browseActive = request()->is('records*') || request()->is('health-topics*') || request()->is('countries*');
    $discussionsActive = request()->is('forums*') || request()->is('communities*');
    $moreActive = request()->is('faqs*') || request()->is('courses*') || request()->is('publications/request-content');
@endphp
<ul class="flex flex-wrap items-center justify-center gap-1 kh-linkedin-nav list-none m-0 p-0">
    <li>
        <a href="{{ route('home') }}" class="kh-nav-item {{ request()->routeIs('home') && ! $browseActive && ! $discussionsActive ? 'active' : '' }}">
            @if($menuIconsEnabled ?? true)<i class="fa-regular fa-house kh-nav-icon"></i>@endif
            <span>Home</span>
        </a>
    </li>
    <li class="relative group">
        <button type="button" class="kh-nav-item {{ $browseActive ? 'active' : '' }}">
            @if($menuIconsEnabled ?? true)<i class="fa-regular fa-compass kh-nav-icon"></i>@endif
            <span>Browse</span>
        </button>
        <div class="hidden group-hover:block group-focus-within:block absolute left-0 top-full mt-1 w-64 bg-white rounded-lg shadow-lg border border-slate-200 py-2 z-50 text-sm text-slate-700">
            <a class="block px-4 py-2 hover:bg-slate-50" href="{{ route('health-topics.index') }}">Health Topics</a>
            @foreach ($dataCategories ?? [] as $category)
                <a class="block px-4 py-2 hover:bg-slate-50" href="{{ route('search.landing', ['category' => $category->id]) }}">{{ $category->category_name }}</a>
            @endforeach
            @if(($healthEmergencyTags ?? collect())->isNotEmpty())
                <div class="border-t my-2"></div>
                <p class="px-4 py-1 text-xs uppercase text-slate-400">Health emergencies</p>
                @foreach($healthEmergencyTags as $tag)
                    <a class="block px-4 py-2 hover:bg-slate-50" href="{{ route('search.landing', ['tag' => $tag->slug]) }}">{{ $tag->tag_text }}</a>
                @endforeach
            @endif
            <a class="block px-4 py-2 hover:bg-slate-50" href="{{ route('countries.index') }}">Member states</a>
        </div>
    </li>
    <li class="relative group">
        <button type="button" class="kh-nav-item {{ $discussionsActive ? 'active' : '' }}">
            @if($menuIconsEnabled ?? true)<i class="fa-regular fa-comments kh-nav-icon"></i>@endif
            <span>Discussions</span>
        </button>
        <div class="hidden group-hover:block absolute left-0 top-full mt-1 w-48 bg-white rounded-lg shadow-lg border py-2 z-50 text-sm">
            <a class="block px-4 py-2 hover:bg-slate-50" href="{{ route('forums.index') }}">Forums</a>
            <a class="block px-4 py-2 hover:bg-slate-50" href="{{ route('communities.index') }}">Communities</a>
        </div>
    </li>
    <li class="relative group">
        <button type="button" class="kh-nav-item {{ $moreActive ? 'active' : '' }}">
            @if($menuIconsEnabled ?? true)<i class="fa-regular fa-ellipsis kh-nav-icon"></i>@endif
            <span>More</span>
        </button>
        <div class="hidden group-hover:block absolute right-0 top-full mt-1 w-56 bg-white rounded-lg shadow-lg border py-2 z-50 text-sm">
            <p class="px-4 py-1 text-xs uppercase text-slate-400">Learning</p>
            <a class="block px-4 py-2 hover:bg-slate-50" href="{{ route('courses.index') }}">Courses</a>
            <a class="block px-4 py-2 hover:bg-slate-50" href="{{ route('home') }}#home-events">Events</a>
            <div class="border-t my-2"></div>
            <a class="block px-4 py-2 hover:bg-slate-50" href="{{ route('faqs.index') }}">FAQs</a>
            <a class="block px-4 py-2 hover:bg-slate-50" href="{{ route('content-request') }}">Content request</a>
            @foreach($staticLinks ?? [] as $link)
                <a class="block px-4 py-2 hover:bg-slate-50" href="{{ $link->link }}" @if($link->open_in_new_tab) target="_blank" rel="noopener" @endif>{{ $link->title }}</a>
            @endforeach
        </div>
    </li>
</ul>
