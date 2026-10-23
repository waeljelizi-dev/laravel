{{-- resources/views/components/notifications/comment.blade.php --}}

@props(['notification'])

<div class="flex items-start gap-3 px-4 py-3 transition-colors
            {{ $notification->read_at ? 'bg-white' : 'bg-blue-50' }}
            hover:bg-gray-50">

    <span class="text-lg mt-0.5 flex-shrink-0">💬</span>

    <div class="flex-1 min-w-0">
        <p class="text-sm font-medium text-gray-900 truncate">
            {{ $notification->title }}
        </p>
        @if($notification->body)
            <p class="text-xs text-gray-500 mt-0.5 line-clamp-2">
                {{ $notification->body }}
            </p>
        @endif
        <p class="text-xs text-gray-400 mt-1">
            {{ $notification->created_at->diffForHumans() }}
        </p>
    </div>

    {{-- Unread dot --}}
    @unless($notification->read_at)
        <span class="w-2 h-2 bg-blue-500 rounded-full mt-1.5 flex-shrink-0"></span>
    @endunless

</div>