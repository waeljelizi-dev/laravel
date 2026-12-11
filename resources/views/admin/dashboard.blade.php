{{-- resources/views/admin/dashboard.blade.php --}}

{{-- @extends('layouts.app') --}} 
@extends('admin.layout')

@section('title', 'Dashboard')

@section('content')

{{--<div class="mb-6 flex items-center justify-between">
    <div>
        <h1 class="text-2xl font-semibold text-gray-900">Admin Dashboard</h1>
        <p class="text-sm text-gray-500 mt-1">Platform overview</p>
    </div>
    <span class="text-xs bg-red-100 text-red-700 font-medium
                 px-3 py-1 rounded-full">
        Admin Panel
    </span>
</div>--}}

{{-- Stats grid --}}
<div class="grid grid-cols-2 md:grid-cols-3 gap-4 mb-8">

    {{-- @foreach([
        ['label' => 'Total Users',      'value' => $stats['users'],     'icon' => 'ti-users',          'color' => 'blue'],
        ['label' => 'Total Posts',      'value' => $stats['posts'],     'icon' => 'ti-article',        'color' => 'purple'],
        ['label' => 'Published Posts',  'value' => $stats['published'], 'icon' => 'ti-circle-check',   'color' => 'green'],
        ['label' => 'Pending Review',   'value' => $stats['pending'],   'icon' => 'ti-clock',          'color' => 'yellow'],
        ['label' => 'Total Comments',   'value' => $stats['comments'],  'icon' => 'ti-message',        'color' => 'indigo'],
        ['label' => 'Pending Comments', 'value' => $stats['unread'],    'icon' => 'ti-message-2',      'color' => 'red'],
    ] as $stat)

        @php
            $colors = [
                'blue'   => 'bg-blue-50 text-blue-600 border-blue-100',
                'purple' => 'bg-purple-50 text-purple-600 border-purple-100',
                'green'  => 'bg-green-50 text-green-600 border-green-100',
                'yellow' => 'bg-yellow-50 text-yellow-600 border-yellow-100',
                'indigo' => 'bg-indigo-50 text-indigo-600 border-indigo-100',
                'red'    => 'bg-red-50 text-red-600 border-red-100',
            ];
        @endphp

        <div class="bg-white border border-gray-200 rounded-xl p-5">
            <div class="flex items-center justify-between mb-3">
                <span class="text-sm text-gray-500">{{ $stat['label'] }}</span>
                <div class="w-9 h-9 rounded-lg border flex items-center
                            justify-center {{ $colors[$stat['color']] }}">
                    <i class="ti {{ $stat['icon'] }} text-lg" aria-hidden="true"></i>
                </div>
            </div>
            <p class="text-3xl font-semibold text-gray-900">
                {{ number_format($stat['value']) }}
            </p>
        </div>

    @endforeach --}}


    @php
        $statCards = [
                ['label' => 'Total Posts',        'value' => $stats['total_posts'],      'icon' => 'ti-article',        'color' => 'blue'],
                ['label' => 'Published',          'value' => $stats['published_posts'],  'icon' => 'ti-circle-check',   'color' => 'green'],
                ['label' => 'Pending Review',     'value' => $stats['pending_posts'],    'icon' => 'ti-clock',          'color' => 'yellow'],
                ['label' => 'Total Users',        'value' => $stats['total_users'],      'icon' => 'ti-users',          'color' => 'purple'],
                ['label' => 'Total Comments',     'value' => $stats['total_comments'],   'icon' => 'ti-message',        'color' => 'indigo'],
                ['label' => 'Pending Comments',   'value' => $stats['pending_comments'], 'icon' => 'ti-message-2',      'color' => 'red'],
                ['label' => 'Active Users',       'value' => $stats['active_users'],     'icon' => 'ti-user-check',     'color' => 'teal'],
                ['label' => 'Total Views',        'value' => number_format($stats['total_views']), 'icon' => 'ti-eye', 'color' => 'gray'],
        ];

        $colorMap = [
            'blue'   => ['bg' => 'bg-blue-50',   'text' => 'text-blue-600',   'border' => 'border-blue-100'],
            'green'  => ['bg' => 'bg-green-50',  'text' => 'text-green-600',  'border' => 'border-green-100'],
            'yellow' => ['bg' => 'bg-yellow-50', 'text' => 'text-yellow-600', 'border' => 'border-yellow-100'],
            'purple' => ['bg' => 'bg-purple-50', 'text' => 'text-purple-600', 'border' => 'border-purple-100'],
            'indigo' => ['bg' => 'bg-indigo-50', 'text' => 'text-indigo-600', 'border' => 'border-indigo-100'],
            'red'    => ['bg' => 'bg-red-50',    'text' => 'text-red-600',    'border' => 'border-red-100'],
            'teal'   => ['bg' => 'bg-teal-50',   'text' => 'text-teal-600',   'border' => 'border-teal-100'],
            'gray'   => ['bg' => 'bg-gray-50',   'text' => 'text-gray-600',   'border' => 'border-gray-100'],
        ];  

    @endphp


    @foreach($statCards as $card)
        @php $c = $colorMap[$card['color']]; @endphp
        <div class="bg-white border border-gray-200 rounded-xl p-5">
            <div class="flex items-center justify-between mb-5">
                <span class="text-xs text-gray-500 font-medium">
                    {{ $card['label'] }}
                </span>
                <div class="w-8 h-8 rounded-lg border flex items-center
                    justify-center {{ $c['bg'] }} {{ $c['border'] }}">
                    <i class="ti {{ $card['icon'] }} {{ $c['text']}} text-xl" 
                        aria-hidden="true"></i>
                </div>
            </div>
            <p class="text-2xl font-bold text-gray-900">
                {{ $card['value'] }}
            </p>
        </div>
    @endforeach
</div>

{{-- Recent activity --}}
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">

    {{-- Recent posts --}}
    <div class="lg:col-span-2 bg-white border border-gray-200 rounded-xl overflow-hidden">
        <div class="px-5 py-3.5 border-b border-gray-100 flex items-center
                    justify-between">
            <h2 class="text-sm font-semibold text-gray-800">Recent Posts</h2>
            <a href="{{ route('admin.posts.index') }}" 
                class="text-xs text-blue-600 hover:underline">
                View all
            </a>
        </div>
        <div class="divide-y divide-gray-50">
            @forelse($recentPosts as $post)
                <div class="px-5 py-3 flex items-center justify-between gap-3">
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-medium text-gray-800 truncate">
                            {{ $post->title }}
                        </p>
                        <p class="text-xs text-gray-400 mt-0.5">
                            by {{ $post->author->name }}
                            · {{ $post->created_at->diffForHumans() }}
                        </p>
                    </div>
                    {{-- Status badge --}}
                    @php
                        $statusColors = [
                            'published' => 'bg-green-50 text-green-700',
                            'draft'     => 'bg-gray-50  text-gray-700',
                            'pending'   => 'bg-yellow-50 text-yellow-700',
                            'rejected'  => 'bg-red-50 text-red-700',
                        ];
                        $sc = $statusColors[$post->status->value] ?? 'bg-gray-100'
                    @endphp
                    {{-- <span class="text-xs font-medium px-2 py-0.5 rounded-full
                                 flex-shrink-0
                                 {{ $post->status->color() === 'green'
                                     ? 'bg-green-50 text-green-700'
                                     : ($post->status->color() === 'yellow'
                                         ? 'bg-yellow-50 text-yellow-700'
                                         : 'bg-gray-50 text-gray-600') }}">
                        {{ $post->status->label() }} --}}
                    <span class="text-xs font-medium px-2 py-0.5 rounded-full
                                 flex-shrink-0 {{ $sc }}">
                        {{ $post->status->label() }}
                    </span>

                    {{-- Quick approve for pending--}}
                    @if($post->status->value === 'pending')
                        <form action="{{ route('admin.posts.approve', $post) }}"
                            method="POST">
                            @csrf @method('PATCH')
                            <button type="submit" 
                                    class="text-xs text-red-600 hover:text-red-800
                                        font-medium transition-colors">
                                Delete
                            </button>   
                        </form>
                    @endif
                </div>
            @empty
                <p class="px-5 py-6 text-sm text-gray-400 text-center">
                    No posts yet.
                </p>
            @endforelse
        </div>
    </div>

   
     {{-- Pending Comments--}}
    <div class="bg-white border border-gray-200 rounded-xl overflow-hidden">
        <div class="px-5 py-3.5 border-b border-gray-100 flex items-center justify-between">
            <h2 class="text-sm font-semibold text-gray-800">Pending Comments</h2>
            <a  href="{{ route('admin.comments.index') }}"
                class="text-xs text-blue-600 hover:underline">
                View all
            </a>
        </div>
        <div class="divide-y divide-gray-50">
            @forelse($pendingComments as $comment)
                <div class="px-5 py-3 border-b border-gray-50 last:border-0">
                    <div class="flex items-start gap-2 mb-2">
                        <img src="{{ $comment->author->avatar_url }}"
                            class="w-6 h-6 rounded-full flex-shrink-0">
                        <div class="min-w-0">
                            <p class="text-xs font-medium text-gray-700">
                                {{ $comment->author->name }}
                            </p>
                            <p class="text-xs text-gray-400 truncate">
                                {{ $comment->post->title}}
                            </p>
                        </div>  
                    </div>
                    <p class="text-xs text-gray-600 line-clamp-2 mb-2">
                        {{ $comment->body}}
                    </p>

                    <div class="felx items-center gap-2">
                        <form action="{{ route('admin.comments.approve', $comment) }}" method="POST">
                            @csrf @method('PATCH')
                            <button type="submit"
                                    class="text-xs text-green-600 font-medium hover:text-green-800 transition-colors">
                                Approve
                            </button>
                        </form>
                        <span class="text-gray-300">.</span>
                        <form action="{{ route('admin.comments.destroy', $comment) }}" method="POST">
                            @csrf @method('DELETE')
                            <button type="submit"
                                    class="text-xs text-red-600 font-medium hover:text-red-800 transition-colors">
                                Reject
                            </button>
                        </form>
                    </div>
                </div>
            @empty
                <div class="px-5 py-8 text-center text-xs text-gray-400"> 
                    No pending comments
                </div>
            @endforelse
        </div>
    </div>

    {{-- Recent users 
    <div class=" bg-white border border-gray-200 rounded-xl overflow-hidden">
        <div class="px-5 py-4 border-b border-gray-100">
            <h2 class="text-sm font-semibold text-gray-800">Recent Users</h2>
        </div>
        <div class="divide-y divide-gray-50">
            @forelse($recentUsers as $user)
                <div class="px-5 py-3 flex items-center gap-3">
                    <img
                        src="{{ $user->avatar_url }}"
                        alt="{{ $user->name }}"
                        class="w-8 h-8 rounded-full object-cover flex-shrink-0"
                    >
                    <div class="min-w-0 flex-1">
                        <p class="text-sm font-medium text-gray-800 truncate">
                            {{ $user->name }}
                        </p>
                        <p class="text-xs text-gray-400 truncate">
                            {{ $user->email }}
                        </p>
                    </div>
                    <span class="text-xs font-medium px-2 py-0.5 rounded-full
                                 flex-shrink-0
                                 {{ $user->role->color() === 'red'
                                     ? 'bg-red-50 text-red-700'
                                     : ($user->role->color() === 'blue'
                                         ? 'bg-blue-50 text-blue-700'
                                         : 'bg-gray-50 text-gray-600') }}">
                        {{ $user->role->label() }}
                    </span>
                </div>
            @empty
                <p class="px-5 py-6 text-sm text-gray-400 text-center">
                    No users yet.
                </p>
            @endforelse
        </div>
    </div>
--}}
    

</div>

{{-- Coming in Module 5 notice 
<div class="mt-6 border border-dashed border-gray-300 rounded-xl p-6 text-center">
    <i class="ti ti-tools text-3xl text-gray-300 mb-2" aria-hidden="true"></i>
    <p class="text-sm text-gray-400">
        Full admin panel — post management, user management, comment moderation,
        settings — coming in Module 5.
    </p>
</div>
--}}
@endsection