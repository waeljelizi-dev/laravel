{{-- resources/views/bookmarks/index.blade.php --}}

@extends('layouts.app')

@section('title', 'Bookmarks')

@section('content')

<div class="mb-6">
    <h1 class="text-2xl font-bold text-gray-900">Bookmarks</h1>
    <p class="text-sm text-gray-500 mt-1">Your private reading list. Only you can see it.</p>
</div>

@php
    // Everything on this page is bookmarked by definition
    $bookmarkedIds = $posts->getCollection()->pluck('id');
@endphp

<div class="posts-grid">
    @forelse($posts as $post)

        <div>
            <x-post-card :post="$post" :bookmarked-ids="$bookmarkedIds" />

            {{-- Private note: this is the pivot column --}}
            <div x-data="{ editing: false }" class="mt-2 px-1">

                <div x-show="!editing" class="flex items-start justify-between gap-2">
                    @if($post->pivot->note)
                        <p class="text-xs text-gray-500 italic line-clamp-3">
                            “{{ $post->pivot->note }}”
                        </p>
                    @else
                        <p class="text-xs text-gray-300">No note</p>
                    @endif

                    <button type="button" @click="editing = true"
                            class="text-xs text-blue-600 hover:underline flex-shrink-0">
                        {{ $post->pivot->note ? 'Edit' : 'Add note' }}
                    </button>
                </div>

                <form x-show="editing" style="display: none;"
                      action="{{ route('bookmarks.note', $post) }}" method="POST"
                      class="space-y-2">
                    @csrf
                    @method('PATCH')

                    <textarea name="note" rows="2" maxlength="500"
                              placeholder="Why did you save this?"
                              class="form-input text-xs resize-none">{{ $post->pivot->note }}</textarea>

                    <div class="flex justify-end gap-3">
                        <button type="button" @click="editing = false"
                                class="text-xs text-gray-500 hover:text-gray-700">Cancel</button>
                        <button type="submit"
                                class="text-xs bg-gray-900 text-white px-3 py-1 rounded-lg
                                       hover:bg-gray-700">Save</button>
                    </div>
                </form>

            </div>
        </div>

    @empty

        <div class="col-span-3 text-center py-16">
            <i class="ti ti-bookmarks text-5xl text-gray-200 block mb-3" aria-hidden="true"></i>
            <p class="text-gray-500 font-medium">Nothing saved yet.</p>
            <a href="{{ route('posts.index') }}"
               class="text-sm text-blue-600 hover:underline mt-2 inline-block">
                Browse posts →
            </a>
        </div>

    @endforelse
</div>

@if($posts->hasPages())
    <div class="mt-8">{{ $posts->links() }}</div>
@endif

@endsection