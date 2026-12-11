{{-- resources/views/posts/show.blade.php --}}

@extends('layouts.app')

@section('title', $post->title)

@push('styles')
    {{-- Basic prose styling for post body --}}
    <style>
        .post-body { line-height: 1.8; }
        .post-body h1,
        .post-body h2,
        .post-body h3 { font-weight: 600; margin-top: 1.75rem; margin-bottom: .75rem; color: #111827; }
        .post-body h1 { font-size: 1.5rem; }
        .post-body h2 { font-size: 1.25rem; }
        .post-body h3 { font-size: 1.1rem; }
        .post-body p  { margin-bottom: 1.25rem; color: #374151; }
        .post-body ul,
        .post-body ol { margin: 1rem 0 1.25rem 1.5rem; color: #374151; }
        .post-body ul { list-style: disc; }
        .post-body ol { list-style: decimal; }
        .post-body li { margin-bottom: .4rem; }
        .post-body a  { color: #2563eb; text-decoration: underline; }
        .post-body blockquote {
            border-left: 4px solid #e5e7eb;
            padding: .5rem 1rem;
            margin: 1.25rem 0;
            color: #6b7280;
            font-style: italic;
        }
        .post-body code {
            background: #f3f4f6;
            padding: .15rem .35rem;
            border-radius: .25rem;
            font-size: .875rem;
            font-family: ui-monospace, monospace;
        }
        .post-body pre {
            background: #1f2937;
            color: #f9fafb;
            padding: 1rem 1.25rem;
            border-radius: .75rem;
            overflow-x: auto;
            margin: 1.25rem 0;
            font-size: .875rem;
        }
        .post-body pre code {
            background: none;
            padding: 0;
            color: inherit;
        }
        .post-body img {
            border-radius: .75rem;
            margin: 1.25rem 0;
            max-width: 100%;
        }
        .post-body hr {
            border: none;
            border-top: 1px solid #e5e7eb;
            margin: 2rem 0;
        }
    </style>
@endpush

@section('content')

    {{-- ── Back link ────────────────────────────────────────────── --}}
    <div class="mb-6">
        <a href="{{ route('posts.index') }}"
           class="inline-flex items-center gap-1.5 text-sm text-gray-500
                  hover:text-gray-800 transition-colors">
            <i class="ti ti-arrow-left" aria-hidden="true"></i>
            All Posts
        </a>
    </div>

    <article>

        {{-- ── Cover image ──────────────────────────────────────── --}}
        @if($post->cover_image)
            <div class="mb-8 rounded-2xl overflow-hidden">
                <img
                    src="{{ $post->cover_image_url }}"
                    alt="{{ $post->cover_image_alt ?? $post->title }}"
                    class="w-full max-h-96 object-cover"
                >
            </div>
        @endif

        {{-- ── Meta row: category + tags + reading time ───────────── --}}
        <div class="flex flex-wrap items-center gap-2 mb-4">

            {{-- Category --}}
            @if($post->category)
                <span class="text-xs font-semibold px-3 py-1 rounded-full"
                      style="background-color: {{ $post->category->color }}20;
                             color: {{ $post->category->color }};">
                    {{ $post->category->name }}
                </span>
            @endif

            {{-- Tags --}}
            @foreach($post->tags as $tag)
                <span class="text-xs px-2.5 py-1 bg-gray-100
                             text-gray-600 rounded-full">
                    {{ $tag->name }}
                </span>
            @endforeach

            <span class="text-xs text-gray-400 ml-auto">
                {{ $post->reading_time_label }}
            </span>

        </div>

        {{-- ── Title ───────────────────────────────────────────────── --}}
        <h1 class="text-3xl font-bold text-gray-900 leading-tight mb-6">
            {{ $post->title }}
        </h1>

        {{-- ── Author + date + stats ───────────────────────────────── --}}
        <div class="flex items-center justify-between mb-8 pb-6
                    border-b border-gray-200">


            
            {{-- Author info --}}
            <div class="flex items-center gap-3">
                @php
                    $username = $post->author->profile->username
                        ? $post->author->profile?->username
                        : null;

                    $profileUrl = $username
                        ? route('profile.show', $username)
                        : '#';

                @endphp
                <a href="{{ $profileUrl }}"
                    class="flex items-center gap-3 hover:opacity-80 transition-opacity">
                    <img
                        src="{{ $post->author->avatar_url }}"
                        alt="{{ $post->author->name }}"
                        class="w-10 h-10 rounded-full object-cover border border-gray-200"
                    >
                    <div>
                        <p class="text-sm font-semibold text-gray-900">
                            {{ $post->author->name }}
                        </p>
                        <p class="text-xs text-gray-400">
                            @if($post->author->profile?->username)
                                &commat;{{ $post->author->profile->username }} ·
                            @endif
                            {{ $post->published_at?->format('M d, Y') ?? 'Not published yet' }}
                        </p>
                    </div>
                </a>
            </div>

            {{-- Stats --}}
            <div class="flex items-center gap-4 text-sm text-gray-400">

                <span class="flex items-center gap-1.5">
                    <i class="ti ti-eye" aria-hidden="true"></i>
                    {{ number_format($post->views_count) }}
                </span>

                <span class="flex items-center gap-1.5">
                    <i class="ti ti-message" aria-hidden="true"></i>
                    {{ $post->approvedComments->count() }}
                </span>
                {{-- Post --}}
                <x-like-button
                    :action="route('posts.like', $post)"
                    :liked="$likedPost"
                    :count="$post->likes_count" />
                <x-bookmark-button
                    :action="route('posts.bookmark', $post)"
                    ::bookmarked="$bookmared"
                />

                {{-- Actions for post owner / admin --}}
                @can('update', $post)
                    <a href="{{ route('posts.edit', $post) }}"
                       class="flex items-center gap-1 text-blue-500
                              hover:text-blue-700 transition-colors">
                        <i class="ti ti-edit" aria-hidden="true"></i>
                        Edit
                    </a>
                @endcan
                @can('delete', $post)
                    <form 
                        action="{{ route('posts.destroy', $post)}}"
                        method="POST"
                        onsubmit="return confirm('Delete this post?')"
                    >
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                            class="flex items-center gap-1 text-red-400 
                                hover:text-red-600 transition-colors text-sm">
                            <i class="ti ti-trash" aria-hidden="true"></i>
                            Delete
                        </button>
                    </form>

                @endcan
            </div>

        </div>

        {{-- ── Post body ────────────────────────────────────────────── --}}
        <div class="post-body max-w-none mb-12">
            {!! $post->body !!}
            {{--
                We use {!! !!} here because the body comes from our
                own trusted editors — not from anonymous user input.
                If you add a WYSIWYG editor later, sanitize the HTML
                before storing it (e.g. with HTMLPurifier).
            --}}
        </div>

        {{-- ── Author card ──────────────────────────────────────────── --}}
        <div class="bg-gray-50 border border-gray-200 rounded-2xl p-6 mb-12">
            <div class="flex items-start gap-4">
                <img
                    src="{{ $post->author->avatar_url }}"
                    alt="{{ $post->author->name }}"
                    class="w-14 h-14 rounded-full object-cover
                           border border-gray-200 flex-shrink-0"
                >
                <div class="flex-1 min-w-0">
                    <p class="font-semibold text-gray-900">
                        {{ $post->author->name }}
                    </p>
                    @if($post->author->profile?->username)
                        <p class="text-sm text-gray-400 mb-2">
                            &commat;{{ $post->author->profile->username }}
                        </p>
                    @endif
                    @if($post->author->profile?->bio)
                        <p class="text-sm text-gray-600 leading-relaxed">
                            {{ $post->author->profile->bio }}
                        </p>
                    @endif

                    {{-- Social links --}}
                    @if($post->author->profile)
                        <div class="flex items-center gap-3 mt-3">
                            @if($post->author->profile->twitter)
                                <a href="https://twitter.com/{{ $post->author->profile->twitter }}"
                                   target="_blank" rel="noopener"
                                   class="text-gray-400 hover:text-blue-400 transition-colors">
                                    <i class="ti ti-brand-twitter text-lg" aria-hidden="true"></i>
                                </a>
                            @endif
                            @if($post->author->profile->github)
                                <a href="https://github.com/{{ $post->author->profile->github }}"
                                   target="_blank" rel="noopener"
                                   class="text-gray-400 hover:text-gray-900 transition-colors">
                                    <i class="ti ti-brand-github text-lg" aria-hidden="true"></i>
                                </a>
                            @endif
                            @if($post->author->profile->website)
                                <a href="{{ $post->author->profile->website_url }}"
                                   target="_blank" rel="noopener"
                                   class="text-gray-400 hover:text-gray-900 transition-colors">
                                    <i class="ti ti-world text-lg" aria-hidden="true"></i>
                                </a>
                            @endif
                        </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- ── Related posts ────────────────────────────────────────── --}}
        @if($related->isNotEmpty())
            <div class="mb-12">
                <h2 class="text-xl font-semibold text-gray-900 mb-5">
                    Related Posts
                </h2>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    @foreach($related as $relatedPost)
                        <x-post-card :post="$relatedPost" />
                    @endforeach
                </div>
            </div>
        @endif

        {{-- ── Comments ─────────────────────────────────────────────── --}}
        @if($post->allow_comments)

            <div id="comments" class="mb-12">

                <h2 class="text-xl font-semibold text-gray-900 mb-6">
                    Comments
                    <span class="text-base font-normal text-gray-400 ml-2">
                        ({{ $post->approvedComments->count() }})
                    </span>
                </h2>

                {{-- Comment form --}}
                @auth
                    <form
                        action="{{ route('comments.store', $post) }}"
                        method="POST"
                        class="mb-8"
                    >
                        @csrf

                        <div class="flex gap-3">
                            <img
                                src="{{ auth()->user()->avatar_url }}"
                                alt="{{ auth()->user()->name }}"
                                class="w-9 h-9 rounded-full object-cover
                                       flex-shrink-0 mt-1 border border-gray-200"
                            >
                            <div class="flex-1">
                                <textarea
                                    name="body"
                                    rows="3"
                                    placeholder="Share your thoughts..."
                                    class="form-input resize-none
                                           @error('body') border-red-500 @enderror"
                                    required
                                >{{ old('body') }}</textarea>

                                @error('body')
                                    <p class="form-error">{{ $message }}</p>
                                @enderror

                                <div class="flex justify-end mt-2">
                                    <button
                                        type="submit"
                                        class="bg-gray-900 text-white px-4 py-2
                                               rounded-lg text-sm font-medium
                                               hover:bg-gray-700 transition-colors"
                                    >
                                        Post comment
                                    </button>
                                </div>
                            </div>
                        </div>

                    </form>
                @else
                    <div class="mb-8 p-4 bg-gray-50 border border-gray-200
                                rounded-xl text-sm text-center text-gray-500">
                        <a href="{{ route('login') }}"
                           class="text-blue-600 hover:underline font-medium">
                            Sign in
                        </a>
                        to join the conversation.
                    </div>
                @endauth

                {{-- Comment list --}}
                @forelse($post->approvedComments as $comment)

                    <div class="flex gap-3 mb-6" id="comment-{{ $comment->id }}">

                        {{-- Avatar --}}
                        <img
                            src="{{ $comment->author->avatar_url }}"
                            alt="{{ $comment->author->name }}"
                            class="w-9 h-9 rounded-full object-cover
                                   flex-shrink-0 border border-gray-200"
                        >

                        <div class="flex-1 min-w-0">

                            {{-- Comment header --}}
                            <div class="flex items-center gap-2 mb-1">
                                <span class="text-sm font-semibold text-gray-900">
                                    {{ $comment->author->name }}
                                </span>
                                <span class="text-xs text-gray-400">
                                    {{ $comment->created_at->diffForHumans() }}
                                </span>
                            </div>

                            {{-- Comment body --}}
                            <p class="text-sm text-gray-700 leading-relaxed">
                                {{ $comment->body }}
                            </p>

                            {{-- Reply count --}}
                            @if($comment->replies_count > 0)
                                <p class="text-xs text-gray-400 mt-2">
                                    {{ $comment->replies_count }}
                                    {{ Str::plural('reply', $comment->replies_count) }}
                                </p>
                            @endif
                            
                            {{-- Inside the @forelse comment loop --}}
                            <x-like-button
                                :action="route('comments.like', $comment)"
                                :liked="$likedCommentIds->contains($comment->id)"
                                :count="$comment->likes_count"
                            />

                            {{-- Delete button for owner or admin --}}
                            @if(auth()->check() &&
                                ($comment->user_id === auth()->id() || auth()->user()->is_admin))
                                <form
                                    action="{{ route('comments.destroy', $comment) }}"
                                    method="POST"
                                    class="inline"
                                    onsubmit="return confirm('Delete this comment?')"
                                >
                                    @csrf
                                    @method('DELETE')
                                    <button
                                        type="submit"
                                        class="text-xs text-red-400 hover:text-red-600
                                               transition-colors mt-1"
                                    >
                                        Delete
                                    </button>
                                </form>
                            @endif

                        </div>

                    </div>

                @empty

                    <div class="text-center py-10 text-gray-400">
                        <i class="ti ti-messages text-4xl mb-2 block"
                           aria-hidden="true"></i>
                        <p class="text-sm">No comments yet. Be the first!</p>
                    </div>

                @endforelse

            </div>

        @endif

    </article>

@endsection