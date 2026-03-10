<?php

namespace App\Services\User;

use App\Contracts\UserPublisher;
use App\Models\User;
use Illuminate\Support\Facades\Log;

class UserHttpPublisher implements UserPublisher
{
    public function publish(User $user): void
    {
        // In real life: call HTTP API, dispatch job, etc.
        Log::info('Publishing user', [
            'id'    => $user->id,
            'email' => $user->email,
        ]);
    }
}