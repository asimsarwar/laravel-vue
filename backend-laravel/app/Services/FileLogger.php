<?php

namespace App\Services;

/**
 * FileLogger
 * 
 * Example implementation that logs to a file
 */
class FileLogger implements LoggerInterface
{
    protected $logFile;

    public function __construct(string $logFile = 'app.log')
    {
        $this->logFile = storage_path('logs/' . $logFile);
    }

    public function log(string $message): void
    {
        $timestamp = date('Y-m-d H:i:s');
        file_put_contents($this->logFile, "[{$timestamp}] {$message}\n", FILE_APPEND);
    }
}
