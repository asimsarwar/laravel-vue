<?php

namespace Tests\Feature;

use App\Models\User;
use App\Contracts\UserPublisher;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use Mockery;

class UserPublicTest extends TestCase
{
    use RefreshDatabase;

    public function test_publishes_user_after_creation(): void
    {
        // Create an existing user to act as (required: POST /api/users is under auth:sanctum)
        $actingUser = User::factory()->create();

        $payload = [
            'name'     => 'Test User',
            'email'    => 'test@example.com',
            'password' => 'password123',
        ];

        // Mock the UserPublisher and register it in the container so the service uses it
        $userPublisher = Mockery::mock(UserPublisher::class);
        $userPublisher->shouldReceive('publish')
            ->once()
            ->with(Mockery::on(function (User $user) use ($payload) {
                return $user->email === $payload['email'];
            }));
        $this->app->instance(UserPublisher::class, $userPublisher);

        // Hit your API endpoint that uses UserService::createUser (must be authenticated)
        $this->actingAs($actingUser, 'sanctum')
            ->postJson('/api/users', $payload)
            ->assertCreated();
    }
}