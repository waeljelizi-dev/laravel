{{-- resources/views/components/notification-sidebar.blade.php --}}

{{--
    $notifications → injected by View Composer in AppServiceProvider
                     NOT passed as a prop from the parent tag
    $user          → passed from the layout: :user="auth()->user()"
--}}

@props(['user'])

{{-- $notifications comes from the View Composer automatically --}}

<div class="w-72 bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">

    {{-- Header --}}
    <div class="flex items-center justify-between px-4 py-3 border-b border-gray-100">

        <h3 class="text-sm font-semibold text-gray-800">Notifications</h3>

        {{-- Unread badge --}}
        @includeWhen(
            $notifications->whereNull('read_at')->count() > 0,
            'partials.notification-badge',
            ['count' => $notifications->whereNull('read_at')->count()]
        )

    </div>

    {{-- Notification list 
    <div class="divide-y divide-gray-50 max-h-96 overflow-y-auto">
        @each(
            'partials.notification-item',
            $notifications,
            'item',
            'partials.no-notifications'
        )
    </div>
    --}}

    <div class="divide-y divide-gray-50 max-h-96 overflow-y-auto">
        @forelse($notifications as $notification)
            <div class="flex items-start gap-3 px-4 py-3 transition-colors
                        {{ $notification->read_at ? 'bg-white' : 'bg-blue-50/40' }}
                        hover:bg-gray-50">
                {{-- Icon --}}
                <span class="text-base mt-0.5 flex-shrink-0">
                    {{ $notification->icon }}
                </span>
                {{-- Content --}}
                <div class="flex-1 min-w-0">
                    {{-- Title - link to content if data has a URL --}}
                    @php
                        $url = $notification->data['post_url'] 
                            ?? $notification->data['follower_url']
                            ?? null;
                    @endphp
                    @if($url)
                        <form action="{{ route('notifications.read', $notification) }}"
                            method="POST" class="inline">
                            @csrf
                            <button type="submit"
                                    class="text-sm font-medium text-gray-900
                                            hover:text-blue-600 transition-colors
                                                text-left truncate w-full cursor-pointer">
                                {{ $notification->title }}
                            </button>
                        </form>
                    @else
                        <p class="text-sm font-medium text-gray-900 truncate">
                            {{ $notification->title }}
                        </p>
                    @endif

                    @if($notification->body)
                        <p class="text-xs text-gray-500 mt-0.5 line-clamp-2">
                            {{ $notification->body }}
                        </p>
                    @endif

                    <p class="text-xs text-gray-400 mt-1">
                        {{ $notification->created_at->diffForHumans() }}
                    </p>
                </div>
                {{-- Unread dot - click to mark as read --------- --}}
                @unless($notification->read_at)
                    <form action="{{ route('notifications.read', $notification) }}" 
                        method="POST"  
                        class="flex-shrink-0 mt-1.5">
                        @csrf
                        <button type="submit"
                                title="Mark as read"
                                class="w-2.5 h-2.5 bg-blue-500 rounded-full
                                        hover:bg-blue-700 transition-colors block"> </button>
                    </form>
                @endunless
            </div>
        @empty
            @include('partials.no-notifications')
        @endforelse

    </div>

    {{-- Footer --}}
    @if($notifications->count() > 0)
        <div class="px-4 py-2 border-t border-gray-100 bg-gray-50
                    flex items-center justify-between">
            <form action="{{ route('notifications.read-all') }}" method="POST">
                @csrf
                <button type="submit"
                        class="cursor-pointer text-xs text-blue-600 hover:underline font-medium">
                    Mark all as read
                </button>
            </form>
            <span class="text-xs text-gray-400">
                {{ $notifications->whereNull('read_at')->count() }} unread
            </span>

        </div>
    @endif
    
</div>
