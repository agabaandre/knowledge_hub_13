<aside class="w-64 bg-gray-900 text-gray-100 flex-shrink-0 hidden md:flex md:flex-col">
    <div class="p-4 border-b border-gray-800">
        <a href="{{ route('admin.dashboard') }}" class="font-semibold text-white">{{ config('hub.site_name') }}</a>
        <p class="text-xs text-gray-400 mt-1">Administration</p>
    </div>
    <nav class="flex-1 p-3 space-y-1 text-sm">
        <a href="{{ route('admin.dashboard') }}" class="block rounded-lg px-3 py-2 hover:bg-gray-800 {{ request()->routeIs('admin.dashboard') ? 'bg-gray-800 text-white' : 'text-gray-300' }}">Dashboard</a>
        <a href="{{ route('admin.ai-settings.edit') }}" class="block rounded-lg px-3 py-2 hover:bg-gray-800 {{ request()->routeIs('admin.ai-settings.*') ? 'bg-gray-800 text-white' : 'text-gray-300' }}">AI Configuration</a>
        <a href="{{ route('search.landing') }}" class="block rounded-lg px-3 py-2 hover:bg-gray-800 text-gray-300">Search (frontend)</a>
        <a href="{{ route('publications.index') }}" class="block rounded-lg px-3 py-2 hover:bg-gray-800 text-gray-300">Publications</a>
    </nav>
</aside>
