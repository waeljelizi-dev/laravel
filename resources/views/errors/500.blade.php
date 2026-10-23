{{-- resources/views/errors/500.blade.php --}}

@extends('layouts.app')

@section('title', 'Server Error')

@section('content')

<div class="flex flex-col items-center justify-center py-24 text-center">

    <p class="text-8xl font-black text-gray-200 mb-0 leading-none">500</p>

    <h1 class="text-2xl font-bold text-gray-900 mt-2 mb-3">
        Something went wrong
    </h1>

    <p class="text-gray-500 text-sm max-w-sm mb-8">
        We're having some technical difficulties.
        Our team has been notified. Please try again in a moment.
    </p>

    <a href="{{ route('home') }}"
       class="bg-gray-900 text-white px-5 py-2.5 rounded-lg
              text-sm font-medium hover:bg-gray-700 transition-colors">
        Go home
    </a>

</div>

@endsection