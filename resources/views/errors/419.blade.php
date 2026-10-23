{{-- resources/views/errors/419.blade.php --}}

@extends('layouts.app')

@section('title', 'Session Expired')

@section('content')

<div class="flex flex-col items-center justify-center py-24 text-center">

    <div class="w-16 h-16 bg-yellow-50 rounded-full flex items-center
                justify-center mb-6">
        <i class="ti ti-clock-x text-3xl text-yellow-400"
           aria-hidden="true"></i>
    </div>

    <h1 class="text-2xl font-bold text-gray-900 mb-3">
        Session expired
    </h1>

    <p class="text-gray-500 text-sm max-w-sm mb-8">
        Your session has expired for security reasons.
        Please go back and try again.
    </p>

    <button
        onclick="history.back()"
        class="bg-gray-900 text-white px-5 py-2.5 rounded-lg
               text-sm font-medium hover:bg-gray-700 transition-colors"
    >
        Go back and retry
    </button>

</div>

@endsection