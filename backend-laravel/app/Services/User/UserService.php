<?php

namespace App\Services\User;

use App\Repositories\User\UserRepositoryInterface;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use App\Contracts\UserPublisher;

/**
 * UserService
 * 
 * Service layer for user business logic operations.
 * Handles business rules and orchestrates repository calls.
 */
class UserService implements UserServiceInterface
{
    /**
     * User repository instance
     * 
     * @var UserRepositoryInterface
     */
    protected $userRepository;

    /**
     * User publisher instance
     * 
     * @var UserPublisher
     */
    protected $userPublisher;

    /**
     * Constructor
     * 
     * @param UserRepositoryInterface $userRepository
     */
    public function __construct(UserRepositoryInterface $userRepository, UserPublisher $userPublisher)
    {
        $this->userRepository = $userRepository;
        $this->userPublisher = $userPublisher;
    }

    /**
     * Get all users
     * 
     * @return Collection Returns a collection of all users
     */
    public function getAllUsers(): Collection
    {
        return $this->userRepository->getAll();
    }

    /**
     * Get a user by ID
     * 
     * @param int $id The user ID
     * @return User Returns the user model
     * @throws ModelNotFoundException If user not found
     */
    public function getUserById(int $id): User
    {
        $user = $this->userRepository->findById($id);
        
        if (!$user) {
            throw new ModelNotFoundException("User with ID {$id} not found.");
        }
        
        return $user;
    }

    /**
     * Create a new user
     * 
     * Business logic: Validates and creates a new user.
     * Additional business rules can be added here (e.g., send welcome email, assign default role).
     * 
     * @param array $data User data (name, email, password)
     * @return User Returns the created user model
     */
    public function createUser(array $data): User
    {
        // Business logic: Create user via repository
        $user = $this->userRepository->create($data);
        
        // Future: Could add business logic here like:
        // - Send welcome email
        // - Assign default role
        // - Create user profile
        // - Log user creation

        $this->userPublisher->publish($user);
        
        return $user;
    }

    /**
     * Update an existing user
     * 
     * Business logic: Updates user information.
     * Handles password updates separately (only if provided).
     * 
     * @param int $id The user ID
     * @param array $data Updated user data
     * @return User Returns the updated user model
     * @throws ModelNotFoundException If user not found
     */
    public function updateUser(int $id, array $data): User
    {
        // Check if user exists
        $user = $this->userRepository->findById($id);
        
        if (!$user) {
            throw new ModelNotFoundException("User with ID {$id} not found.");
        }
        
        // Business logic: Only include password if it's provided
        // The repository will handle password hashing
        $updateData = [
            'name' => $data['name'],
            'email' => $data['email'],
        ];
        
        if (isset($data['password']) && !empty($data['password'])) {
            $updateData['password'] = $data['password'];
        }
        
        // Update user via repository
        $user = $this->userRepository->update($id, $updateData);
        
        // Future: Could add business logic here like:
        // - Send update notification email
        // - Log user update
        // - Clear user cache
        
        return $user;
    }

    /**
     * Delete a user by ID
     * 
     * Business logic: Deletes a user from the system.
     * 
     * @param int $id The user ID
     * @return bool Returns true if deletion was successful
     * @throws ModelNotFoundException If user not found
     */
    public function deleteUser(int $id): bool
    {
        // Check if user exists
        $user = $this->userRepository->findById($id);
        
        if (!$user) {
            throw new ModelNotFoundException("User with ID {$id} not found.");
        }
        
        // Business logic: Delete user via repository
        $deleted = $this->userRepository->delete($id);
        
        // Future: Could add business logic here like:
        // - Send deletion notification
        // - Archive user data
        // - Log user deletion
        
        return $deleted;
    }
}
