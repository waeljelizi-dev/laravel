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

    {{-- Notification list --}}
    <div class="divide-y divide-gray-50 max-h-96 overflow-y-auto">
        @each(
            'partials.notification-item',
            $notifications,
            'item',
            'partials.no-notifications'
        )
    </div>

    {{-- Footer --}}
    @if($notifications->count() > 0)
        <div class="px-4 py-2 border-t border-gray-100 bg-gray-50
                    flex items-center justify-between">

            <a href="#"
               class="text-xs text-blue-600 hover:underline font-medium">
                Mark all as read
            </a>

            <span class="text-xs text-gray-400">
                {{ $notifications->whereNull('read_at')->count() }} unread
            </span>

        </div>
    @endif
    
</div>
