{{-- resources/views/auth/reset-password.blade.php --}}

@extends('layouts.auth')

@section('title', 'New Password')

@section('content')

    <h1 class="text-2xl font-semibold text-gray-900 mb-2">Set new password</h1>
    <p class="text-gray-500 text-sm mb-8">Choose a strong password.</p>

    <form action="{{ route('password.update') }}" method="POST" novalidate>
        @csrf

        {{-- Hidden token and email — required by Password::reset() --}}
        <input type="hidden" name="token" value="{{ $token }}">
        <input type="hidden" name="email" value="{{ $email }}">

        {{-- New password --}}
        <div class="mb-4">
            <label class="form-label" for="password">New password</label>
            <input
                id="password"
                type="password"
                name="password"
                class="form-input @error('password') border-red-500 @enderror"
                autocomplete="new-password"
                autofocus
                required
            >
            @error('password')
                <p class="form-error">{{ $message }}</p>
            @enderror
        </div>

        {{-- Confirm password --}}
        <div class="mb-6">
            <label class="form-label" for="password_confirmation">
                Confirm new password
            </label>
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
            Reset password
        </x-button>

    </form>

@endsection