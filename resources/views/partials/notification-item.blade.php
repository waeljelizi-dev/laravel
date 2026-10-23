{{-- resources/views/partials/notification-item.blade.php --}}

{{-- $item is one Notification model from @each --}}

@php
    $componentMap = [
        'comment' => 'notifications.comment',
        'like'    => 'notifications.like',
        'follow'  => 'notifications.follow',
        'system'  => 'notifications.system',
    ];

    $component = $componentMap[$item->type] ?? 'notifications.generic';
@endphp

<x-dynamic-component
    :component="$component"
    :notification="$item"
/>