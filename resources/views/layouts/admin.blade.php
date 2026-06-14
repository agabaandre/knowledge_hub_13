<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    @include('layouts.partials.head')
    <title>@yield('title', config('hub.site_name')) — Admin</title>
</head>
<body class="bg-gray-100 text-gray-900 antialiased">
    <div class="min-h-screen flex">
        @include('layouts.partials.admin-sidebar')

        <div class="flex-1 flex flex-col min-w-0">
            @include('layouts.partials.admin-topbar')

            <main class="flex-1 p-6 overflow-auto">
                @include('layouts.partials.alerts')
                @yield('content')
            </main>
        </div>
    </div>

    @include('layouts.partials.scripts')
    @stack('scripts')
</body>
</html>
