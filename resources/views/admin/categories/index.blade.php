{{-- resources/views/admin/categories/index.blade.php --}}

@extends('admin.layout')
@section('title', 'Categories')

@section('content')

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

        {{-- Create form --}}
        <div class="bg-white h-[300px] border border-gray-200 rounded-xl p-6">
            <h2 class="text-sm font-semibold text-gray-800 mb-4">New Category</h2>

            <form action="{{ route('admin.categories.store') }}" method="POST">
                @csrf

                <div class="mb-4">
                    <label class="form-label" for="name">Name</label>
                    <input type="text" id="name" name="name"
                           value="{{ old('name') }}"
                           class="form-input @error('name') border-red-500 @enderror">
                    @error('name') <p class="form-error">{{ $message }}</p> @enderror
                </div>

                <div class="mb-4">
                    <label class="form-label" for="color">Color</label>
                    <div class="flex items-center gap-2">
                        <input type="color" name="color"
                               value="{{ old('color', '#378ADD') }}"
                               class="w-10 h-9 rounded border border-gray-300 cursor-pointer">
                        <input type="text" name="color"
                               value="{{ old('color', '#378ADD') }}"
                               class="form-input flex-1 font-mono text-sm"
                               placeholder="#378ADD">
                    </div>
                    @error('color') <p class="form-error">{{ $message }}</p> @enderror
                </div>

                <x-button type="submit">Create Category</x-button>
            </form>
        </div>

        {{-- Categories list --}}
        <div class="bg-white border border-gray-200 rounded-xl overflow-hidden">
            <div class="px-5 py-3.5 border-b border-gray-100">
                <h2 class="text-sm font-semibold text-gray-800">
                    All Categories ({{ $categories->count() }})
                </h2>
            </div>

            <div class="divide-y divide-gray-50">
                @forelse($categories as $category)
                    <div class="px-5 py-3 flex items-center gap-3"
                         x-data="{ editing: false }">

                        {{-- Color dot --}}
                        <div class="w-3 h-3 rounded-full flex-shrink-0"
                             style="background: {{ $category->color }}"></div>

                        {{-- Name / Edit form --}}
                        <div class="flex-1 min-w-0">
                            <div x-show="!editing">
                                <p class="text-sm font-medium text-gray-800">
                                    {{ $category->name }}
                                </p>
                                <p class="text-xs text-gray-400">
                                    {{ $category->posts_count }} posts
                                </p>
                            </div>

                            <form x-show="editing"
                                  action="{{ route('admin.categories.update', $category) }}"
                                  method="POST"
                                  class="flex items-center gap-2">
                                @csrf @method('PATCH')
                                <input type="color" name="color"
                                       value="{{ $category->color }}"
                                       class="w-8 h-8 rounded border border-gray-200 cursor-pointer">
                                <input type="text" name="name"
                                       value="{{ $category->name }}"
                                       class="form-input text-sm py-1 flex-1">
                                <button type="submit"
                                        class="text-xs text-green-600 font-medium cursor-pointer">
                                    Save
                                </button>
                                <button type="button" @click="editing = false"
                                        class="text-xs text-gray-400 cursor-pointer">
                                    Cancel
                                </button>
                            </form>
                        </div>

                        {{-- Actions --}}
                        <div class="flex items-center gap-2 flex-shrink-0"
                             x-show="!editing">
                            <button @click="editing = true"
                                    class="text-xs text-gray-400 hover:text-gray-600
                                           font-medium mt-0.5 cursor-pointer transition-colors">
                                Edit
                            </button>

                            <form action="{{ route('admin.categories.destroy', $category) }}"
                                  method="POST"
                                  onsubmit="return confirm('Delete {{ $category->name }}?')">
                                @csrf @method('DELETE')
                                <button class="text-xs text-red-400 font-medium 
                                              hover:text-red-600 cursor-pointer transition-colors">
                                    Delete
                                </button>
                            </form>
                        </div>

                    </div>
                @empty
                    <div class="px-5 py-8 text-center text-sm text-gray-400">
                        No categories yet.
                    </div>
                @endforelse
            </div>
        </div>

    </div>

@endsection