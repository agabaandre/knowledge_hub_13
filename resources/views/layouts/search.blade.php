<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    @include('layouts.partials.head')
    <title>@yield('title', config('hub.site_name')) — Search</title>
</head>
<body class="bg-gray-50 text-gray-900 antialiased">
    @include('layouts.partials.site-header')

    <section class="bg-gradient-to-br from-emerald-700 to-emerald-900 py-16 px-4">
        <div class="max-w-5xl mx-auto">
            @hasSection('hero')
                @yield('hero')
            @else
                <div class="text-center">
                    <h1 class="text-3xl font-bold text-white">@yield('title', 'Search')</h1>
                </div>
            @endif
        </div>
    </section>

    <main class="max-w-6xl mx-auto px-4 py-8 -mt-8">
        @include('layouts.partials.alerts')
        @yield('content')
    </main>

    @include('layouts.partials.site-footer')
    @include('layouts.partials.scripts')
    @stack('scripts')
</body>
</html>
