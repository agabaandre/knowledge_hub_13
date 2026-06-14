<nav class="bg-white rounded-xl border border-gray-200 p-3 space-y-1 text-sm">
    <a href="{{ url('/') }}" class="block rounded-lg px-3 py-2 hover:bg-gray-50">Overview</a>
    <a href="{{ route('publications.index') }}" class="block rounded-lg px-3 py-2 hover:bg-gray-50">My publications</a>
    <a href="{{ route('search.landing') }}" class="block rounded-lg px-3 py-2 hover:bg-gray-50">Saved searches</a>
    <a href="{{ route('admin.dashboard') }}" class="block rounded-lg px-3 py-2 hover:bg-gray-50">Admin</a>
</nav>
