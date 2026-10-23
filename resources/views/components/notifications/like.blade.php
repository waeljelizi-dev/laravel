{{-- resources/views/components/notifications/like.blade.php --}}

@props(['notification'])

<div class="flex items-center gap-3 px-4 py-3 transition-colors
            {{ $notification->read_at ? 'bg-white' : 'bg-red-50' }}
            hover:bg-gray-50">

    <span class="text-lg flex-shrink-0">❤️</span>

    <div class="flex-1 min-w-0">
        <p class="text-sm font-medium text-gray-900 truncate">
            {{ $notification->title }}
        </p>
        <p class="text-xs text-gray-400 mt-0.5">
            {{ $notification->created_at->diffForHumans() }}
        </p>
    </div>

    @unless($notification->read_at)
        <span class="w-2 h-2 bg-red-500 rounded-full flex-shrink-0"></span>
    @endunless

</div>