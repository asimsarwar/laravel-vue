<?php

namespace App\Services\User;

use App\Models\User;
use Illuminate\Database\Eloquent\Collection;

/**
 * UserServiceInterface
 * 
 * Interface defining the contract for user service operations.
 * This allows for easy swapping of implementations and better testability.
 */
interface UserServiceInterface
{
    /**
     * Get all users
     * 
     * @return Collection Returns a collection of all users
     */
    public function getAllUsers(): Collection;

    /**
     * Get a user by ID
     * 
     * @param int $id The user ID
     * @return User Returns the user model
     * @throws \Illuminate\Database\Eloquent\ModelNotFoundException If user not found
     */
    public function getUserById(int $id): User;

    /**
     * Create a new user
     * 
     * @param array $data User data (name, email, password)
     * @return User Returns the created user model
     */
    public function createUser(array $data): User;

    /**
     * Update an existing user
     * 
     * @param int $id The user ID
     * @param array $data Updated user data
     * @return User Returns the updated user model
     * @throws \Illuminate\Database\Eloquent\ModelNotFoundException If user not found
     */
    public function updateUser(int $id, array $data): User;

    /**
     * Delete a user by ID
     * 
     * @param int $id The user ID
     * @return bool Returns true if deletion was successful
     * @throws \Illuminate\Database\Eloquent\ModelNotFoundException If user not found
     */
    public function deleteUser(int $id): bool;
}
