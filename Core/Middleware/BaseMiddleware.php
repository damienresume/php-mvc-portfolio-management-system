<?php
declare(strict_types=1);

namespace Core\Middleware;

/**
 * Base Middleware - Shared authentication logic for all middleware
 */
abstract class BaseMiddleware
{
    /**
     * Check if user is authenticated
     */
    protected static function isAuthenticated(): bool
    {
        return session_status() === PHP_SESSION_ACTIVE 
            && !empty($_SESSION['logged_in']) 
            && $_SESSION['logged_in'] === true;
    }
}

