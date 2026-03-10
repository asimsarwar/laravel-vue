<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Cache;
use App\Enums\Category;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/cache', function () {
    echo('cached value');
    return Cache::get('key');
});

// Route::match - only handles GET and POST on the same URI
// Other methods will return 405 (Method Not Allowed).
Route::match(['get', 'post'], '/match-example', function () {
    return 'Handled by Route::match for method: ' . request()->method();
});

// Route::any - handles any HTTP method on this URI
// All other methods will show same response as GET.
Route::any('/any-example', function () {
    return 'Handled by Route::any for method: ' . request()->method();
});

// Route::redirect - Creates a 301 redirect from one URI to another
// This is a shortcut for creating redirect responses
Route::redirect('/here', '/there', 301);

// Additional redirect examples for better understanding
Route::redirect('/old-page', '/new-page'); // Defaults to 302 redirect
Route::redirect('/temporary', '/permanent', 307); // Temporary redirect

// ===== ROUTE PARAMETER CONSTRAINTS EXAMPLES =====

// whereNumber() - Only numeric values allowed
Route::get('/user/{id}/{name}', function (string $id, string $name) {
    return "User ID: {$id}, Name: {$name}";
})->whereNumber('id')->whereAlpha('name');

// whereAlphaNumeric() - Only alphanumeric characters allowed
Route::get('/user/{name}', function (string $name) {
    return "Username: {$name}";
})->whereAlphaNumeric('name');

// whereUuid() - Only valid UUID format allowed
Route::get('/user/{id}', function (string $id) {
    return "User UUID: {$id}";
})->whereUuid('id');

// whereUlid() - Only valid ULID format allowed (newer than UUID)
Route::get('/user/{id}', function (string $id) {
    return "User ULID: {$id}";
})->whereUlid('id');

// whereIn() - Only specific values allowed
Route::get('/category/{category}', function (string $category) {
    return "Category: {$category}";
})->whereIn('category', ['movie', 'song', 'painting']);

// whereIn() with Enum cases - Using enum values
// Note: You'll need to create CategoryEnum for this example
Route::get('/category/{category}', function (string $category) {
    return "Category (enum): {$category}";
})->whereIn('category', ['movie', 'song', 'painting']); // Simplified version

// ===== DOMAIN ROUTING EXAMPLE =====

// Subdomain routing - routes based on subdomain
// Route::domain('{account}.example.com')->group(function () {
//     Route::get('/user/{id}', function (string $account, string $id) {
//         return "Account: {$account}, User ID: {$id}";
//     });
// });

// ===== ENUM ROUTING EXAMPLE =====

Route::get('/categories/{category}', function (Category $category) {
    return $category->value;
});