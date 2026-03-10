<?php

namespace App\Contracts;

use App\Models\User;

interface UserPublisher
{
    public function publish(User $user): void;
}