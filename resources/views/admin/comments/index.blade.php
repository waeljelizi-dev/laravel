{{-- resources/views/admin/comments/index.blade.php --}}
@extends('admin.layout')

@section('title', 'Comments')

@section('content')
{{-- One alpine scope wraps everything so checkboxes and the bulk bar share 'selected' --}}
<div x-data="{selected: []}">
    {{-- Status tabs --}}
    <div class="flex items-center gap-1 mb-5 bg-white border border-gray-200 rounded-xl p-1 w-fit">
        @foreach([
            ['value' => '' ,         'label' => 'All',      'count' => $counts['all']],
            ['value' => 'pending' ,  'label' => 'Pending',  'count' => $counts['pending']],
            ['value' => 'approved' , 'label' => 'Approved', 'count' => $counts['approved']],
        ] as $tab)
            <a href="{{ request()->fullUrlWithQuery(['status' => $tab['value'], 'page' => null]) }}"
                class="px-3 py-1.5 rounded-lg text-xs font-medium transition-colors
                        {{ request('status', '') === $tab['value']
                          ? 'bg-gray-900 text-white'
                          : 'text-gray-500 hover:text-gray-800'}}">
                {{ $tab['label'] }}
                <span class="ml-1 opacity-60">{{ $tab['count'] }}</span>
            </a>
        @endforeach
    </div>
    {{-- The bulk form is Empty on purpose. Checkboxes and buttons elsewhere join it 
        with form=bulk-form so no form iis nested inside another. --}}
    <form action="{{ route('admin.comments.bulk') }}"
        method="POST"
        id="bulk-form">
        @csrf 
    </form>
        {{-- Bulk action bar --}}
        <div x-show="selected.length > 0" x-cloak
            class="flex items-center gap-4 mb-4 px-4 py-3 bg-gray-800 border 
            border-gray-200 rounded-xl">    
            <span class="text-sm text-gray-200 font-medium">
                <span x-text="selected.length" ></span>
                <span>selected</span> 
            </span>
            <button
                    type="submit" form="bulk-form"
                    name="action" value="approve"
                    class="text-sm font-medium text-white cursor-pointer
                            hover:text-gray-200 transition-colors"
                >Approve selected
            </button>
            <button type="submit" name="action" value="delete"
                    onclick="return confirm('Delete selected comments ?')"
                    class="text-sm font-medium text-gray-400 cursor-pointer 
                            hover:text-gray-300 transition-colors">
                Reject / Delete selected
            </button>
        </div>

        {{-- Comments list--}}
        <div class="bg-white border border-gray-200 rounded-xl overflow-hidden">
            @if($comments->isNotEmpty())
                {{-- Select all on this page --}}
                <div class="flex items-center gap-3 px-5 py-3 border-b border-gray-100 bg-gray-50">
                    <input type="checkbox" class="rounded border-gray-300"
                        @change="selected = $event.target.checked
                            ? @js($comments->pluck('id')->map(fn ($id) => (string) $id)->all())
                            : []"
                        :checked="selected.length === {{ $comments->count() }}">
                    <span class="text-xs text-gray-500">Select all on this page</span>
                </div>
            @endif
            @forelse($comments as $comment)
                <div class="flex items-start gap-4 px-5 py-4
                            border-b border-gray-50 last:border-0
                            hover:bg-gray-50 transition-colors">
                    {{-- Checkbox --}}
                    <input type="checkbox" form="bulk-form"
                        name="ids[]"
                        value="{{ $comment->id }}"
                        x-model="selected"
                        class="mt-1 rounded border-gray-300 flex-shrink-0"
                    >

                    {{-- Avatar --}}
                    <img src="{{ $comment->author->avatar_url }}"
                        class="w-8 h-8 rounded-full flex-shrink-0 mt-0.5">

                    {{-- Content --}}
                    <div class="flex-1 min-w-0">
                        <div class="flex items-center gap-2 mb-1 flex-wrap">
                            <span class="text-sm font-medium text-gray-800">
                                {{ $comment->author->name}}
                            </span>
                            <span class="text-xs text-gray-400">on</span>
                            @if($comment->post->trashed())
                                <span class="text-xs text-gray-400 italic">
                                    {{$comment->post->title}} (deleted post)
                                </span>
                            @else
                                <a href="{{ route('posts.show', $comment->post) }}"
                                    target="_blank"
                                    class="text-xs text-blue-500 hover:underline truncate
                                        max-w-xs">
                                    {{ $comment->post->title }}
                                </a>
                            @endif
                            <span class="text-xs text-gray-400">
                                . {{ $comment->created_at->diffForHumans()}}
                            </span>
                            {{-- Status --}}
                            <span class="text-xs font-medium px-2 py-0.5 rounded-lg
                                    {{ $comment->is_approved 
                                        ? 'bg-green-50 text-green-700'
                                        : 'bg-yellow-50 text-yellow-700' }}">
                                {{ $comment->is_approved ? 'Approved': 'Pending'}}
                            </span>
                        </div>
                        <p class="text-sm text-gray-600 leading-relaxed">
                            {{ $comment->body }}
                        </p>
                    </div> 
                    {{-- Actions : each is its --}}
                    <div class="flex items-center gap-3 flex-shrink-0">
                        @unless($comment->is_approved)
                            <form action="{{ route('admin.comments.approve', $comment)}}"
                                method="POST">
                                @csrf @method('PATCH')
                                <button class="text-xs text-green-600 font-medium cursor-pointer
                                            hover:text-green-800 transition-colors">
                                    Approve
                                </button>
                            </form>
                        @endunless
                        <form action="{{ route('admin.comments.destroy', $comment)}}"
                                method="POST"
                                onsubmit='return confirm("{{$comment->is_approved ? 'Delete': 'Reject'}} this comment?")'>
                                @csrf @method('DELETE')
                                <button class="text-xs text-red-400 font-semibold cursor-pointer
                                            hover:text-red-600 transition-colors">
                                    {{ $comment->is_approved ? 'Delete': 'Reject'}}
                                </button>
                        </form>
                    </div>
                </div>
            @empty
                <div class="px-5 py-12 text-center text-sm text-gray-400">
                    No comments found.
                </div>
            @endforelse
        </div>
        @if($comments->hasPages())
            <div class="mt-4">{{ $comments->links() }}</div>
        @endif
</div>
@endsection