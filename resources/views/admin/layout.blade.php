{{-- resources/views/admin/layout.blade.php --}}

<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Admin — @yield('title', 'Dashboard') — {{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3/dist/cdn.min.js"></script>
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/tabler-icons.min.css">
    @stack('styles')
</head>
<body class="h-full bg-gray-100 text-gray-900 antialiased">

    <div class="flex h-full">

        {{-- ── Sidebar ──────────────────────────────────────── --}}
        <aside class="w-56 bg-gray-900 text-white flex flex-col flex-shrink-0">

            {{-- Logo --}}
            <div class="px-5 py-4 border-b border-gray-800">
                <a href="{{ route('admin.dashboard') }}"
                   class="text-sm font-bold text-white">
                    {{ config('app.name') }}
                    <span class="text-red-400 text-xs font-normal ml-1">Admin</span>
                </a>
            </div>

            {{-- Navigation --}}
            <nav class="flex-1 px-3 py-4 space-y-0.5 overflow-y-auto">

                @php
                    $navItems = [
                        ['route' => 'admin.dashboard',         'icon' => 'ti-layout-dashboard', 'label' => 'Dashboard'],
                        ['route' => 'admin.posts.index',       'icon' => 'ti-article',          'label' => 'Posts'],
                        ['route' => 'admin.users.index',       'icon' => 'ti-users',            'label' => 'Users'],
                        ['route' => 'admin.comments.index',    'icon' => 'ti-message',          'label' => 'Comments'],
                        ['route' => 'admin.categories.index',  'icon' => 'ti-category',         'label' => 'Categories'],
                        ['route' => 'admin.tags.index',        'icon' => 'ti-tag',              'label' => 'Tags'],
                    ];
                @endphp

                @foreach($navItems as $item)
                    @if(in_array($item['label'], ['Users','Categories','Tags']))
                        @cannot('access-admin') @continue @endcannot
                    @endif
                    <a href="{{ route($item['route']) }}"
                       class="flex items-center gap-2.5 px-3 py-2 rounded-lg text-sm
                              transition-colors
                              {{ request()->routeIs($item['route'])
                                  ? 'bg-gray-800 text-white font-medium'
                                  : 'text-gray-400 hover:text-white hover:bg-gray-800' }}">
                        <i class="ti {{ $item['icon'] }} text-base" aria-hidden="true"></i>
                        {{ $item['label'] }}
                    </a>
                @endforeach

            </nav>

            {{-- Bottom links --}}
            <div class="px-3 py-3 border-t border-gray-800 space-y-0.5">

                <a href="{{ route('home') }}"
                   class="flex items-center gap-2.5 px-3 py-2 rounded-lg text-sm
                          text-gray-400 hover:text-white hover:bg-gray-800 transition-colors">
                    <i class="ti ti-arrow-left text-base" aria-hidden="true"></i>
                    Back to site
                </a>

                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit"
                            class="flex items-center gap-2.5 w-full px-3 py-2
                                   rounded-lg text-sm text-gray-400
                                   hover:text-red-400 hover:bg-gray-800
                                   transition-colors text-left">
                        <i class="ti ti-logout text-base" aria-hidden="true"></i>
                        Sign out
                    </button>
                </form>

            </div>

        </aside>

        {{-- ── Main content ─────────────────────────────────── --}}
        <div class="flex-1 flex flex-col min-w-0 overflow-hidden">

            {{-- Top bar --}}
            <header class="bg-white border-b border-gray-200 px-6 py-3
                           flex items-center justify-between flex-shrink-0">

                <h1 class="text-sm font-semibold text-gray-800">
                    @yield('title', 'Dashboard')
                </h1>

                <div class="flex items-center gap-3 text-sm text-gray-500">
                    <span>{{ auth()->user()->name }}</span>
                    <span class="text-xs bg-red-100 text-red-700 font-medium
                                 px-2 py-0.5 rounded-full">
                        {{ auth()->user()->role->label() }}
                    </span>
                </div>

            </header>

            {{-- Page content --}}
            <main class="flex-1 overflow-y-auto p-6">

                {{-- Flash messages --}}
                @include('partials.flash-messages')

                @yield('content')

            </main>

        </div>

    </div>

    @stack('scripts')

</body>
</html>