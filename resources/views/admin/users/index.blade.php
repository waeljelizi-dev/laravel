{{-- resources/views/users/index.blade.php --}}
@extends('admin.layout')

@section('title', 'Users')

@section('content')
    {{-- Filters --}}
    <form method="GET" class="bg-white px-3 py-6 rounded-lg shadow-sm flex gap-3 mb-5">
        <input type="text" name="search"
            value="{{ request('search') }}"
            placeholder="Search by name or email"
            class="form-input flex-1">

        <select name="role" class="form-input flex-1">
            <option value="">All roles</option>
            @foreach(\App\Enums\UserRole::cases() as $role)
                <option value="{{ $role->value }}"
                    {{ request('role') === $role->value ? 'selected': ''}}>
                    {{ $role->label() }}
                </option>
            @endforeach
        </select>
        <select name="status" class="form-input flex-1">
            <option value="">All statuses</option>
            <option value="active"   {{ request('status') === 'active'   ? 'selected' : '' }}>Active</option>
            <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Inactive</option>
        </select>
        <button type="submit"
            class="bg-gray-900 text-white px-4 py-2 w-32 rounded-lg cursor-pointer">
            Filter
        </button>
    </form>
    {{-- User table--}}
    <div class="bg-white border border-gray-200 rounded-xl overflow-hidden">
        <table class="w-full">
            <thead class="bg-gray-50 border-b border-gray-200">
                <tr>
                    <th class="px-5 py-3 text-left text-xs font-medium text-gray-500">User</th>
                    <th class="px-5 py-3 text-left text-xs font-medium text-gray-500">Role</th>
                    <th class="px-5 py-3 text-left text-xs font-medium text-gray-500">Status</th>
                    <th class="px-5 py-3 text-left text-xs font-medium text-gray-500">Stats</th>
                    <th class="px-5 py-3 text-left text-xs font-medium text-gray-500">Joined</th>
                    <th class="px-5 py-3 text-xs font-medium text-gray-500">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @forelse($users as $user)
                <tr class="hover:bg-gray-50 transition-colors">
                    {{-- Users --}}
                    <td class="px-5 py-3">    
                        <div class="flex items-center gap-3">
                            <img src="{{ $user->avatar_url }}"
                                class="w-8 h-8 rounded-full object-cover">
                            <div>
                                <a href="{{ route('profile.show', $user->profile?->username) }}"
                                    target="_blank"    
                                    class="text-sm font-medium hover:text-blue-500">
                                    {{$user->name}}
                                    @if(auth()->id() === $user->id)
                                        <span class="text-xs text-gray-400">(You)</span>
                                    @endif
                                </a>
                                
                                <p class="text-xs text-gray-400">
                                    {{$user->email}}
                                </p>
                            </div>
                        </div>
                    </td>
                    {{-- Role --}}
                    <td class="px-5 py-3">
                        @if(auth()->id() !== $user->id)
                            <form action="{{ route('admin.users.role', $user) }}" method="POST">
                                @csrf @method('PATCH')
                                <select name="role"
                                    onchange="this.form.submit()"
                                    class="text-xs border border-gray-200 rounded-lg
                                        px-2 py-1 bg-white text-gray-700
                                        focus:outline-none focus:ring-1
                                        focus:ring-gray-300">
                                    @foreach(\App\Enums\UserRole::cases() as $role)
                                        <option value="{{ $role->value }}"
                                            {{ $user->role == $role ? 'selected' : ''}}>
                                            {{$role->label()}}
                                        </option>
                                    @endforeach
                                </select>
                            </form>
                        @else
                            <span class="text-xs text-gray-500 ml-2">
                                {{$user->role->label()}}
                            </span>
                        @endif
                    </td>
                    {{-- Status --}}
                    <td class="px-5 py-3">
                        <span class="text-xs rounded-lg px-2 py-0.5 {{ $user->is_active ? 'bg-green-50 text-green-500': 'bg-red-50 text-red-500'}}">
                            {{ $user->is_active ? 'Active': 'Inactive'}}
                        </span>
                    </td>
                    {{-- Stats--}}
                    <td class="px-5 py-3">
                        <div class="text-xs text-gray-400 space-y-0.5"  >
                            <div> {{$user->posts_count }} posts</div>
                            <div> {{ $user->comments_count}} comments</div>
                        </div>
                    </td>
                    {{-- Joined --}}
                    <td class="px-5 py-3">
                        <span class="text-xs text-gray-500">
                            {{ $user->created_at->format('d M, Y')}}
                        </span>
                    </td>
                    {{-- Actions--}}
                    <td class="px-5 py-3">
                            @if($user->id !== auth()->id())
                                <form action="{{ route('admin.users.toggle-active', $user) }}"
                                      method="POST">
                                    @csrf @method('PATCH')
                                    <button class="text-xs font-medium cursor-pointer transition-colors
                                                  {{ $user->is_active
                                                      ? 'text-red-400 hover:text-red-600'
                                                      : 'text-green-500 hover:text-green-700' }}">
                                        {{ $user->is_active ? 'Deactivate' : 'Activate' }}
                                    </button>
                                </form>
                            @endif
                    </td>
                </tr>
                @empty
                    <tr>
                        <td colspan="6" 
                            class="px-5 py-12 text-center text-sm text-gray-400">
                            No users found
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        @if($users->hasPages())
            <div class="px-5 py-3 border-t border-gray-100">
                 {{ $users->links() }}
            </div>
        @endif
    </div>
@endsection