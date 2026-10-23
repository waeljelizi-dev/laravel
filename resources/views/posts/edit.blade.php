{{-- resources/views/posts/edit.blade.php --}}

@extends('layouts.app')

@section('title', 'Edit: ' . $post->title)

@push('styles')
<style>
    .char-warning { color: #f59e0b; }
    .char-danger  { color: #ef4444; }
</style>
@endpush

@section('content')

<div class="max-w-3xl mx-auto">

    {{-- Header --}}
    <div class="mb-8 flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Edit Post</h1>
            <p class="text-sm text-gray-500 mt-1 truncate max-w-md">
                {{ $post->title }}
            </p>
        </div>
        <a href="{{ route('posts.show', $post) }}"
           class="text-sm text-gray-500 hover:text-gray-700 transition-colors
                  flex items-center gap-1">
            <i class="ti ti-arrow-left" aria-hidden="true"></i>
            Back to post
        </a>
    </div>

    <form
        action="{{ route('posts.update', $post) }}"
        method="POST"
        enctype="multipart/form-data"
        x-data="postForm()"
    >
        @csrf
        @method('PATCH')

        {{-- ── Cover image ───────────────────────────────────── --}}
        <div class="bg-white border border-gray-200 rounded-2xl p-6 mb-5">

            <label class="form-label">Cover Image</label>
            <p class="text-xs text-gray-400 mb-3">
                Upload a new image to replace the current one. Max 2MB.
            </p>

            <div
                class="relative border-2 border-dashed border-gray-200 rounded-xl
                       overflow-hidden transition-colors hover:border-gray-300"
                :class="preview ? 'border-solid border-gray-200' : ''"
            >
                {{-- Current or preview image --}}
                <img
                    x-show="preview"
                    :src="preview"
                    class="w-full h-48 object-cover"
                    alt="Cover preview"
                >

                @if($post->cover_image)
                    {{-- Existing image when no new one selected --}}
                    <div x-show="!preview">
                        <img
                            src="{{ $post->cover_image_url }}"
                            alt="{{ $post->title }}"
                            class="w-full h-48 object-cover"
                        >
                        <div class="absolute bottom-3 right-3 flex gap-2">
                            <label for="cover_image"
                                   class="cursor-pointer bg-white border border-gray-200
                                          text-xs text-gray-600 px-3 py-1.5 rounded-lg
                                          hover:bg-gray-50 transition-colors shadow-sm">
                                Replace image
                            </label>
                        </div>
                    </div>
                @else
                    {{-- No existing image --}}
                    <label
                        x-show="!preview"
                        for="cover_image"
                        class="flex flex-col items-center justify-center
                               h-48 cursor-pointer"
                    >
                        <i class="ti ti-photo text-3xl text-gray-300 mb-2"
                           aria-hidden="true"></i>
                        <span class="text-sm text-gray-400">
                            Click to upload a cover image
                        </span>
                    </label>
                @endif

                {{-- Change button when new image is selected --}}
                @if($post->cover_image)
                @else
                    <div x-show="preview" class="absolute bottom-3 right-3">
                        <label for="cover_image"
                               class="cursor-pointer bg-white border border-gray-200
                                      text-xs text-gray-600 px-3 py-1.5 rounded-lg
                                      hover:bg-gray-50 transition-colors shadow-sm">
                            Change image
                        </label>
                    </div>
                @endif

            </div>

            <input
                type="file"
                id="cover_image"
                name="cover_image"
                accept="image/*"
                class="hidden"
                @change="handleImagePreview($event)"
            >

            @error('cover_image')
                <p class="form-error mt-2">{{ $message }}</p>
            @enderror

        </div>

        {{-- ── Main content ──────────────────────────────────── --}}
        <div class="bg-white border border-gray-200 rounded-2xl p-6 mb-5">

            {{-- Title --}}
            <div class="mb-5">
                <div class="flex items-center justify-between mb-1">
                    <label class="form-label mb-0" for="title">
                        Title <span class="text-red-500">*</span>
                    </label>
                    <span
                        class="text-xs"
                        :class="{
                            'text-gray-400': title.length < 200,
                            'char-warning':  title.length >= 200 && title.length < 240,
                            'char-danger':   title.length >= 240
                        }"
                        x-text="title.length + ' / 255'"
                    ></span>
                </div>
                <input
                    type="text"
                    id="title"
                    name="title"
                    x-model="title"
                    placeholder="Give your post a great title..."
                    class="form-input text-lg font-medium
                           @error('title') border-red-500 @enderror"
                    required
                    autofocus
                >
                @error('title')
                    <p class="form-error">{{ $message }}</p>
                @enderror

                {{-- Slug preview --}}
                <p class="text-xs text-gray-400 mt-1.5 flex items-center gap-1">
                    <i class="ti ti-link" aria-hidden="true"></i>
                    <span class="font-mono">
                        {{ url('/posts/' . $post->slug) }}
                    </span>
                    <span class="text-gray-300">— slug is locked after creation</span>
                </p>
            </div>

            {{-- Excerpt --}}
            <div class="mb-5">
                <div class="flex items-center justify-between mb-1">
                    <label class="form-label mb-0" for="excerpt">
                        Excerpt
                        <span class="text-gray-400 font-normal">(optional)</span>
                    </label>
                    <span
                        class="text-xs"
                        :class="{
                            'text-gray-400': excerpt.length < 450,
                            'char-warning':  excerpt.length >= 450,
                            'char-danger':   excerpt.length >= 490
                        }"
                        x-text="excerpt.length + ' / 500'"
                    ></span>
                </div>
                <textarea
                    id="excerpt"
                    name="excerpt"
                    x-model="excerpt"
                    rows="2"
                    placeholder="A short summary shown in post cards..."
                    class="form-input resize-none
                           @error('excerpt') border-red-500 @enderror"
                >{{ old('excerpt', $post->excerpt) }}</textarea>
                @error('excerpt')
                    <p class="form-error">{{ $message }}</p>
                @enderror
            </div>

            {{-- Body --}}
            <div>
                <div class="flex items-center justify-between mb-1">
                    <label class="form-label mb-0" for="body">
                        Content <span class="text-red-500">*</span>
                    </label>
                    <span class="text-xs text-gray-400"
                          x-text="readingTime()">
                    </span>
                </div>
                <textarea
                    id="body"
                    name="body"
                    x-model="body"
                    rows="16"
                    placeholder="Write your post content here..."
                    class="form-input font-mono text-sm resize-y
                           @error('body') border-red-500 @enderror"
                    required
                >{{ old('body', $post->body) }}</textarea>
                @error('body')
                    <p class="form-error">{{ $message }}</p>
                @enderror
            </div>

        </div>

        {{-- ── Post settings ─────────────────────────────────── --}}
        <div class="bg-white border border-gray-200 rounded-2xl p-6 mb-5">

            <h2 class="text-sm font-semibold text-gray-800 mb-4">
                Post Settings
            </h2>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                {{-- Category --}}
                <div>
                    <label class="form-label" for="category_id">
                        Category <span class="text-red-500">*</span>
                    </label>
                    <select
                        id="category_id"
                        name="category_id"
                        class="form-input @error('category_id') border-red-500 @enderror"
                        required
                    >
                        <option value="">Select a category</option>
                        @foreach($categories as $category)
                            <option
                                value="{{ $category->id }}"
                                {{
                                    old('category_id', $post->category_id) == $category->id
                                        ? 'selected'
                                        : ''
                                }}
                            >
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('category_id')
                        <p class="form-error">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Status --}}
                <div>
                    <label class="form-label" for="status">Status</label>
                    <select
                        id="status"
                        name="status"
                        class="form-input @error('status') border-red-500 @enderror"
                    >
                        <option value="draft"
                            {{ old('status', $post->status->value) === 'draft'
                                ? 'selected' : '' }}>
                            Draft
                        </option>
                        <option value="published"
                            {{ old('status', $post->status->value) === 'published'
                                ? 'selected' : '' }}>
                            Published
                        </option>
                    </select>
                    @error('status')
                        <p class="form-error">{{ $message }}</p>
                    @enderror
                </div>

            </div>

            {{-- Tags --}}
            <div class="mt-4">
                <label class="form-label">Tags</label>

                @php
                    // IDs of tags already attached to this post
                    $selectedTags = old('tags', $post->tags->pluck('id')->toArray());
                @endphp

                <div class="flex flex-wrap gap-2">
                    @foreach($tags as $tag)
                        <label
                            class="flex items-center gap-1.5 px-3 py-1.5 rounded-full
                                   border border-gray-200 cursor-pointer text-sm
                                   hover:border-gray-300 transition-colors
                                   has-[:checked]:bg-gray-900
                                   has-[:checked]:border-gray-900
                                   has-[:checked]:text-white"
                        >
                            <input
                                type="checkbox"
                                name="tags[]"
                                value="{{ $tag->id }}"
                                class="hidden"
                                {{ in_array($tag->id, $selectedTags) ? 'checked' : '' }}
                            >
                            {{ $tag->name }}
                        </label>
                    @endforeach
                </div>
            </div>

            {{-- Allow comments --}}
            <div class="mt-4 flex items-center justify-between py-3
                        border-t border-gray-100">
                <div>
                    <p class="text-sm font-medium text-gray-700">Allow comments</p>
                    <p class="text-xs text-gray-400">
                        Let readers comment on this post
                    </p>
                </div>
                <label class="relative inline-flex items-center cursor-pointer">
                    <input
                        type="checkbox"
                        name="allow_comments"
                        value="1"
                        class="sr-only peer"
                        {{ old('allow_comments', $post->allow_comments) ? 'checked' : '' }}
                    >
                    <div class="w-10 h-6 bg-gray-200 rounded-full peer
                                peer-checked:bg-gray-900
                                peer-checked:after:translate-x-4
                                after:content-[''] after:absolute after:top-0.5
                                after:left-0.5 after:bg-white after:rounded-full
                                after:h-5 after:w-5 after:transition-all">
                    </div>
                </label>
            </div>

        </div>

        {{-- ── SEO (collapsible) ─────────────────────────────── --}}
        <div
            class="bg-white border border-gray-200 rounded-2xl mb-5 overflow-hidden"
            x-data="{ open: {{ $post->meta_title || $post->meta_description ? 'true' : 'false' }} }"
        >
            <button
                type="button"
                @click="open = !open"
                class="w-full flex items-center justify-between px-6 py-4
                       text-sm font-semibold text-gray-800 hover:bg-gray-50
                       transition-colors"
            >
                <span class="flex items-center gap-2">
                    <i class="ti ti-search text-gray-400" aria-hidden="true"></i>
                    SEO Settings
                    @if($post->meta_title || $post->meta_description)
                        <span class="text-xs font-normal text-green-500">
                            configured
                        </span>
                    @endif
                </span>
                <i class="ti ti-chevron-down text-gray-400 transition-transform"
                   :class="open ? 'rotate-180' : ''"
                   aria-hidden="true"></i>
            </button>

            <div x-show="open" x-transition class="px-6 pb-6">
                <div class="mb-4">
                    <label class="form-label" for="meta_title">Meta title</label>
                    <input
                        type="text"
                        id="meta_title"
                        name="meta_title"
                        value="{{ old('meta_title', $post->meta_title) }}"
                        placeholder="Defaults to post title"
                        class="form-input"
                    >
                </div>
                <div>
                    <label class="form-label" for="meta_description">
                        Meta description
                    </label>
                    <textarea
                        id="meta_description"
                        name="meta_description"
                        rows="2"
                        placeholder="Defaults to excerpt"
                        class="form-input resize-none"
                    >{{ old('meta_description', $post->meta_description) }}</textarea>
                </div>
            </div>

        </div>

        {{-- ── Action buttons ────────────────────────────────── --}}
        <div class="flex items-center justify-between">

            <a href="{{ route('posts.show', $post) }}"
               class="text-sm text-gray-500 hover:text-gray-700 transition-colors">
                Cancel
            </a>

            <div class="flex items-center gap-3">

                {{-- Save as draft --}}
                <button
                    type="submit"
                    name="status"
                    value="draft"
                    class="border border-gray-300 text-gray-700 px-5 py-2.5
                           rounded-lg text-sm font-medium hover:bg-gray-50
                           transition-colors"
                >
                    Save draft
                </button>

                {{-- Update / Publish --}}
                <button
                    type="submit"
                    name="status"
                    value="{{ $post->is_published ? 'published' : 'published' }}"
                    class="bg-gray-900 text-white px-5 py-2.5 rounded-lg
                           text-sm font-medium hover:bg-gray-700 transition-colors
                           flex items-center gap-2"
                >
                    <i class="ti ti-device-floppy" aria-hidden="true"></i>
                    {{ $post->is_published ? 'Update post' : 'Publish' }}
                </button>

            </div>

        </div>

    </form>

    {{-- ── Danger zone ──────────────────────────────────────── --}}
    @can('delete', $post)
        <div class="mt-8 bg-white border border-red-200 rounded-2xl p-6">

            <h2 class="text-sm font-semibold text-red-600 mb-1">Danger zone</h2>
            <p class="text-xs text-gray-400 mb-4">
                Permanently delete this post. This cannot be undone.
            </p>

            <form
                action="{{ route('posts.destroy', $post) }}"
                method="POST"
                onsubmit="return confirm('Delete \'{{ addslashes($post->title) }}\'? This cannot be undone.')"
            >
                @csrf
                @method('DELETE')
                <button
                    type="submit"
                    class="text-sm font-medium text-red-600 border border-red-200
                           px-4 py-2 rounded-lg hover:bg-red-50 transition-colors"
                >
                    <i class="ti ti-trash" aria-hidden="true"></i>
                    Delete this post
                </button>
            </form>

        </div>
    @endcan

</div>

@endsection

@push('scripts')
<script>
function postForm() {
    return {
        // Pre-fill with existing post data
        title:   @js(old('title', $post->title)),
        excerpt: @js(old('excerpt', $post->excerpt ?? '')),
        body:    @js(old('body', $post->body)),
        preview: null,

        readingTime() {
            const words = this.body
                .trim()
                .split(/\s+/)
                .filter(w => w.length > 0).length;

            if (words === 0) return 'Reading time';

            const minutes = Math.max(1, Math.ceil(words / 200));
            return `~${minutes} min read · ${words} words`;
        },

        handleImagePreview(event) {
            const file = event.target.files[0];
            if (!file) return;

            if (file.size > 2 * 1024 * 1024) {
                alert('Image must be smaller than 2MB.');
                event.target.value = '';
                return;
            }

            const reader = new FileReader();
            reader.onload = (e) => {
                this.preview = e.target.result;
            };
            reader.readAsDataURL(file);
        },
    }
}
</script>
@endpush