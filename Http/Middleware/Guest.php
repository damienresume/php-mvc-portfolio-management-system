<?php
declare(strict_types=1);

namespace Http\Middleware;

/**
 * Guest Middleware - Minimal guest-only guard
 */
class Guest extends BaseMiddleware
{
    public static function handle(): void
    {
        if (self::isAuthenticated()) {
            header('Location: /');
            exit;
        }
    }
}

