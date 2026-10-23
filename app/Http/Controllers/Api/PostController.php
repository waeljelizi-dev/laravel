<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Post;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use App\Traits\ApiResponse;
class PostController extends Controller
{
    use ApiResponse;
   // GET /api/posts
    public function index(Request $request): JsonResponse
    {
        $posts = Post::with('author.profile', 'category', 'tags')
                     ->withCount('comments')
                     ->published()
                     ->when($request->filled('search'),
                         fn($q) => $q->search($request->search))
                     ->when($request->filled('category'),
                         fn($q) => $q->forCategory($request->category))
                     ->latest('published_at')
                     ->paginate($request->integer('per_page', 15));

        /*return response()->json([
            'data' => $posts->map(fn($post) => $this->formatPost($post)),
            'meta' => [
                'current_page' => $posts->currentPage(),
                'last_page'    => $posts->lastPage(),
                'per_page'     => $posts->perPage(),
                'total'        => $posts->total(),
            ],
        ]);*/

        return $this->success([
            'posts' => $posts->items(),
            'meta'  => [
                'current_page' => $posts->currentPage(),
                'last_page'    => $posts->lastPage(),
                'total'        => $posts->total(),
            ],
        ]);
    }

    
    // GET /api/posts/{post}
    public function show(Post $post): JsonResponse
    {
        $this->authorize('view', $post);

        $post->load([
            'author.profile',
            'category',
            'tags',
            'approvedComments.author.profile',
        ]);

        $post->increment('views_count');

        return response()->json([
            'data' => $this->formatPost($post, detailed: true),
        ]);
    }

    
    // POST /api/posts
    public function store(Request $request): JsonResponse
    {
        $this->authorize('create', Post::class);

        // Check token ability — scoped permissions
        if (! $request->user()->tokenCan('posts:write') &&
            ! $request->user()->tokenCan('*')) {
            return response()->json([
                'message' => 'Token does not have write permission.',
            ], 403);
        }

        $validated = $request->validate([
            'title'       => ['required', 'string', 'max:255',
                              Rule::unique('posts', 'title')],
            'body'        => ['required', 'string', 'min:50'],
            'category_id' => ['required', 'exists:categories,id'],
            'excerpt'     => ['nullable', 'string', 'max:500'],
            'tags'        => ['nullable', 'array'],
            'tags.*'      => ['exists:tags,id'],
            'status'      => ['sometimes', 'in:draft,published'],
        ]);

        $validated['user_id'] = $request->user()->id;
        $validated['status']  = $validated['status'] ?? 'draft';

        if ($validated['status'] === 'published') {
            $validated['published_at'] = now();
        }

        $post = Post::create($validated);
        $post->tags()->sync($validated['tags'] ?? []);
        $post->load('author.profile', 'category', 'tags');

       /* return response()->json([
            'data'    => $this->formatPost($post),
            'message' => 'Post created.',
        ], 201);*/

        return $this->created($post, 'Post created.');
    }

    // PATCH /api/posts/{post}
    public function update(Request $request, Post $post): JsonResponse
    {
        $this->authorize('update', $post);

        $validated = $request->validate([
            'title'       => ['sometimes', 'string', 'max:255',
                              Rule::unique('posts', 'title')->ignore($post->id)],
            'body'        => ['sometimes', 'string', 'min:50'],
            'category_id' => ['sometimes', 'exists:categories,id'],
            'excerpt'     => ['nullable', 'string', 'max:500'],
            'tags'        => ['nullable', 'array'],
            'tags.*'      => ['exists:tags,id'],
            'status'      => ['sometimes', 'in:draft,published'],
        ]);

        if (isset($validated['status'])) {
            if ($validated['status'] === 'published' && is_null($post->published_at)) {
                $validated['published_at'] = now();
            }
            if ($validated['status'] === 'draft') {
                $validated['published_at'] = null;
            }
        }

        $post->update($validated);

        if (isset($validated['tags'])) {
            $post->tags()->sync($validated['tags']);
        }

        $post->load('author.profile', 'category', 'tags');

        return response()->json([
            'data'    => $this->formatPost($post),
            'message' => 'Post updated.',
        ]);
    }

     // DELETE /api/posts/{post}
    public function destroy(Post $post): JsonResponse
    {
        $this->authorize('delete', $post);

        $post->delete();

        //return response()->json(null, 204);
        // 204 No Content — success with no body
        return $this->noContent();    
    }
    
    // ── Private helper — consistent response shape ─────────────

    private function formatPost(Post $post, bool $detailed = false): array
    {
        $data = [
            'id'             => $post->id,
            'title'          => $post->title,
            'slug'           => $post->slug,
            'excerpt'        => $post->excerpt_or_body,
            'cover_image'    => $post->cover_image_url,
            'status'         => $post->status->value,
            'is_featured'    => $post->is_featured,
            'views_count'    => $post->views_count,
            'comments_count' => $post->comments_count ?? 0,
            'reading_time'   => $post->reading_time_label,
            'published_at'   => $post->published_at?->toISOString(),
            'created_at'     => $post->created_at->toISOString(),

            'author' => $post->relationLoaded('author') && $post->author ? [
                'id'       => $post->author->id,
                'name'     => $post->author->name,
                'username' => $post->author->profile?->username,
                'avatar'   => $post->author->avatar_url,
            ] : null,

            'category' => $post->relationLoaded('category') && $post->category ? [
                'id'   => $post->category->id,
                'name' => $post->category->name,
                'slug' => $post->category->slug,
            ] : null,

            'tags' => $post->relationLoaded('tags')
                ? $post->tags->map(fn($t) => [
                    'id'   => $t->id,
                    'name' => $t->name,
                    'slug' => $t->slug,
                ])
                : [],
        ];

        // Extra data for single post view
        if ($detailed) {
            $data['body']     = $post->body;
            $data['comments'] = $post->relationLoaded('approvedComments')
                ? $post->approvedComments->map(fn($c) => [
                    'id'         => $c->id,
                    'body'       => $c->body,
                    'created_at' => $c->created_at->toISOString(),
                    'author'     => [
                        'id'     => $c->author->id,
                        'name'   => $c->author->name,
                        'avatar' => $c->author->avatar_url,
                    ],
                ])
                : [];
        }

        return $data;
    }

}

