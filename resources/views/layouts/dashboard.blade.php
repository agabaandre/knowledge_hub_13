<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    @include('layouts.partials.head')
    <title>@yield('title', config('hub.site_name')) — Dashboard</title>
</head>
<body class="bg-slate-50 text-gray-900 antialiased">
    @include('layouts.partials.site-header')

    <div class="max-w-7xl mx-auto px-4 py-8">
        <div class="mb-8">
            <h1 class="text-2xl font-semibold">@yield('page_heading', 'My Dashboard')</h1>
            @hasSection('page_subheading')
                <p class="text-gray-600 mt-1">@yield('page_subheading')</p>
            @endif
        </div>

        <div class="grid lg:grid-cols-4 gap-6">
            <aside class="lg:col-span-1">
                @include('layouts.partials.dashboard-nav')
            </aside>
            <section class="lg:col-span-3">
                @include('layouts.partials.alerts')
                @yield('content')
            </section>
        </div>
    </div>

    @include('layouts.partials.site-footer')
    @include('layouts.partials.scripts')
    @stack('scripts')
</body>
</html>
