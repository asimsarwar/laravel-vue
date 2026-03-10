<?php

namespace App\Services;

/**
 * LoggerInterface
 * 
 * Example interface to demonstrate Service Container bindings
 */
interface LoggerInterface
{
    public function log(string $message): void;
}
