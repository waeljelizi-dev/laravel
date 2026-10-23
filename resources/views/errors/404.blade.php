{{-- resources/views/errors/404.blade.php --}}

@extends('layouts.app')

@section('title', 'Page Not Found')

@section('content')

<div class="flex flex-col items-center justify-center py-24 text-center">

    <p class="text-8xl font-black text-gray-200 mb-0 leading-none">404</p>

    <h1 class="text-2xl font-bold text-gray-900 mt-2 mb-3">
        Page not found
    </h1>

    <p class="text-gray-500 text-sm max-w-sm mb-8">
        The page you're looking for doesn't exist or has been moved.
    </p>

    <div class="flex items-center gap-3">
        <a href="{{ route('home') }}"
           class="bg-gray-900 text-white px-5 py-2.5 rounded-lg
                  text-sm font-medium hover:bg-gray-700 transition-colors">
            Go home
        </a>

        <a href="{{ route('posts.index') }}"
           class="border border-gray-300 text-gray-600 px-5 py-2.5
                  rounded-lg text-sm font-medium hover:bg-gray-50
                  transition-colors">
            Browse posts
        </a>
    </div>

</div>

@endsection