{{-- resources/views/home.blade.php --}}

@extends('layouts.app')

@section('title', 'Home')

@section('content')

    {{-- Hero --}}
    <div class="text-center py-16">

        <h1 class="text-4xl font-bold text-gray-900 mb-4">
            Welcome to {{ config('app.name') }}
        </h1>

        <p class="text-lg text-gray-500 mb-8 max-w-xl mx-auto">
            A place to read, write and share ideas about
            web development and Laravel.
        </p>

        <div class="flex items-center justify-center gap-3">

            <a href="{{ route('posts.index') }}"
               class="bg-gray-900 text-white px-6 py-2.5 rounded-lg
                      text-sm font-medium hover:bg-gray-700 transition-colors">
                Browse Posts
            </a>

            @guest
                <a href="{{ route('register') }}"
                   class="border border-gray-300 text-gray-700 px-6 py-2.5
                          rounded-lg text-sm font-medium hover:bg-gray-50
                          transition-colors">
                    Get started
                </a>
            @endguest

            @auth
                <a href="{{ route('dashboard') }}"
                   class="border border-gray-300 text-gray-700 px-6 py-2.5
                          rounded-lg text-sm font-medium hover:bg-gray-50
                          transition-colors">
                    My Dashboard
                </a>
            @endauth

        </div>

    </div>

    {{-- Latest posts --}}
    {{--@php
        $latest = \App\Models\Post::with('author.profile', 'category')
                                  ->withCount('comments')
                                  ->published()
                                  ->latest('published_at')
                                  ->take(6)
                                  ->get();
    @endphp--}}

    {{--@php
        // Inject the service — or better, pass from a controller
        $cacheService = app(\App\Services\CacheService::class);
        $latest = $cacheService->getLatestPosts(6);
    @endphp
    --}}
    @if($latest->isNotEmpty())

        <div class="mb-6 flex items-center justify-between">
            <h2 class="text-xl font-semibold text-gray-900">Latest Posts</h2>
            <a href="{{ route('posts.index') }}"
               class="text-sm text-blue-600 hover:underline">
                View all →
            </a>
        </div>

        <div class="posts-grid">
            @foreach($latest as $post)

                {{-- Switch to featured card for featured posts --}}
                <x-dynamic-component
                    :component="$post->is_featured ? 'post-card-featured' : 'post-card'"
                    :post="$post"
                />

            @endforeach
        </div>

    @endif

@endsection