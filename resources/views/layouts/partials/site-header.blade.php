<header class="bg-white border-b border-gray-200 sticky top-0 z-20">
    <div class="max-w-7xl mx-auto px-4 py-3 flex items-center justify-between">
        <a href="{{ url('/') }}" class="font-semibold text-emerald-700">{{ $hubConfig['site_name'] ?? config('hub.site_name') }}</a>
        <nav class="flex items-center gap-4 text-sm text-gray-600">
            <a href="{{ route('search.landing') }}" class="hover:text-emerald-700">Search</a>
            <a href="{{ route('publications.index') }}" class="hover:text-emerald-700">Publications</a>
            <a href="{{ route('admin.dashboard') }}" class="hover:text-emerald-700">Admin</a>
        </nav>
    </div>
</header>
