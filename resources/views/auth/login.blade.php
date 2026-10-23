{{-- resources/views/auth/login.blade.php --}}

@extends('layouts.auth')

@section('title', 'Sign in')

@section('content')

    {{-- Session status — after password reset or email verification --}}
    @if(session('status'))
        <div class="mb-4 p-3 bg-green-50 border border-green-200 text-green-700
                    text-sm rounded-lg">
            {{ session('status') }}
        </div>
    @endif

    <h1 class="text-2xl font-semibold text-gray-900 mb-2">Welcome back</h1>
    <p class="text-gray-500 text-sm mb-8">Sign in to your account</p>

    <form action="{{ route('login.store') }}" method="POST" novalidate>
        @csrf

        {{-- Email --}}
        <div class="mb-4">
            <label class="form-label" for="email">Email address</label>
            <input
                id="email"
                type="email"
                name="email"
                value="{{ old('email') }}"
                class="form-input @error('email') border-red-500 @enderror"
                autocomplete="username"
                autofocus
                required
            >
            @error('email')
                <p class="form-error">{{ $message }}</p>
            @enderror
        </div>

        {{-- Password --}}
        <div class="mb-4">
            <div class="flex items-center justify-between mb-1">
                <label class="form-label mb-0" for="password">Password</label>
                <a href="{{ route('password.request') }}"
                   class="text-xs text-blue-600 hover:underline">
                    Forgot password?
                </a>
            </div>
            <input
                id="password"
                type="password"
                name="password"
                class="form-input @error('password') border-red-500 @enderror"
                autocomplete="current-password"
                required
            >
            @error('password')
                <p class="form-error">{{ $message }}</p>
            @enderror
        </div>

        {{-- Remember me --}}
        <div class="flex items-center gap-2 mb-6">
            <input
                type="checkbox"
                id="remember"
                name="remember"
                class="rounded border-gray-300 text-blue-600"
                {{ old('remember') ? 'checked' : '' }}
            >
            <label for="remember" class="text-sm text-gray-600">
                Remember me for 30 days
            </label>
        </div>

        <x-button type="submit" class="w-full justify-center">
            Sign in
        </x-button>

    </form>

    <p class="text-center text-sm text-gray-500 mt-6">
        Don't have an account?
        <a href="{{ route('register') }}" class="text-blue-600 hover:underline">
            Create one
        </a>
    </p>

@endsection