{{-- resources/views/auth/verify-email.blade.php --}}

@extends('layouts.auth')

@section('title', 'Verify Email')

@section('content')

    <div class="text-center mb-6">
        <div class="w-16 h-16 bg-blue-50 rounded-full flex items-center
                    justify-center mx-auto mb-4">
            <i class="ti ti-mail text-3xl text-blue-500" aria-hidden="true"></i>
        </div>
        <h1 class="text-xl font-semibold text-gray-900 mb-2">
            Verify your email
        </h1>
        <p class="text-gray-500 text-sm">
            We sent a verification link to
            <strong class="text-gray-700">{{ auth()->user()->email }}</strong>.
            Click the link in that email to continue.
        </p>
    </div>

    {{-- Success message after resend --}}
    @if(session('status') === 'verification-link-sent')
        <div class="mb-4 p-3 bg-green-50 border border-green-200
                    text-green-700 text-sm rounded-lg">
            A new verification link has been sent to your email.
        </div>
    @endif

    {{-- Resend button --}}
    <form action="{{ route('verification.send') }}" method="POST">
        @csrf
        <x-button type="submit" variant="secondary" class="w-full justify-center">
            Resend verification email
        </x-button>
    </form>

    {{-- Logout link --}}
    <form action="{{ route('logout') }}" method="POST" class="mt-4">
        @csrf
        <button type="submit"
                class="w-full text-sm text-gray-500 hover:text-gray-700 text-center">
            Log out
        </button>
    </form>

@endsection