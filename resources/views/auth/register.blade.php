{{-- resources/views/auth/register.blade.php --}}

@extends('layouts.auth')

@section('title', 'Create account')

@section('content')

    <h1 class="text-2xl font-semibold text-gray-900 mb-2">Create account</h1>
    <p class="text-gray-500 text-sm mb-8">Join us today</p>

    <form action="{{ route('register.store') }}" method="POST" novalidate>
        @csrf

        {{-- Name --}}
        <div class="mb-4">
            <label class="form-label" for="name">Full name</label>
            <input
                id="name"
                type="text"
                name="name"
                value="{{ old('name') }}"
                class="form-input @error('name') border-red-500 @enderror"
                autocomplete="name"
                autofocus
                required
            >
            @error('name')
                <p class="form-error">{{ $message }}</p>
            @enderror
        </div>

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
                required
            >
            @error('email')
                <p class="form-error">{{ $message }}</p>
            @enderror
        </div>

        {{-- Password --}}
        <div class="mb-4">
            <label class="form-label" for="password">Password</label>
            <input
                id="password"
                type="password"
                name="password"
                class="form-input @error('password') border-red-500 @enderror"
                autocomplete="new-password"
                required
            >
            <p class="text-xs text-gray-400 mt-1">Minimum 8 characters with letters and numbers</p>
            @error('password')
                <p class="form-error">{{ $message }}</p>
            @enderror
        </div>

        {{-- Confirm Password --}}
        <div class="mb-6">
            <label class="form-label" for="password_confirmation">Confirm password</label>
            <input
                id="password_confirmation"
                type="password"
                name="password_confirmation"
                class="form-input"
                autocomplete="new-password"
                required
            >
        </div>

        <x-button type="submit" class="w-full justify-center">
            Create account
        </x-button>

    </form>

    <p class="text-center text-sm text-gray-500 mt-6">
        Already have an account?
        <a href="{{ route('login') }}" class="text-blue-600 hover:underline">Sign in</a>
    </p>

@endsection