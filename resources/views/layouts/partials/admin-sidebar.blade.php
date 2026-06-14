<aside class="w-64 bg-secondary text-white flex-shrink-0 hidden md:flex md:flex-col min-h-screen">
    <div class="p-4 border-b border-white/10">
        <a href="{{ route('admin.dashboard') }}" class="font-semibold text-white">{{ $siteSettings->site_name ?? config('hub.site_name') }}</a>
        <p class="text-xs text-white/60 mt-1">Administration</p>
    </div>
    <nav class="flex-1 p-3 space-y-1 text-sm overflow-y-auto">
        <a href="{{ route('admin.dashboard') }}" class="block rounded-lg px-3 py-2 hover:bg-white/10 {{ request()->routeIs('admin.dashboard') ? 'bg-white/15' : '' }}"><i class="fa fa-th-large w-5 me-2"></i>Dashboard</a>

        <details class="group" @if(request()->is('admin/publications*')) open @endif>
            <summary class="cursor-pointer rounded-lg px-3 py-2 hover:bg-white/10 list-none"><i class="fa fa-file-alt w-5 me-2"></i>Publish</summary>
            <div class="ml-4 mt-1 space-y-1 text-white/90">
                <a href="{{ url('admin/publications/create') }}" class="block px-3 py-1.5 rounded hover:bg-white/10">Publish a resource</a>
                <a href="{{ url('admin/publications') }}" class="block px-3 py-1.5 rounded hover:bg-white/10">Manage resources</a>
                <a href="{{ url('admin/publications/pending') }}" class="block px-3 py-1.5 rounded hover:bg-white/10">Pending approval</a>
            </div>
        </details>

        <details class="group">
            <summary class="cursor-pointer rounded-lg px-3 py-2 hover:bg-white/10 list-none"><i class="fa fa-comments w-5 me-2"></i>Forums</summary>
            <div class="ml-4 mt-1 space-y-1"><a href="{{ route('forums.index') }}" class="block px-3 py-1.5 rounded hover:bg-white/10">View forums</a></div>
        </details>

        <details class="group">
            <summary class="cursor-pointer rounded-lg px-3 py-2 hover:bg-white/10 list-none"><i class="fa fa-users w-5 me-2"></i>Communities</summary>
            <div class="ml-4 mt-1 space-y-1"><a href="{{ route('communities.index') }}" class="block px-3 py-1.5 rounded hover:bg-white/10">Manage CoPs</a></div>
        </details>

        <a href="{{ route('admin.ai-settings.edit') }}" class="block rounded-lg px-3 py-2 hover:bg-white/10 {{ request()->routeIs('admin.ai-settings.*') ? 'bg-white/15' : '' }}"><i class="fa fa-robot w-5 me-2"></i>AI Configuration</a>

        <details class="group" @if(request()->is('admin/configure*') || request()->is('admin/storage*')) open @endif>
            <summary class="cursor-pointer rounded-lg px-3 py-2 hover:bg-white/10 list-none"><i class="fa fa-cog w-5 me-2"></i>Settings</summary>
            <div class="ml-4 mt-1 space-y-1">
                <a href="{{ url('admin/storage-management') }}" class="block px-3 py-1.5 rounded hover:bg-white/10">Storage management</a>
                <a href="{{ url('admin/configure') }}" class="block px-3 py-1.5 rounded hover:bg-white/10">System configurations</a>
                <a href="{{ route('admin.ai-settings.edit') }}" class="block px-3 py-1.5 rounded hover:bg-white/10">AI models</a>
                <a href="{{ url('admin/search-logs') }}" class="block px-3 py-1.5 rounded hover:bg-white/10">Search history</a>
            </div>
        </details>

        <a href="{{ route('search.landing') }}" class="block rounded-lg px-3 py-2 hover:bg-white/10 text-white/80"><i class="fa fa-external-link w-5 me-2"></i>View site</a>
    </nav>
</aside>
