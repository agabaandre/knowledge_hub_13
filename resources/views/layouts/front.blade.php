<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    @include('layouts.partials.head')
    <title>@yield('title', $siteSettings->site_name ?? config('hub.site_name'))</title>
    @stack('styles')
</head>
<body class="min-h-screen flex flex-col bg-[#f8f9fa] text-[#212529] antialiased kh-front">
    @include('layouts.partials.front-header')

    @unless($isHome ?? false)
        <div class="h-[72px]" aria-hidden="true"></div>
    @endunless

    <main id="content" class="flex-1 content front-bg">
        @include('layouts.partials.alerts')
        @yield('content')
    </main>

    @include('layouts.partials.front-footer')
    @include('layouts.partials.scripts')
    @stack('scripts')
</body>
</html>
