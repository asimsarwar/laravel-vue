<?php

namespace App\Repositories\User;

use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Hash;

/**
 * UserRepository
 * 
 * Eloquent implementation of UserRepositoryInterface.
 * Handles all database operations for users using Eloquent ORM.
 */
class UserRepository implements UserRepositoryInterface
{
    /**
     * User model instance
     * 
     * @var User
     */
    protected $model;

    /**
     * Constructor
     * 
     * @param User $model
     */
    public function __construct(User $model)
    {
        $this->model = $model;
    }

    /**
     * Get all users
     * 
     * @return Collection Returns a collection of all users
     */
    public function getAll(): Collection
    {
        return $this->model->all();
    }

    /**
     * Find a user by ID
     * 
     * @param int $id The user ID
     * @return User|null Returns the user model or null if not found
     */
    public function findById(int $id): ?User
    {
        return $this->model->find($id);
    }

    /**
     * Create a new user
     * 
     * @param array $data User data (name, email, password)
     * @return User Returns the created user model
     */
    public function create(array $data): User
    {
        // Hash password if provided
        if (isset($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        }

        return $this->model->create($data);
    }

    /**
     * Update an existing user
     * 
     * @param int $id The user ID
     * @param array $data Updated user data
     * @return User Returns the updated user model
     */
    public function update(int $id, array $data): User
    {
        // Find the user
        $user = $this->findById($id);

        // Hash password if provided
        if (isset($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        }

        // Update user attributes
        $user->update($data);

        // Refresh and return the updated model
        return $user->fresh();
    }

    /**
     * Delete a user by ID
     * 
     * @param int $id The user ID
     * @return bool Returns true if deletion was successful
     */
    public function delete(int $id): bool
    {
        $user = $this->findById($id);
        
        if ($user) {
            return $user->delete();
        }

        return false;
    }
}
