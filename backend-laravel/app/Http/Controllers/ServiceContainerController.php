<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Services\LoggerInterface;
use App\Services\NotificationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;

/**
 * ServiceContainerController
 * 
 * This controller demonstrates different ways to use the Service Container
 */
class ServiceContainerController extends Controller
{
    /**
     * Example 1: Automatic Dependency Injection via Constructor
     * 
     * Laravel automatically resolves LoggerInterface from the container
     */
    public function __construct(LoggerInterface $logger)
    {
        // $logger is automatically injected!
        // Laravel looks up LoggerInterface in the container
        // and provides the bound implementation
    }

    /**
     * Example 2: Using make() to resolve from container manually
     */
    public function make(Request $request)
    {
        // Manually resolve from container
        $logger = app()->make(LoggerInterface::class);
        // OR
        $logger = App::make(LoggerInterface::class);
        
        $logger->log('Manual resolution working');
        
        return response()->json(['message' => 'Check logs!']);
    }

    /**
     * Example 3: Using resolve() helper (shorthand for make)
     */
    public function resolve(Request $request)
    {
        // resolve() is a helper function
        $logger = resolve(LoggerInterface::class);
        
        $logger->log('Using resolve() helper working');
        
        return response()->json(['message' => 'Check logs!']);
    }

    /**
     * Example 4: Dependency injection in method (Laravel 5.5+)
     */
    public function methodInjection(LoggerInterface $logger)
    {
        // Laravel can inject dependencies directly into route methods too!
        $logger->log('Method injection working');
        
        return response()->json(['message' => 'Check logs!']);
    }

    /**
     * Example 5: Nested dependencies (NotificationService needs LoggerInterface)
     */
    public function nestedDependencies(NotificationService $notificationService)
    {
        // Laravel automatically resolves NotificationService
        // Which needs LoggerInterface, which is also resolved automatically!
        $notificationService->sendNotification('Hello from nested dependencies working!');
        
        return response()->json(['message' => 'Check logs!']);
    }

    /**
     * Example 6: Binding on the fly (runtime binding)
     */
    public function runtimeBinding(Request $request)
    {
        // Bind something temporarily
        app()->bind(LoggerInterface::class, function ($app) {
            return new \App\Services\FileLogger('runtime.log');
        });
        
        $logger = resolve(LoggerInterface::class);
        $logger->log('Runtime binding working');
        
        return response()->json(['message' => 'Check logs!']);
    }

    /**
     * Example 7: Check if something is bound
     */
    public function checkBinding()
    {
        $isBound = app()->bound(LoggerInterface::class);
        
        return response()->json([
            'is_bound' => $isBound,
            'message' => $isBound 
                ? 'LoggerInterface is bound in container' 
                : 'LoggerInterface is NOT bound in container'
        ]);
    }
}
