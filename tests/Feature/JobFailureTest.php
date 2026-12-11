<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Jobs\SendWelcomeEmail;
use App\Models\User;
use Illuminate\Support\Facades\Log;

class JobFailureTest extends TestCase
{
    use RefreshDatabase;
    
    public function test_a_failed_welcome_email_is_logged_with_the_user_id(): void 
    {
        Log::spy();
        $user = User::factory()->create();

        (new SendWelcomeEmail($user))->failed(new \RuntimeException('SMTP is down'));

        Log::shouldHaveReceived('error')
            ->once()
            ->withArgs(fn(string $message, array $context) => $context['user_id'] === $user->id);
    }
}
