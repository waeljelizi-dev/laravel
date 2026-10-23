{{-- resources/views/errors/403.blade.php --}}

@extends('layouts.app')

@section('title', 'Access Denied')

@section('content')

<div class="flex flex-col items-center justify-center py-24 text-center">

    <div class="w-16 h-16 bg-red-50 rounded-full flex items-center
                justify-center mb-6">
        <i class="ti ti-lock text-3xl text-red-400" aria-hidden="true"></i>
    </div>

    <p class="text-8xl font-black text-gray-200 mb-0 leading-none">403</p>

    <h1 class="text-2xl font-bold text-gray-900 mt-2 mb-3">
        Access denied
    </h1>

    <p class="text-gray-500 text-sm max-w-sm mb-2">
        {{ $exception->getMessage() ?: "You don't have permission to view this page." }}
    </p>

    <p class="text-gray-400 text-xs mb-8">
        If you think this is a mistake, please contact support.
    </p>

    <div class="flex items-center gap-3">
        @auth
            <a href="{{ route('dashboard') }}"
               class="bg-gray-900 text-white px-5 py-2.5 rounded-lg
                      text-sm font-medium hover:bg-gray-700 transition-colors">
                Go to dashboard
            </a>
        @else
            <a href="{{ route('login') }}"
               class="bg-gray-900 text-white px-5 py-2.5 rounded-lg
                      text-sm font-medium hover:bg-gray-700 transition-colors">
                Sign in
            </a>
        @endauth

        <a href="{{ route('home') }}"
           class="border border-gray-300 text-gray-600 px-5 py-2.5
                  rounded-lg text-sm font-medium hover:bg-gray-50
                  transition-colors">
            Go home
        </a>
    </div>

</div>

@endsection