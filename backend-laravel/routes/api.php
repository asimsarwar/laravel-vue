<?php

use App\Http\Controllers\Api\AgentPromptController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\ServiceContainerController;
use App\Http\Controllers\Api\ConversationalAgentController;

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/user', function (Request $request) {
        return $request->user();
    });
    // User Crud routes

    Route::controller(UserController::class)
        ->prefix('users')
        ->group(function () {
            Route::get('/', 'getUsers');
            Route::get('/{id}', 'getUserById');
            Route::post('/', 'createUser');
            Route::put('/{id}', 'updateUser');
            Route::delete('/{id}', 'deleteUser');
        });

    // Product CRUD routes
    Route::controller(ProductController::class)
        ->prefix('products')
        ->group(function () {
            Route::get('/', 'index');           // GET /products
            Route::get('/{id}', 'show');        // GET /products/{id}
            Route::post('/', 'store');          // POST /products
            Route::put('/{id}', 'update');      // PUT /products/{id}
            Route::delete('/{id}', 'destroy');  // DELETE /products/{id}
        });
    
    });

Route::controller(ConversationalAgentController::class)
    ->prefix('chat-agent')
    ->group(function () {
        Route::get('/get-chat', 'showConversation')->name('chat-agent.showConversation');
        Route::post('/start-conversation', 'startConversation')->name('chat.start');
        Route::post('/continue-conversation', 'continueConversation')->name('chat.continue');
        Route::delete('/delete-chat', 'destroyConversation')->name('chat-agent.destroy');
    });

// ============================================
// SERVICE CONTAINER (for testing)
// ============================================
Route::prefix('service-container')->group(function () {
    Route::get('/make', [ServiceContainerController::class, 'make']);
    Route::get('/resolve', [ServiceContainerController::class, 'resolve']);
    Route::get('/method-injection', [ServiceContainerController::class, 'methodInjection']);
    Route::get('/nested', [ServiceContainerController::class, 'nestedDependencies']);
    Route::get('/runtime-binding', [ServiceContainerController::class, 'runtimeBinding']);
    Route::get('/check-binding', [ServiceContainerController::class, 'checkBinding']);
});

// ===== API RATE LIMITING EXAMPLES =====

// Basic rate limiting - 10 requests per minute
Route::get('/public', function () {
    return ['message' => 'Public API response'];
})->middleware('throttle:10');

// Rate limiting with custom time window
Route::get('/limited', function () {
    return ['message' => 'Limited API response'];
})->middleware('throttle:60,1'); // 60 requests per 1 minute

// Rate limiting with custom window (5 minutes)
Route::get('/extended', function () {
    return ['message' => 'Extended API response'];
})->middleware('throttle:10,5'); // 10 requests per 5 minutes

// Per-user rate limiting using route parameter
// Route::get('/user/{id}', function (string $id) {
//     return ['user_id' => $id, 'message' => 'User-specific API response'];
// })->middleware('throttle:5,1'); // 5 requests per minute per user

// Different rate limits for different user types
Route::get('/premium', function () {
    return ['message' => 'Premium API response'];
})->middleware('throttle:premium'); // Uses named limit from RouteServiceProvider

// Route::get('/check-agent', [AgentPromptController::class, 'helloWorld']);\
Route::get('/check-agent', [AgentPromptController::class, 'helloWorld'])
    ->middleware('throttle:4,1'); // Only 3 requests per minute
Route::post('/check-agent', [AgentPromptController::class, 'promptWithInput'])
    ->middleware('throttle:4,1'); // Only 4 requests per minute
