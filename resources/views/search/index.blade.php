{{-- resources/views/search/index.blade.php --}}

@extends('layouts.app')

@section('title', $term !== '' ? 'Search: ' . $term : 'Search')

@section('content')

<div class="mb-6">
    <h1 class="text-2xl font-bold text-gray-900">Search</h1>
</div>

<form method="GET" action="{{ route('search') }}" class="flex gap-3 mb-8 flex-wrap">
    <input type="search" name="q" value="{{ $term }}" autofocus
           placeholder="Search posts…" minlength="2" maxlength="100"
           class="form-input flex-1 min-w-0">

    <select name="category" class="form-input w-auto">
        <option value="">All categories</option>
        @foreach($categories as $category)
            <option value="{{ $category->id }}"
                    {{ request('category') == $category->id ? 'selected' : '' }}>
                {{ $category->name }}
            </option>
        @endforeach
    </select>

    <button type="submit"
            class="bg-gray-900 text-white px-4 py-2 rounded-lg text-sm font-medium
                   hover:bg-gray-700 transition-colors">
        Search
    </button>
</form>

@if($posts === null)

    <div class="text-center py-16 text-gray-400">
        <i class="ti ti-search text-5xl block mb-3" aria-hidden="true"></i>
        <p class="text-sm">Type at least 2 characters to search.</p>
    </div>

@elseif($posts->isEmpty())

    <div class="text-center py-16">
        <i class="ti ti-mood-empty text-5xl text-gray-200 block mb-3" aria-hidden="true"></i>
        <p class="text-gray-600 font-medium">No results for “{{ $term }}”</p>
        <p class="text-sm text-gray-400 mt-1">Try a different word, or remove the category filter.</p>
    </div>

@else

    <p class="text-sm text-gray-500 mb-5">
        {{ number_format($posts->total()) }}
        {{ Str::plural('result', $posts->total()) }} for “{{ $term }}”
    </p>

    <div class="posts-grid">
        @foreach($posts as $post)
            <x-post-card :post="$post" :bookmarked-ids="$bookmarkedIds" />
        @endforeach
    </div>

    @if($posts->hasPages())
        <div class="mt-8">{{ $posts->links() }}</div>
    @endif

@endif

@endsection