<?php

use App\Jobs\SendWelcomeEmail;
use App\Jobs\NotifyFollowers;
use App\Jobs\ProcessCoverImage;
use Illuminate\Support\Facades\Queue;

class JobTest{
    public function test_welcome_email_dispatched_on_register():void{
        //Fake the queue - no jobs actually run
        Queue::fake();
        $response = $this->post('/register', [
            'name'                  => 'Test User',
            'email'                 => 'test@example.com',
            'password'              => 'password123',
            'password_confirmation' => 'passwrod123',
        ]);

        $response->assertRedirect(route('dashboard'));

        //Assert the job was pushed to the queue
        Queue::assertPushed(SendWelcomeEmail::class, function($job){
            return $job->user->email === 'test@example.com';
        });

        //Assert it was pushed exactly once
        Queue::assertPushedTimes(SendWelcomeEmail::class, 1);
    }

    public function test_notify_followers_dispatched_on_publish():void{
        //Fake the queue - no jobs actually run
        Queue::fake();

        $user = User::factory()->create();
        $post = Post::factory()->draft()->for($user, 'author')->create();

        $this->actingAs($user)
            ->patch("/posts/{$post->slug}", [
                'title' => $post->title,
                'body'  => $post->body,
                'category_id' => $post->category_id,
                'status'    => 'published',
            ]);

        Queue::assertPushed(NotifyFollowers::class, fn($job) => 
            $job->post->id === $post->id
        );
    }

    public function test_nothing_queued_when_staying_draft():void{
        //Fake the queue - no jobs actually run
        Queue::fake();

        $post = Post::factory()->draft()->create();
        $this->actingAs($post->author)
            ->patch("/posts/{$post->slug}", [
                'title'     => 'New Title',
                'body'      => $post->body,
                'category_id'   => $post->category_id,
                'status'    => 'draft',
            ]);
        Queue::assertNotPushed(NotifyFollowers::class);
    }

    //Test the job itself runs correctly
    public function test_cleanup_job_deletes_old_notifications():void{
        //Create old read notifications
        $old = Notification::factory(5)->create([
            'read_at'   => now()->subDays(40),
            'created_at'=> now()->subDays(40), 
        ]);

        //Create recent notifications - should not be deleted
        $recent = Notification::factory(5)->create([
            'read_at'   => now()->subDays(5),
            'created_at'=> now()->subDays(5), 
        ]);

        //Run the job synchronously in the test
        (new CleanupOldNotifications(30))->handle();

        $this->assertDatabaseMissing('notifications', ['id'=> $old->first()->id]);
        $this->assertDatabaseHas('notifications', ['id'=> $recent->first()->id]);
    }
}