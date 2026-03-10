<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\User\UserRequest;
use App\Services\User\UserServiceInterface;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\ModelNotFoundException;

/**
 * UserController
 * 
 * Handles all user-related API operations including CRUD operations
 * for managing users in the system.
 */
class UserController extends Controller
{
    /**
     * User service instance
     * 
     * @var UserServiceInterface
     */
    protected $userService;

    /**
     * Constructor
     * 
     * @param UserServiceInterface $userService
     */
    public function __construct(UserServiceInterface $userService)
    {
        $this->userService = $userService;
    }

    /**
     * Get all users
     * 
     * Retrieves and returns a list of all users in the system.
     * 
     * @return \Illuminate\Http\JsonResponse Returns JSON response containing all users
     */
    public function getUsers()
    {
        $users = $this->userService->getAllUsers();
        
        return response()->json([
            'users' => $users
        ]);
    }

    /**
     * Delete a user by ID
     * 
     * Deletes a user from the system based on the provided user ID.
     * 
     * @param Request $request The HTTP request containing the user ID
     * @return \Illuminate\Http\JsonResponse Returns JSON response with success message
     */
    public function deleteUser(Request $request)
    {
        try {
            // Delete the user using the service
            $this->userService->deleteUser($request->id);
            
            return response()->json([
                'message' => 'User deleted successfully'
            ]);
        } catch (ModelNotFoundException $e) {
            return response()->json([
                'message' => 'User not found'
            ], 404);
        }
    }

    /**
     * Update an existing user
     * 
     * Updates user information including name, email, and password.
     * Password is automatically hashed before saving (if provided).
     * 
     * @param UserRequest $request The validated HTTP request containing user ID and updated fields (name, email, password)
     * @return \Illuminate\Http\JsonResponse Returns JSON response with success message
     */
    public function updateUser(UserRequest $request)
    {
        try {
            // Prepare data for update
            $data = [
                'name' => $request->name,
                'email' => $request->email,
            ];
            
            // Only include password if it's provided in the request
            if ($request->filled('password')) {
                $data['password'] = $request->password;
            }
            
            // Update user using the service
            $user = $this->userService->updateUser($request->id, $data);
            
            return response()->json([
                'message' => 'User updated successfully',
                'user' => $user
            ]);
        } catch (ModelNotFoundException $e) {
            return response()->json([
                'message' => 'User not found'
            ], 404);
        }
    }

    /**
     * Get a single user by ID
     * 
     * Retrieves and returns a specific user's information based on the provided user ID.
     * 
     * @param Request $request The HTTP request containing the user ID
     * @return \Illuminate\Http\JsonResponse Returns JSON response containing the user data
     */
    public function getUserById(Request $request)
    {
        try {
            // Get user using the service
            $user = $this->userService->getUserById($request->id);
            
            return response()->json([
                'user' => $user
            ]);
        } catch (ModelNotFoundException $e) {
            return response()->json([
                'message' => 'User not found'
            ], 404);
        }
    }

    /**
     * Create a new user
     * 
     * Creates a new user in the system with the provided name, email, and password.
     * Password is automatically hashed before saving.
     * 
     * @param UserRequest $request The validated HTTP request containing user data (name, email, password)
     * @return \Illuminate\Http\JsonResponse Returns JSON response with success message
     */
    public function createUser(UserRequest $request)
    {
        // Create user using the service
        $user = $this->userService->createUser([
            'name' => $request->name,
            'email' => $request->email,
            'password' => $request->password,
        ]);
        
        return response()->json([
            'message' => 'User created successfully',
            'user' => $user
        ], 201);
    }
}