{{-- resources/views/layouts/app.blade.php --}}

<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', config('app.name')) — {{ config('app.name') }}</title>

    {{-- Vite — CSS and JS --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    {{-- Alpine.js — for dropdowns, transitions, dismiss --}}
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3/dist/cdn.min.js"></script>

    {{-- Tabler Icons --}}
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/tabler-icons.min.css">

    {{-- Page-specific styles --}}
    @stack('styles')

    {{-- SEO --}}
    @production
        <meta name="robots" content="index, follow">
    @else
        <meta name="robots" content="noindex, nofollow">
    @endproduction

</head>
<body class="h-full bg-gray-50 text-gray-900 antialiased flex flex-col">

    {{-- Navbar --}}
    @include('partials.navbar')

    {{-- Page layout — notification sidebar always on the right for logged-in users --}}
    <div class="flex-1 max-w-7xl w-full mx-auto px-4 py-8">
        @auth
            {{-- Two-column: content + notification sidebar --}}
            <div class="flex gap-8 items-start">

                <main class="flex-1 min-w-0 p-10">
                    @include('partials.flash-messages')
                    @yield('content')
                </main>

                <aside class="hidden lg:block w-72 flex-shrink-0">
                    <x-notification-sidebar :user="auth()->user()" />
                </aside>

            </div>
        @else
            {{-- Guest — full width, no sidebar --}}
            <main>
                @include('partials.flash-messages')
                @yield('content')
            </main>
        @endauth
    </div>

    {{-- Footer --}}
    @include('partials.footer')

    {{-- Page-specific scripts --}}
    @stack('scripts')

    {{-- Environment badge --}}
    @env(['local', 'staging'])
        <div class="fixed bottom-4 left-4 z-50">
            <span class="bg-gray-900 text-white text-xs font-mono
                         px-3 py-1.5 rounded-full shadow-lg opacity-70">
                {{ strtoupper(app()->environment()) }}
            </span>
        </div>
    @endenv

</body>
</html>