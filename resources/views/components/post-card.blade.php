{{-- resources/views/components/post-card.blade.php --}}

@props(['post', 'bookmarkedIds' => null])

<article class="bg-white relative rounded-xl border border-gray-200 overflow-hidden
                hover:border-gray-300 hover:shadow-sm transition-all duration-200
                flex flex-col">

    {{-- Cover image --}}
    @if($post->cover_image)
        <a href="{{ route('posts.show', $post) }}" class="block">
            <img
                src="{{ $post->cover_image_url }}"
                alt="{{ $post->cover_image_alt ?? $post->title }}"
                class="w-full h-48 object-cover"
            >
        </a>
    @else
        {{-- Placeholder when no cover image --}}
        <a href="{{ route('posts.show', $post) }}"
           class="block w-full h-48 bg-gradient-to-br
                  from-gray-100 to-gray-200 flex items-center justify-center">
            <i class="ti ti-article text-4xl text-gray-300" aria-hidden="true"></i>
        </a>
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

    {{-- Content --}}
    <div class="p-5 flex flex-col flex-1">

        {{-- Category + reading time --}}
        <div class="flex items-center justify-between mb-3">

            @if($post->category)
                <span class="text-xs font-medium px-2.5 py-1 rounded-full"
                      style="background-color: {{ $post->category->color }}20;
                             color: {{ $post->category->color }};">
                    {{ $post->category->name }}
                </span>
            @else
                <span></span>
            @endif

            <span class="text-xs text-gray-400">
                {{ $post->reading_time_label }}
            </span>

        </div>

        {{-- Title --}}
        <h2 class="text-base font-semibold text-gray-900 mb-2 leading-snug">
            <a href="{{ route('posts.show', $post) }}"
               class="hover:text-blue-600 transition-colors line-clamp-2">
                {{ $post->title }}
            </a>
        </h2>

        {{-- Excerpt --}}
        <p class="text-sm text-gray-500 line-clamp-3 flex-1 leading-relaxed">
            {{ $post->excerpt_or_body }}
        </p>

        {{-- Tags --}}
        @if($post->relationLoaded('tags') && $post->tags->isNotEmpty())
            <div class="flex flex-wrap gap-1.5 mt-3">
                @foreach($post->tags->take(3) as $tag)
                    <span class="text-xs px-2 py-0.5 bg-gray-100
                                 text-gray-600 rounded-full">
                        {{ $tag->name }}
                    </span>
                @endforeach
            </div>
        @endif

        {{-- Footer: author + date + stats --}}
        <div class="flex items-center justify-between mt-4 pt-4
                    border-t border-gray-100">

            {{-- Author --}}
            
            <div class="flex items-center gap-1">
                @php
                    $username = $post->author->profile->username
                        ? $post->author->profile?->username
                        : null;

                    $profileUrl = $username
                        ? route('profile.show', $username)
                        : '#';

                @endphp
                @if($post->relationLoaded('author') && $post->author)
                    <a href="{{ $profileUrl }}"
                        class="flex items-center trancate gap-2 hover:opacity-80 transition-opacity">
                        
                        <img
                            src="{{ $post->author->avatar_url }}"
                            alt="{{ $post->author->name }}"
                            class="w-6 h-6 rounded-full object-cover"
                        >
                        <span class="text-xs text-gray-600 font-medium">
                            {{ $post->author->name }}
                        </span>
                    </a>
                @endif
            </div>

            {{-- Stats --}}
            <div class="flex items-center gap-1 text-xs text-gray-400">

                {{-- Published date --}}
                @if($post->published_at)
                    <span>{{ $post->published_at->format('M d, Y') }}</span>
                @endif

                {{-- Views --}}
                <span class="flex items-center gap-1">
                    <i class="ti ti-eye" aria-hidden="true"></i>
                    {{ number_format($post->views_count) }}
                </span>

                {{-- Comments --}}
                @if(isset($post->comments_count))
                    <span class="flex items-center gap-1">
                        <i class="ti ti-message" aria-hidden="true"></i>
                        {{ $post->comments_count }}
                    </span>
                @endif

                <span class="flex items-center gap-0.5">
                    <i class="ti ti-heart text-gray-400" aria-hidden="true"></i>
                    {{ number_format($post->likes_count)}}
                </span>

               
            </div>

        </div>

    </div>

</article>