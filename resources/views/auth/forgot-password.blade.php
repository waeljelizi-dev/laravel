{{-- resources/views/auth/forgot-password.blade.php --}}

@extends('layouts.auth')

@section('title', 'Reset Password')

@section('content')

    {{-- Status after email sent --}}
    @if(session('status'))
        <div class="mb-4 p-3 bg-green-50 border border-green-200
                    text-green-700 text-sm rounded-lg">
            {{ session('status') }}
        </div>
    @endif

    <h1 class="text-2xl font-semibold text-gray-900 mb-2">Reset password</h1>
    <p class="text-gray-500 text-sm mb-8">
        Enter your email and we'll send you a reset link.
    </p>

    <form action="{{ route('password.email') }}" method="POST" novalidate>
        @csrf

        <div class="mb-6">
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

        <x-button type="submit" class="w-full justify-center">
            Send reset link
        </x-button>

    </form>

    <p class="text-center text-sm text-gray-500 mt-6">
        Remember your password?
        <a href="{{ route('login') }}" class="text-blue-600 hover:underline">
            Back to login
        </a>
    </p>

@endsection