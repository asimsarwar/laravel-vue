<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;

/**
 * DatabaseLogger
 * 
 * Example implementation that logs to database
 */
class DatabaseLogger implements LoggerInterface
{
    public function log(string $message): void
    {
        DB::table('logs')->insert([
            'message' => $message,
            'created_at' => now(),
        ]);
    }
}
