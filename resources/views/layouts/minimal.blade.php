<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    @include('layouts.partials.head')
    <title>@yield('title', config('hub.site_name'))</title>
</head>
<body class="bg-white text-gray-800 antialiased">
    <header class="border-b border-gray-200">
        <div class="max-w-3xl mx-auto px-4 py-4 flex items-center justify-between">
            <a href="{{ url('/') }}" class="font-semibold text-emerald-700">{{ $hubConfig['site_name'] ?? config('hub.site_name') }}</a>
            <nav class="text-sm text-gray-600 space-x-4">
                <a href="{{ route('search.landing') }}" class="hover:text-emerald-700">Search</a>
                <a href="{{ route('publications.index') }}" class="hover:text-emerald-700">Publications</a>
            </nav>
        </div>
    </header>

    <main class="max-w-3xl mx-auto px-4 py-10 prose prose-emerald max-w-none">
        @include('layouts.partials.alerts')
        @yield('content')
    </main>

    @include('layouts.partials.scripts')
    @stack('scripts')
</body>
</html>
