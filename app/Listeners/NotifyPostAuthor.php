<?php

namespace App\Listeners;

use App\Events\CommentPosted;
use App\Models\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Str;

class NotifyPostAuthor implements ShouldQueue
{
    public string $queue = 'notifications';
    public int $tries =  3;
    

    /**
     * Handle the event.
     */
    public function handle(CommentPosted $event): void
    {
        $comment = $event->comment;
        $post = $event->post;

        //Don't notify if author commented on their own post
        if($comment->user_id === $post->user_id){
            return;
        }

        Notification::create([
            'user_id'   => $post->user_id,
            'type'      => 'comment',
            'title'     => "{$comment->author->name} commented on your post",
            'body'      => Str::limit($comment->body, 100),
            'data'      => [
                'comment_id'    => $comment->id,
                'post_id'       => $post->id,
                'post_url'      => route('posts.show', $post) . '#comment-'.$comment->id 
            ],
        ]);
    }
}
