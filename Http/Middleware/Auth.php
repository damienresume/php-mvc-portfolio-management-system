<?php
declare(strict_types=1);

namespace Http\Middleware;

/**
 * Auth Middleware - Minimal authentication guard
 */
class Auth extends BaseMiddleware
{
    public static function handle(): void
    {
        if (!self::isAuthenticated()) {
            header('Location: /login');
            exit;
        }
    }
}
