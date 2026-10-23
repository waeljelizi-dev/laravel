{{-- resources/views/dashboard.blade.php --}}

@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')

<div class="max-w-4xl mx-auto">

    {{-- Flash messages --}}
    @include('partials.flash-messages')

    {{-- Welcome card --}}
    <div class="bg-white rounded-2xl border border-gray-200 p-8 mb-6">
        <div class="flex items-center gap-4">
            <img
                src="{{ auth()->user()->avatar_url }}"
                alt="{{ auth()->user()->name }}"
                class="w-16 h-16 rounded-full object-cover"
            >
            <div>
                <h1 class="text-2xl font-semibold text-gray-900">
                    Welcome back, {{ auth()->user()->name }}
                </h1>
                <p class="text-gray-500 text-sm mt-1">
                    {{ auth()->user()->email }}

                    @if(! auth()->user()->hasVerifiedEmail())
                        <span class="ml-2 text-xs text-yellow-600 bg-yellow-50
                                     border border-yellow-200 px-2 py-0.5 rounded-full">
                            Email not verified
                        </span>
                    @endif
                </p>
            </div>
        </div>

        @if(! auth()->user()->hasVerifiedEmail())
            <div class="mt-4 p-3 bg-yellow-50 border border-yellow-200
                        rounded-lg text-sm text-yellow-800">
                Your email is not verified.
                <form action="{{ route('verification.send') }}"
                      method="POST" class="inline">
                    @csrf
                    <button type="submit"
                            class="underline hover:no-underline ml-1">
                        Resend verification email
                    </button>
                </form>
            </div>
        @endif
    </div>

    {{-- Quick links --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <a href="{{ route('posts.index') }}"
           class="bg-white border border-gray-200 rounded-xl p-5
                  hover:border-blue-300 transition-colors">
            <i class="ti ti-article text-2xl text-blue-500" aria-hidden="true"></i>
            <h3 class="font-medium text-gray-900 mt-3">Browse Posts</h3>
            <p class="text-sm text-gray-500 mt-1">Read the latest articles</p>
        </a>

        @can('create', App\Models\Post::class)
        <a href="{{ route('posts.create') }}"
           class="bg-white border border-gray-200 rounded-xl p-5
                  hover:border-green-300 transition-colors">
            <i class="ti ti-edit text-2xl text-green-500" aria-hidden="true"></i>
            <h3 class="font-medium text-gray-900 mt-3">Write a Post</h3>
            <p class="text-sm text-gray-500 mt-1">Share your knowledge</p>
        </a>
        @endcan

        <a href="{{ route('profile.edit') }}"
           class="bg-white border border-gray-200 rounded-xl p-5
                  hover:border-purple-300 transition-colors">
            <i class="ti ti-user text-2xl text-purple-500" aria-hidden="true"></i>
            <h3 class="font-medium text-gray-900 mt-3">Edit Profile</h3>
            <p class="text-sm text-gray-500 mt-1">Update your information</p>
        </a>
    </div>

</div>

@endsection