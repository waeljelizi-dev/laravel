{{-- resources/views/profile/connections.blade.php --}}
@extends('layouts.app')

@section('title', ucfirst($type).' of '. $profile->username)

@section('content')
    <div class="max-w-2xl mx-auto">
        <a href="{{ route('profile.show', $profile->username) }}"
            class="inline-flex items-center gap-1.5 text-sm text-gray-500
                hover:text-gray-800">
                <i class="ti ti-arrow-left" aria-hidden="true"></i>
                {{ $profile->user->name }}
        </a>
        <h1 class="text-xl font-bold text-gray-900 mb-5 capitalize">{{ $type }}</h1>
        <div class="bg-white border border-gray-200 rounded-2xl divide-y divide-gray-50">
            @forelse($users as $user)
                <div class="flex items-center gap-3 p-4">
                    <img src="{{ $user->avatar_url}}" alt="{{ $user->name }}"
                        class="w-10 h-10 rounded-full object-cover border border-gray-200">
                    <div class="flex-1 min-w-0">
                        <a href="{{ route('profile.show',$user->profile->username) }}"
                            class="text-sm font-semibold text-gray-900 hover:text-gray-blue-600">
                            {{ $user->name}}
                        </a>
                        <p class="text-xs text-gray-400">&commat;{{$user->profile->username}}</p>
                    </div>
                    {{-- In-memory check: no query per row --}}
                    @if($myFollowingIds->contains($user->id))
                        <span class="text-xs text-gray-400">Following</span>
                    @endif
                </div>
            @empty
                <p class="p-8 text-center text-sm text-gray-400">
                    @if($type === 'followers') 
                        No followers yet. 
                    @else 
                        No Following anyone yet.
                    @endif
                </p>
            @endforelse
        </div>
        @if($users->hasPages())
            <div class="mt-6">{{ $users->links() }}</div>
        @endif
    </div>
@endsection