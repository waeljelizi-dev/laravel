{{-- resources/views/profile/show.blade.php --}}

@extends('layouts.app')

@section('title', $profile->username . '\'s Profile')

@section('content')

<div class="max-w-4xl mx-auto">

    {{-- ── Profile header card ─────────────────────────────── --}}
    <div class="bg-white border border-gray-200 rounded-2xl p-8 mb-8">

        <div class="flex flex-col md:flex-row items-start md:items-center gap-6">

            {{-- Avatar --}}
            <img
                src="{{ $profile->avatar_url }}"
                alt="{{ $profile->user->name }}"
                class="w-24 h-24 rounded-full object-cover
                       border-4 border-white shadow-md flex-shrink-0"
            >

            {{-- Info --}}
            <div class="flex-1 min-w-0">

                <div class="flex flex-wrap items-center gap-3 mb-1">

                    {{-- Name --}}
                    <h1 class="text-2xl font-bold text-gray-900">
                        {{ $profile->user->name }}
                    </h1>

                    {{-- Role badge --}}
                    <span class="text-xs font-medium px-2.5 py-1 rounded-full
                                 {{ $profile->user->role->color() === 'red'
                                     ? 'bg-red-50 text-red-600'
                                     : ($profile->user->role->color() === 'blue'
                                         ? 'bg-blue-50 text-blue-600'
                                         : 'bg-gray-100 text-gray-600') }}">
                        {{ $profile->user->role->label() }}
                    </span>

                    {{-- Follow button guests go to login page, ownder see Edit, others see Follow--}}
                    @guest
                        <a href="{{ route('login') }}"
                            class="text-xs bg-gray-900 text-white px-4 py-1.5 rounded-full
                            holver:bg-gray-700 cursor-pointer">Follow</a>
                    @endguest
                    @auth
                        @if(auth()->id() !== $profile->user_id)
                            <form action="{{ route('follow.toggle', $profile) }}" method="POST">
                                @csrf
                                <button type="submit"
                                        class="text-xs px-4 py-1.5 rounded-full transition-colors
                                            {{ $isFollowing
                                                ? 'cursor-pointer border border-gray-300 text-gray-700 hover:border-red-300 hover:text-red-600'
                                                : 'bg-gray-900 text-white hover:bg-gray-700 cursor-pointer' }}">
                                    {{ $isFollowing ? 'Following' : 'Follow' }}
                                </button>
                            </form>
                        @endif
                    @endauth
                    {{-- Edit button — only visible to the owner --}}
                    @if(auth()->id() === $profile->user_id)
                        <a href="{{ route('profile.edit') }}"
                           class="text-xs border border-gray-200 text-gray-600
                                  px-3 py-1 rounded-full hover:bg-gray-50
                                  transition-colors flex items-center gap-1">
                            <i class="ti ti-edit text-sm" aria-hidden="true"></i>
                            Edit profile
                        </a>
                    @endif

                </div>

                {{-- Username --}}
                <p class="text-gray-400 text-sm mb-3">
                    &commat;{{ $profile->username }}
                </p>

                {{-- Bio --}}
                @if($profile->bio)
                    <p class="text-gray-600 text-sm leading-relaxed mb-4 max-w-xl">
                        {{ $profile->bio }}
                    </p>
                @endif

                {{-- Meta info --}}
                <div class="flex flex-wrap items-center gap-4 text-sm text-gray-400">

                    @if($profile->location)
                        <span class="flex items-center gap-1.5">
                            <i class="ti ti-map-pin text-base" aria-hidden="true"></i>
                            {{ $profile->location }}
                        </span>
                    @endif

                    @if($profile->website)
                        <a href="{{ $profile->website_url }}"
                           target="_blank"
                           rel="noopener noreferrer"
                           class="flex items-center gap-1.5
                                  hover:text-blue-500 transition-colors">
                            <i class="ti ti-world text-base" aria-hidden="true"></i>
                            {{ parse_url($profile->website, PHP_URL_HOST) }}
                        </a>
                    @endif

                    <span class="flex items-center gap-1.5">
                        <i class="ti ti-calendar text-base" aria-hidden="true"></i>
                        Joined {{ $profile->user->created_at->format('M Y') }}
                    </span>

                </div>

                {{-- Social links --}}
                @if($profile->twitter || $profile->github || $profile->linkedin)
                    <div class="flex items-center gap-3 mt-4">

                        @if($profile->twitter)
                            <a href="https://twitter.com/{{ $profile->twitter }}"
                               target="_blank"
                               rel="noopener noreferrer"
                               class="text-gray-400 hover:text-blue-400
                                      transition-colors"
                               aria-label="Twitter">
                                <i class="ti ti-brand-twitter text-xl"
                                   aria-hidden="true"></i>
                            </a>
                        @endif

                        @if($profile->github)
                            <a href="https://github.com/{{ $profile->github }}"
                               target="_blank"
                               rel="noopener noreferrer"
                               class="text-gray-400 hover:text-gray-900
                                      transition-colors"
                               aria-label="GitHub">
                                <i class="ti ti-brand-github text-xl"
                                   aria-hidden="true"></i>
                            </a>
                        @endif

                        @if($profile->linkedin)
                            <a href="https://linkedin.com/in/{{ $profile->linkedin }}"
                               target="_blank"
                               rel="noopener noreferrer"
                               class="text-gray-400 hover:text-blue-600
                                      transition-colors"
                               aria-label="LinkedIn">
                                <i class="ti ti-brand-linkedin text-xl"
                                   aria-hidden="true"></i>
                            </a>
                        @endif

                    </div>
                @endif

            </div>

        </div>

        {{-- ── Stats row ────────────────────────────────────── --}}
        <div class="grid grid-cols-3 gap-4 mt-8 pt-6 border-t border-gray-100">

            <div class="text-center py-2">
                <p class="text-2xl font-bold text-gray-900">
                    {{ number_format($posts->total()) }}
                </p>
                <p class="text-xs text-gray-400 mt-1">
                    {{ Str::plural('Post', $posts->total()) }}
                </p>
            </div>

            <a href="{{ route('profile.followers', $profile) }}" 
                class="text-center py-2 border-x 
                    border-gray-100 hover:bg-gray-50 transition-colors">
                <p class="text-2xl font-bold text-gray-900">
                    {{ number_format($profile->follower_count) }}
                </p>
                <p class="text-xs text-gray-400 mt-1">Followers</p>
</a>

            <a href="{{ route('profile.following', $profile) }}" 
                class="text-center py-2 hover:bg-gray-50 transition-colors">
                <p class="text-2xl font-bold text-gray-900">
                    {{ number_format($profile->following_count) }}
                </p>
                <p class="text-xs text-gray-400 mt-1">Following</p>
            </a>

        </div>

    </div>

    {{-- ── Posts section ────────────────────────────────────── --}}
    <div>

        <h2 class="text-lg font-semibold text-gray-900 mb-5">
            Posts by {{ $profile->user->name }}
        </h2>

        <div class="posts-grid">
            @forelse($posts as $post)

                <x-dynamic-component
                    :component="$post->is_featured
                        ? 'post-card-featured'
                        : 'post-card'"
                    :post="$post"
                />

            @empty

                <div class="col-span-3 text-center py-16">
                    <i class="ti ti-writing text-5xl text-gray-200 block mb-3"
                       aria-hidden="true"></i>
                    <p class="text-gray-500 font-medium">No posts yet.</p>
                    @if(auth()->id() === $profile->user_id)
                        <a href="{{ route('posts.create') }}"
                           class="text-sm text-blue-600 hover:underline mt-2
                                  inline-block">
                            Write your first post →
                        </a>
                    @endif
                </div>

            @endforelse
        </div>

        {{-- Pagination --}}
        @if($posts->hasPages())
            <div class="mt-8">
                {{ $posts->links() }}
            </div>
        @endif

    </div>

</div>

@endsection