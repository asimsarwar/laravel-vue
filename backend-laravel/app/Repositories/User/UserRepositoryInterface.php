<?php

namespace App\Repositories\User;

use App\Models\User;
use Illuminate\Database\Eloquent\Collection;

/**
 * UserRepositoryInterface
 * 
 * Interface defining the contract for user repository operations.
 * This allows for easy swapping of implementations (e.g., Eloquent, Query Builder, etc.)
 */
interface UserRepositoryInterface
{
    /**
     * Get all users
     * 
     * @return Collection Returns a collection of all users
     */
    public function getAll(): Collection;

    /**
     * Find a user by ID
     * 
     * @param int $id The user ID
     * @return User|null Returns the user model or null if not found
     */
    public function findById(int $id): ?User;

    /**
     * Create a new user
     * 
     * @param array $data User data (name, email, password)
     * @return User Returns the created user model
     */
    public function create(array $data): User;

    /**
     * Update an existing user
     * 
     * @param int $id The user ID
     * @param array $data Updated user data
     * @return User Returns the updated user model
     */
    public function update(int $id, array $data): User;

    /**
     * Delete a user by ID
     * 
     * @param int $id The user ID
     * @return bool Returns true if deletion was successful
     */
    public function delete(int $id): bool;
}
