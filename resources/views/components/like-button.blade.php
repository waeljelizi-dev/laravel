{{-- resources/views/components/like-button.blade.php --}}

@props(['action', 'liked' => false, 'count' => 0])

<div
    x-data="{
        liked: @js($liked),
        count: @js($count),
        busy: false,

        async toggle() {
            if (this.busy) return;
            this.busy = true;

            try {
                const res = await fetch(@js($action), {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content,
                    },
                });

                if (res.ok) {
                    const data = await res.json();
                    this.liked = data.liked;
                    this.count = data.count;
                }
            } finally {
                this.busy = false;
            }
        },
    }"
    class="inline-flex"
>
    @auth
        <button type="button"
                @click="toggle()"
                :aria-pressed="liked"
                class="flex items-center gap-1.5 text-sm  cursor-pointer transition-colors"
                :class="liked ? 'text-red-500' : 'text-gray-400 hover:text-red-400'">
            <i class="ti" :class="liked ? 'ti-heart-filled' : 'ti-heart'" aria-hidden="true"></i>
            <span x-text="count"></span>
        </button>
    @else
        {{-- Guests see the count and are sent to log in --}}
        <a href="{{ route('login') }}"
           class="flex items-center gap-1.5 text-sm text-gray-400 hover:text-red-400">
            <i class="ti ti-heart" aria-hidden="true"></i>
            {{ $count }}
        </a>
    @endauth
</div>