{{-- resources/views/admin/posts/index.blade.php --}}

@extends('admin.layout')

@section('title', 'Posts')

@section('content')
    {{-- Status tabs --}}
    <div>
        @foreach([
            ['value' => '',                 'label' => 'All',          'count' => $counts['all']],
            ['value' => 'published',        'label' => 'Published',    'count' => $counts['published']],
            ['value' => 'pending',          'label' => 'Pending',      'count' => $counts['pending']],
            ['value' => 'draft',            'label' => 'Draft',        'count' => $counts['draft']],
            ['value' => 'rejected',         'label' => 'Rejected',     'count' => $counts['rejected']],
        ] as $tab)
            <a href="{{ request()->fullUrlWithQuery(['status' => $tab['value'], 'page' => null]) }}"
                class="px-3 py-1.5 rounded-lg text-xs font-medium transition-colors
                    {{ request('status', '') == $tab['value'] 
                        ? 'bg-gray-900 text-white'
                        : 'text-gray-500 hover:text-gray-800' }}">
                {{ $tab['label']}}
                <span class="mt-1 opacity-60">{{ $tab['count'] }}</span>
            </a>
        @endforeach
    </div>

    {{-- Filters --}}
    <form class="px-3 py-6 rounded-lg shadow-sm bg-white mt-5 flex flex-col gap-3 mb-5" method="GET">
        <input
            type="hidden"
            name="status"
            value="{{ request('status') }}"
        />

        <input
            type="text"
            name="search"
            value="{{ request('search') }}"
            placeholder="Search posts..."
            class="form-input"
        />

        <select class="form-input w-48" name="category">
            <option value="">Categories</option>
            @foreach($categories as $category)
                <option value="{{ $category->id }}"
                    {{ request('category') ==  $category->id ? 'selected': ''}}>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>

        <div class="flex items-center justify-start gap-5 mt-1"> 
            <button type="submit"
                class="bg-gray-900 text-white px-4 py-2 rounded-lg text-sm">
                Filter
            </button>

            @if(request()->hasAny(['search', 'category']))
                <a href="{{ route('admin.posts.index',  [ 'status' => request('status') ]) }}"
                    class="border border-gray-300 text-gray-600 px-4 py-2
                        rounded-lg text-sm hover:bg-gray-50">
                    Clear
                </a>
            @endif
        </div>
    </form>

     {{-- Posts table --}}
        <div class="mt-2 bg-white border border-gray-200 rounded-xl overflow-hidden">
            <table class="w-full">
                <thead class="bg-gray-50 border-b boder-gray-200">
                    <tr>
                        <th class="px-5 py-3 text-left text-xs font-medium text-gray-500">
                            Post
                        </th>
                        <th class="px-5 py-3 text-left text-xs font-medium text-gray-500">
                            Author
                        </th>
                        <th class="px-5 py-3 text-left text-xs font-medium text-gray-500">
                            Status
                        </th>
                        <th class="px-5 py-3 text-left text-xs font-medium text-gray-500">
                            Stats
                        </th>
                        <th class="px-5 py-3 text-left text-xs font-medium text-gray-500">
                            Date
                        </th>
                        <th class="px-5 py-3 text-xs font-medium text-gray-500">
                            Actions
                        </th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse($posts as $post)
                        <tr class="hover:bg-gray-50 transition-colors">
                            {{-- Post --}}
                            <td class="px-5 py-3">
                                <div class="flex items-center gap-3">
                                    @if($post->cover_image)
                                        <img src="{{$post->cover_image_url}}" alt="{{$post->title}}"
                                        class="w-10 h-10 rounded-lg object-cover flex-shrink-0">
                                    @else
                                        <div class="w-10 h-10 rounded-lg bg-gray-100 
                                            flex items-center justify-center flex-shrink-0">
                                            <i class="ti ti-article text-gray-300"
                                                aria-hidden="true"></i>
                                        </div>
                                    @endif
                                    <div class="min-w-">
                                        <a href="{{ route('admin.posts.preview', $post) }}"
                                            target="_blank"
                                            class="text-sm font-medium text-gray-800 
                                                hover:text-blue-600 truncate block max-w-xs">
                                            {{ $post->title }}
                                        </a>
                                        @if($post->is_featured)
                                            <span class="text-xs text-blue-500">⭐ Featured</span>
                                        @endif
                                    </div>

                                </div>
                            </td>
                            {{-- Author --}}
                            <td class="px-5 py-3">
                                <div class="flex items-center gap-2">
                                    <img src="{{ $post->author->avatar_url }}" 
                                        class="w-6 h-6 rounded-full">
                                    <a href="{{ route('profile.show', $post->author->profile?->username)}}" 
                                        target="_blank"
                                        class="text-xs font-medium text-gray-600 hover:text-blue-600">
                                        {{ $post->author->name}}
                                    </a>
                                </div>
                            </td>
                            {{-- Status --}}
                            <td class="px-5 py-3">
                                @php
                                $sc = match($post->status->value) {
                                    'published' => 'bg-green-50 text-green-700',
                                    'pending'   => 'bg-yellow-50 text-yellow-700',
                                    'draft'     => 'bg-gray-100 text-gray-600',
                                    'rejected'  => 'bg-red-50 text-red-700',
                                    default     => 'bg-gray-100 text-gray-600',
                                };
                                @endphp
                                <span class="text-xs font-medium px-2 py-0.5 rounded-full {{$sc}}">
                                    {{ $post->status->label() }}
                                </span>
                            </td>

                            {{-- Stats --}}
                            <td class="px-5 py-3">
                                <div class="flex items-center gap-3 text-xs text-gray-400">
                                    <span class="flex items-center gap-1">
                                        <i class="ti ti-eye" aria-hidden="true"></i>
                                        {{number_format($post->views_count)}}
                                    </span>
                                    <span class="flex items-center gap-1">
                                        <i class="ti ti-message" aria-hidden="true"></i>
                                        {{ $post->comments_count }}
                                    </span>
                                </div>
                            </td>

                            {{-- Date --}}
                            <td class="px-5 py-2">
                                <span class="text-xs text-gray-400">
                                    {{ $post->created_at->format('M d, Y') }}
                                </span>
                            </td>

                            {{-- Actions --}}
                            <td class="px-5 py-3">
                                <div class="flex items-center justify-end gap-2">
                                    @if($post->status->value === 'pending')
                                        <form action=" {{ route('admin.posts.approve', $post) }}" method="POST">
                                            @csrf @method('PATCH')
                                            <button type="submit"
                                                class="text-xs text-green-600 font-medium 
                                                    hover:text-green-800 transition-colors">
                                                Approve
                                            </button>
                                        </form>
                                        <div x-data="{ open: false }" class="relative">

                                            <button type="button"
                                                @click="open = !open"
                                                class="text-xs text-red-500 font-medium hover:text-red-700">
                                                Reject
                                            </button>

                                            <form x-show="open"
                                                x-cloak
                                                action="{{ route('admin.posts.reject', $post) }}"
                                                method="POST"
                                                class="absolute right-0 top-full mt-2 z-20 w-64 bg-white border border-gray-200 rounded-lg shadow-lg p-3">

                                                @csrf
                                                @method('PATCH')

                                                <textarea
                                                    name="reason"
                                                    rows="3"
                                                    required
                                                    minlength="10"
                                                    placeholder="Tell the author what to fix..."
                                                    class="form-input text-xs w-full"
                                                ></textarea>

                                                <button type="submit"
                                                    class="mt-2 text-xs text-red-600 font-medium hover:text-red-800">
                                                    Send rejection
                                                </button>
                                            </form>
                                        </div>
                                    @endif
                                    
                                    <form action=" {{ route('admin.posts.feature', $post) }}" method="POST">
                                        @csrf @method('PATCH')
                                        <button type="submit"
                                                class="px-3 py-3 rounded-lg cursor-pointer text-xs transition-colors
                                                    {{ $post->is_featured 
                                                        ? 'bg-blue-100 text-blue-500 hover:text-blue-700'
                                                        : 'bg-gray-100 text-gray-400 hover:text-gray-600' }}">
                                            {{$post->is_featured ? 'Unfeature': 'Feature'}}
                                        </button>
                                    </form>
                                    <a href="{{ route('posts.edit',$post) }}" 
                                        class="px-3 py-3 bg-yellow-100 rounded-lg 
                                            font-medium text-xs text-yellow-500 hover:text-yellow-700">
                                        Edit
                                    </a>
                                    @can('access-admin')
                                    <form action=" {{ route('admin.posts.feature', $post) }}" method="POST">
                                        @csrf @method('DELETE')
                                        <button type="submit"
                                                class="px-3 py-3 rounded-lg bg-red-500 text-white
                                                    hover:bg-red-600 
                                                    cursor-pointer text-xs transition-colors">
                                            Delete
                                        </button>
                                    </form>
                                    @endcan
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr >
                            <td colpan="6" class="px-5 py-12 text-center text-sm text-gray-400">
                                No posts found.
                            </td>
                        </tr>
                    @endforelse
                <tbody>
            </table>
            @if($posts->hasPages())
                <div class="px-5 py-3 border-t border-gray-100">
                    {{ $posts->links() }}
                </div>
            @endif
        </div>
@endsection