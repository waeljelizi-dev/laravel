{{-- resources/views/partials/navbar.blade.php --}}

<nav class="bg-white border-b border-gray-200">
    <div class="max-w-6xl mx-auto px-4">
        <div class="flex items-center justify-between h-16">

            {{-- Logo --}}
            <a href="{{ route('home') }}"
               class="text-lg font-bold text-gray-900">
                {{ config('app.name') }}
            </a>

            {{-- Navigation links --}}
            <div class="hidden md:flex items-center gap-6">
                <a href="{{ route('posts.index') }}"
                   class="text-sm text-gray-600 hover:text-gray-900
                          {{ request()->routeIs('posts.*') ? 'text-gray-900 font-medium' : '' }}">
                    Blog
                </a>
                @can('create',\App\Models\Post::class)
                    <a href="{{ route('posts.create') }}"
                        class="text-sm transition-colors
                            {{request()->routeIs('posts.create') ? 'text-gray-900 font-medium'
                                        :'text-gray-500 hover:text-gray-900' }}">
                        Write
                    </a>
                @endcan
                {{--@can('access-admin')--}}
                @can('moderate-content')
                    <a href="{{ route('admin.dashboard') }}"
                       class="text-sm text-red-600 hover:text-red-800 font-medium">
                        @if(auth()->user()->is_editor) Moderate @else Admin @endif
                    </a>
                @endcan
            </div>

            <form action="{{ route('search') }}" method="GET" class="hidden md:block">
                <div class="relative">
                    <i class="ti ti-search absolute left-3 top-1/2 -translate-y-1/2
                            text-gray-400 text-sm" aria-hidden="true"></i>
                    <input type="search" name="q" value="{{ request('q') }}"
                        placeholder="Search posts…" minlength="2" maxlength="100"
                        class="w-44 focus:w-64 transition-all border border-gray-200
                                rounded-lg pl-9 pr-3 py-1.5 text-sm
                                focus:outline-none focus:ring-2 focus:ring-blue-500
                                focus:border-transparent">
                </div>
            </form>

            {{-- Right side --}}
            <div class="flex items-center gap-3">
                @auth
                    {{-- Notification bell --}}
                    <a href="#" class="relative p-2 text-gray-500 hover:text-gray-700">
                        <i class="ti ti-bell text-xl" aria-hidden="true"></i>
                        @if(auth()->user()->unreadNotifications()->count() > 0)
                            <span class="absolute top-1 right-1 w-2 h-2
                                         bg-red-500 rounded-full"></span>
                        @endif
                    </a>

                    {{-- User dropdown --}}
                    <div class="relative" x-data="{ open: false }">
                        <button @click="open = !open"
                                class="flex items-center gap-2 p-1 rounded-lg
                                       hover:bg-gray-50 transition-colors">
                            <img src="{{ auth()->user()->avatar_url }}"
                                 alt="{{ auth()->user()->name }}"
                                 class="w-8 h-8 rounded-full object-cover">
                            <span class="text-sm font-medium text-gray-700 hidden md:block">
                                {{ auth()->user()->name }}
                            </span>
                            <i class="ti ti-chevron-down text-gray-400 text-sm"
                               aria-hidden="true"></i>
                        </button>

                        {{-- Dropdown menu --}}
                        <div x-show="open"
                             @click.outside="open = false"
                             x-transition
                             class="absolute right-0 mt-2 w-48 bg-white rounded-xl
                                    border border-gray-200 shadow-lg py-1 z-50">

                            <div class="px-4 py-2 border-b border-gray-100">
                                <p class="text-xs font-medium text-gray-900">
                                    {{ auth()->user()->name }}
                                </p>
                                <p class="text-xs text-gray-500">
                                    {{ auth()->user()->email }}
                                </p>
                            </div>

                            <a href="{{ route('dashboard') }}"
                               class="flex items-center gap-2 px-4 py-2 text-sm
                                      text-gray-700 hover:bg-gray-50">
                                <i class="ti ti-layout-dashboard" aria-hidden="true"></i>
                                Dashboard
                            </a>

                            <a href="{{ route('bookmarks.index') }}"
                                class="flex items-center gap-2 px-4 py-2 text-sm text-gray-700 
                                hover:bg-gray-50 transition-colors"
                                role="menuitem">
                                <i class="ti ti-bookmark" aria-hidden="true"></i>
                            Bookmarks
                            </a>

                            <a href="{{ route('profile.edit') }}"
                               class="flex items-center gap-2 px-4 py-2 text-sm text-gray-700 
                                hover:bg-gray-50 transition-colors">
                                <i class="ti ti-user" aria-hidden="true"></i>
                                Profile
                            </a>

                            <div class="border-t border-gray-100 mt-1">
                                <form action="{{ route('logout') }}" method="POST">
                                    @csrf
                                    <button type="submit"
                                            class="flex items-center gap-2 w-full
                                                   px-4 py-2 text-sm text-red-600
                                                   hover:bg-red-50 text-left">
                                        <i class="ti ti-logout" aria-hidden="true"></i>
                                        Sign out
                                    </button>
                                </form>
                            </div>

                        </div>
                    </div>

                @else
                    <a href="{{ route('login') }}"
                       class="text-sm text-gray-600 hover:text-gray-900">
                        Sign in
                    </a>
                    <a href="{{ route('register') }}"
                       class="text-sm bg-gray-900 text-white px-4 py-2
                              rounded-lg hover:bg-gray-700 transition-colors">
                        Get started
                    </a>
                @endauth
            </div>

        </div>
    </div>
</nav>