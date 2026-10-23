{{-- resources/views/admin/dashboard.blade.php --}}

@extends('layouts.app')

@section('title', 'Admin Dashboard')

@section('content')

<div class="mb-6 flex items-center justify-between">
    <div>
        <h1 class="text-2xl font-semibold text-gray-900">Admin Dashboard</h1>
        <p class="text-sm text-gray-500 mt-1">Platform overview</p>
    </div>
    <span class="text-xs bg-red-100 text-red-700 font-medium
                 px-3 py-1 rounded-full">
        Admin Panel
    </span>
</div>

{{-- Stats grid --}}
<div class="grid grid-cols-2 md:grid-cols-3 gap-4 mb-8">

    @foreach([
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

    @endforeach

</div>

{{-- Recent activity --}}
<div class="grid grid-cols-1 md:grid-cols-2 gap-6">

    {{-- Recent posts --}}
    <div class="bg-white border border-gray-200 rounded-xl overflow-hidden">
        <div class="px-5 py-4 border-b border-gray-100 flex items-center
                    justify-between">
            <h2 class="text-sm font-semibold text-gray-800">Recent Posts</h2>
            {{-- Module 5 will add full post management here --}}
        </div>
        <div class="divide-y divide-gray-50">
            @forelse($recentPosts as $post)
                <div class="px-5 py-3 flex items-center justify-between gap-3">
                    <div class="min-w-0">
                        <p class="text-sm font-medium text-gray-800 truncate">
                            {{ $post->title }}
                        </p>
                        <p class="text-xs text-gray-400 mt-0.5">
                            by {{ $post->author->name }}
                            · {{ $post->created_at->diffForHumans() }}
                        </p>
                    </div>
                    <span class="text-xs font-medium px-2 py-0.5 rounded-full
                                 flex-shrink-0
                                 {{ $post->status->color() === 'green'
                                     ? 'bg-green-50 text-green-700'
                                     : ($post->status->color() === 'yellow'
                                         ? 'bg-yellow-50 text-yellow-700'
                                         : 'bg-gray-50 text-gray-600') }}">
                        {{ $post->status->label() }}
                    </span>
                </div>
            @empty
                <p class="px-5 py-6 text-sm text-gray-400 text-center">
                    No posts yet.
                </p>
            @endforelse
        </div>
    </div>

    {{-- Recent users --}}
    <div class="bg-white border border-gray-200 rounded-xl overflow-hidden">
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

</div>

{{-- Coming in Module 5 notice --}}
<div class="mt-6 border border-dashed border-gray-300 rounded-xl p-6 text-center">
    <i class="ti ti-tools text-3xl text-gray-300 mb-2" aria-hidden="true"></i>
    <p class="text-sm text-gray-400">
        Full admin panel — post management, user management, comment moderation,
        settings — coming in Module 5.
    </p>
</div>

@endsection