@extends('layouts.app')

@section('title','All Posts')

@section('content')
    <div class="mb-6 flex items-center justify-between">
        <h1 class="text-2xl font-semibold text-gray-900">All Posts</h1>
    </div>
    
    {{-- Search and filters --}}
    <form method="GET" action="{{ route('posts.index') }}"
            class="flex gap-3 mb-8 flex-wrap">
        {{-- <input 
            type="text"
            name="search"
            value="{{ request('search') }}"
            placeholder="Search posts.."
            class="form-input flex-1 min-w-0"
        /> --}}

        <select name="category" class="form-input w-auto">
            <option value="">All categories</option>
            @foreach(\App\Models\Category::ordered()->get() as $category)
                <option value="{{$category->id}}"
                        {{ request('category') == $category->id ? 'selected' : '' }}>
                    {{$category->name}}    
                </option>
            @endforeach
        </select>

        <select name="sort" class="form-input w-auto">
            <option value="latest"  {{ request('sort') === 'latest'  ? 'selected': '' }}>Latest</option>
            <option value="popular" {{ request('sort') === 'popular' ? 'selected': '' }}>Most popular</option>
            <option value="oldest"  {{ request('sort') === 'oldest'  ? 'selected': '' }}>Oldest</option>
        </select>

        <button type="submit"
                class="cursor-pointer bg-gray-900 text-white px-4 py-2 rounded-lg
                        text-sm font-medium hover:bg-gray-700 transition-colors">
            Filter
        </button>

        @if(request()->hasAny(['search', 'category', 'sort']))
            <a href="{{ route('posts.index') }}"
                class="border border-gray-300 text-gray-600 px-4 py-2
                       rounded-lg text-sm hover:bg-gray-50 transition-colors">
                Clear
            </a>
        @endif
    </form>

     {{-- Posts grid--}}
    <div class="posts-grid">
        @forelse($posts as $post)
            <x-dynamic-component
                :component="$post->is_featured ? 'post-card-featured': 'post-card'"
                :post="$post"
                :bookmarked-ids="$bookmarkedIds"
            />
        @empty
            <div class="col-span-3 text-center py-16">
                <i class="ti ti-article-off text-5xl text-gray-200"
                    aria-hidden="true"></i>
                <p class="text-gray-500 mt-4 font-medium">No posts found</p>
                @if(request()->hasAny([{{-- 'search', --}} 'category']))
                    <a href="{{ route('posts.index') }}"
                        class="text-sm text-blue-600 hover:underline mt-2 inline-block">
                        Clear filters
                    </a>
                @endif
            </div>
        @endforelse
    </div>
   
    {{-- pagination--}}
    @if($posts->hasPages())
        <div class="mt-8">{{$posts->links()}}</div>
    @endif

@endsection