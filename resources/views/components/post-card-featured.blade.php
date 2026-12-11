{{-- resources/views/components/post-card-featured.blade.php --}}

@props(['post', 'bookmarkedIds' => null])

<article class="bg-white relative rounded-xl border border-blue-200 overflow-hidden
                hover:shadow-md transition-all duration-200 flex flex-col
                md:flex-col">

    {{-- Cover image --}}
    <a href="{{ route('posts.show', $post) }}"
       class="block md:w-full flex-shrink-0">
        @if($post->cover_image)
            <img
                src="{{ $post->cover_image_url }}"
                alt="{{ $post->cover_image_alt ?? $post->title }}"
                class="w-full h-48 md:h-full object-cover"
            >
        @else
            <div class="block w-full h-48 md:w-full bg-gradient-to-br
                        from-blue-50 to-blue-100 flex items-center justify-center">
                <i class="ti ti-star text-4xl text-blue-300" aria-hidden="true"></i>
            </div>
        @endif
        @auth
            @if($bookmarkedIds !== null)
                <div class="absolute top-3 right-3 z-10 bg-white/90 rounded-full
                            w-8 h-8 flex items-center justify-center shadow-sm">
                    <x-bookmark-button
                        :action="route('posts.bookmark', $post)"
                        :bookmarked="$bookmarkedIds->contains($post->id)" />
                </div>
            @endif
        @endauth
    </a>

    {{-- Content --}}
    <div class="p-5 flex flex-col flex-1">

        {{-- Featured badge + reading time --}}
        <div class="flex items-center justify-between mb-3">
            <span class="text-xs font-semibold px-2.5 py-1 rounded-full
                         bg-blue-50 text-blue-600">
                ⭐ Featured
            </span>
            <span class="text-xs text-gray-400">
                {{ $post->reading_time_label }}
            </span>
        </div>

        {{-- Title --}}
        <h2 class="text-lg font-bold text-gray-900 mb-2 leading-snug">
            <a href="{{ route('posts.show', $post) }}"
               class="hover:text-blue-600 transition-colors line-clamp-2">
                {{ $post->title }}
            </a>
        </h2>

        {{-- Excerpt --}}
        <p class="text-sm text-gray-500 line-clamp-3 flex-1 leading-relaxed">
            {{ $post->excerpt_or_body }}
        </p>

        {{-- Footer --}}
        <div class="flex items-center justify-between mt-4 pt-4
                    border-t border-gray-100">

            @if($post->relationLoaded('author') && $post->author)
                <div class="flex items-center gap-2">
                    <img
                        src="{{ $post->author->avatar_url }}"
                        alt="{{ $post->author->name }}"
                        class="w-6 h-6 rounded-full object-cover"
                    >
                    <span class="text-xs text-gray-600 font-medium">
                        {{ $post->author->name }}
                    </span>
                </div>
            @endif

            <div class="flex items-center gap-3 text-xs text-gray-400">
                @if($post->published_at)
                    <span>{{ $post->published_at->format('M d, Y') }}</span>
                @endif
                <span class="flex items-center gap-1">
                    <i class="ti ti-eye" aria-hidden="true"></i>
                    {{ number_format($post->views_count) }}
                </span>
                <span class="flex items-center gap-1.5">
                    <i class="ti ti-heart text-gray-400" aria-hidden="true"></i>
                    {{ number_format($post->likes_count)}}
                </span>
            </div>

        </div>

    </div>

</article>