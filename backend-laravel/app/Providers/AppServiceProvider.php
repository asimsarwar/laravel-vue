<?php

namespace App\Providers;

use App\Repositories\User\UserRepository;
use App\Repositories\User\UserRepositoryInterface;
use App\Repositories\Product\ProductRepository;
use App\Repositories\Product\ProductRepositoryInterface;
use App\Services\User\UserService;
use App\Services\User\UserServiceInterface;
use App\Services\LoggerInterface;
use App\Services\FileLogger;
use Illuminate\Support\ServiceProvider;
use App\Contracts\UserPublisher;
use App\Services\User\UserHttpPublisher;
use App\Services\Product\ProductService;
use App\Services\Product\ProductServiceInterface;
use App\Services\Chat\ChatService;
use App\Services\Chat\ChatServiceInterface;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {        
        // Bind the UserRepositoryInterface to its Eloquent implementation
        $this->app->bind(UserRepositoryInterface::class, UserRepository::class);
        
        // Bind the UserServiceInterface to its implementation
        $this->app->bind(UserServiceInterface::class, UserService::class);

        // Bind the UserPublisher to its implementation
        $this->app->bind(UserPublisher::class, UserHttpPublisher::class);

        // Bind the ProductRepositoryInterface to its Eloquent implementation
        $this->app->bind(ProductRepositoryInterface::class, ProductRepository::class);

        // Bind the ProductServiceInterface to its implementation
        $this->app->bind(ProductServiceInterface::class, ProductService::class);

        // Bind the ChatServiceInterface to its implementation
        $this->app->bind(ChatServiceInterface::class, ChatService::class);
        
        // Example 1: Simple Bind (creates new instance each time)
        $this->app->bind(LoggerInterface::class, FileLogger::class);
        
        // Example 2: Singleton Bind (creates ONE instance, reuses it)
        // Uncomment to use singleton instead:
        // $this->app->singleton(LoggerInterface::class, FileLogger::class);
        
        // Example 3: Closure Bind (custom creation logic)
        // Uncomment to use closure binding:
        /*
        $this->app->bind(LoggerInterface::class, function ($app) {
            // You can add custom logic here
            $logFile = config('app.env') === 'production' ? 'production.log' : 'app.log';
            return new FileLogger($logFile);
        });
        */
        
        // Example 4: Conditional Binding (bind different implementations based on environment)
        // Uncomment to use conditional binding:
        /*
        if (config('app.env') === 'production') {
            $this->app->bind(LoggerInterface::class, DatabaseLogger::class);
        } else {
            $this->app->bind(LoggerInterface::class, FileLogger::class);
        }
        */
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
