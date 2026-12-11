{{-- resources/views/components/bookmark-button.blade.php --}}

@props(['action', 'bookmarked' => false])

<div
    x-data="{
        bookmarked: @js($bookmarked),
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
                    this.bookmarked = (await res.json()).bookmarked;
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
                :aria-pressed="bookmarked"
                :title="bookmarked ? 'Remove bookmark' : 'Save for later'"
                class="transition-colors cursor-pointer"
                :class="bookmarked ? 'text-yellow-500' : 'text-gray-400 hover:text-yellow-600'">
            <i class="ti text-lg" :class="bookmarked ? 'ti-bookmark-filled' : 'ti-bookmark'"
               aria-hidden="true"></i>
        </button>
    @else
        <a href="{{ route('login') }}" title="Sign in to save"
           class="text-gray-400 hover:text-blue-500">
            <i class="ti ti-bookmark text-lg" aria-hidden="true"></i>
        </a>
    @endauth
</div>