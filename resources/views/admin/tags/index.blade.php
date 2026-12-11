{{-- resources/views/admin/tags/index.blade.php --}}

@extends('admin.layout')
@section('title', 'Tags')

@section('content')

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

        {{-- Create form --}}
        <div class="bg-white h-[300px] border border-gray-200 rounded-xl p-6">
            <h2 class="text-sm font-semibold text-gray-800 mb-4">New Tag</h2>

            <form action="{{ route('admin.tags.store') }}" method="POST">
                @csrf

                <div class="mb-4">
                    <label class="form-label" for="tag-name">Name</label>
                    <input type="text" id="tag-name" name="name"
                           value="{{ old('name') }}"
                           placeholder="e.g. Laravel, PHP, MySQL"
                           class="form-input @error('name') border-red-500 @enderror">
                    @error('name') <p class="form-error">{{ $message }}</p> @enderror
                </div>

                <div class="mb-4">
                    <label class="form-label">Color</label>
                    <div class="flex items-center gap-2">
                        <input type="color" name="color"
                               value="{{ old('color', '#1D9E75') }}"
                               class="w-10 h-9 rounded border border-gray-300 cursor-pointer">
                        <input type="text" name="color"
                               value="{{ old('color', '#1D9E75') }}"
                               class="form-input flex-1 font-mono text-sm">
                    </div>
                </div>

                <x-button type="submit">Create Tag</x-button>
            </form>
        </div>

        {{-- Tags list --}}
        <div class="bg-white border border-gray-200 rounded-xl overflow-hidden">
            <div class="px-5 py-3.5 border-b border-gray-100">
                <h2 class="text-sm font-semibold text-gray-800">
                    All Tags ({{ $tags->count() }})
                </h2>
            </div>

            <div class="divide-y divide-gray-50">
                @forelse($tags as $tag)
                    <div class="px-5 py-3 flex items-center gap-3"
                         x-data="{ editing: false }">

                        <span class="text-xs font-medium px-2 py-0.5 rounded-full
                                     flex-shrink-0"
                              style="background: {{ $tag->color }}20;
                                     color: {{ $tag->color }};">
                            {{ $tag->name }}
                        </span>

                        <div class="flex-1 min-w-0" x-show="!editing">
                            <p class="text-xs text-gray-400">
                                {{ $tag->posts_count }} posts
                            </p>
                        </div>

                        <form x-show="editing"
                              action="{{ route('admin.tags.update', $tag) }}"
                              method="POST"
                              class="flex-1 flex items-center gap-2">
                            @csrf @method('PATCH')
                            <input type="color" name="color"
                                   value="{{ $tag->color }}"
                                   class="w-8 h-8 rounded border border-gray-200">
                            <input type="text" name="name"
                                   value="{{ $tag->name }}"
                                   class="form-input text-sm py-1 flex-1">
                            <button type="submit"
                                    class="text-xs text-green-600 font-medium">
                                Save
                            </button>
                            <button type="button" @click="editing = false"
                                    class="text-xs text-gray-400">Cancel</button>
                        </form>

                        <div class="flex items-center gap-2 flex-shrink-0"
                             x-show="!editing">
                            <button @click="editing = true"
                                    class="text-xs mt-[3px] text-gray-400 hover:text-gray-600
                                           font-medium transition-colors">
                                Edit
                            </button>
                            <form action="{{ route('admin.tags.destroy', $tag) }}"
                                  method="POST"
                                  onsubmit="return confirm('Delete tag {{ $tag->name }}?')">
                                @csrf @method('DELETE')
                                <button class="text-xs text-red-400 font-medium
                                              hover:text-red-600 transition-colors">
                                    Delete
                                </button>
                            </form>
                        </div>

                    </div>
                @empty
                    <div class="px-5 py-8 text-center text-sm text-gray-400">
                        No tags yet.
                    </div>
                @endforelse
            </div>
        </div>

    </div>

@endsection