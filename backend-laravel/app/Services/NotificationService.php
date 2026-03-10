<?php

namespace App\Services;

/**
 * NotificationService
 * 
 * Example service that uses LoggerInterface (demonstrates dependency injection)
 */
class NotificationService
{
    protected $logger;

    /**
     * Constructor - LoggerInterface is automatically injected by Service Container!
     */
    public function __construct(LoggerInterface $logger)
    {
        $this->logger = $logger;
    }

    public function sendNotification(string $message): void
    {
        // Do notification logic here
        $this->logger->log("Notification sent: {$message}");
    }
}
