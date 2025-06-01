<?php
declare(strict_types=1);

/**
 * Environment Configuration
 * 
 * This file loads environment-specific settings from .env file
 * and provides configuration for the application.
 * 
 * SECURITY NOTE:
 * Sensitive credentials are loaded from environment variables,
 * never stored directly in this file.
 */

// Load environment variables from .env file if it exists
if (file_exists(APP_ROOT . '/.env')) {
    $env_lines = file(APP_ROOT . '/.env', FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($env_lines as $line) {
        if (strpos($line, '#') === 0 || empty($line)) continue;
        list($name, $value) = explode('=', $line, 2);
        $_ENV[trim($name)] = trim($value);
        putenv(sprintf('%s=%s', trim($name), trim($value)));
    }
}

// Environment type
$env = $_ENV['APP_ENV'] ?? 'development';

return [
    // Environment settings
    'environment' => $env,
    'display_errors' => filter_var($_ENV['APP_DEBUG'] ?? true, FILTER_VALIDATE_BOOLEAN),
    'log_errors' => true,
    
    // Database configuration using environment variables
    'database' => [
        'host' => $_ENV['DB_HOST'] ?? 'localhost',
        'port' => (int)($_ENV['DB_PORT'] ?? 3306),
        'dbname' => $_ENV['DB_NAME'] ?? 'portfolio',
        'charset' => $_ENV['DB_CHARSET'] ?? 'utf8mb4',
        'username' => $_ENV['DB_USER'] ?? '',
        'password' => $_ENV['DB_PASS'] ?? '',
        'options' => [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
            PDO::ATTR_TIMEOUT => (int)($_ENV['DB_TIMEOUT'] ?? 5),
            PDO::ATTR_PERSISTENT => false,
        ],
        'max_retries' => (int)($_ENV['DB_MAX_RETRIES'] ?? 3),
        'retry_delay' => (int)($_ENV['DB_RETRY_DELAY'] ?? 2),
    ],
    
    // Web server configuration
    'server' => [
        'memory_limit' => $_ENV['PHP_MEMORY_LIMIT'] ?? '256M',
        'document_root' => $_ENV['APACHE_DOCUMENT_ROOT'] ?? '/var/www/html',
        'port' => (int)($_ENV['APACHE_PORT'] ?? 8080),
    ],
    
    // Security settings
    'security' => [
        'headers' => [
            'X-Content-Type-Options' => 'nosniff',
            'X-Frame-Options' => 'SAMEORIGIN',
            'X-XSS-Protection' => '1; mode=block',
            'Referrer-Policy' => 'strict-origin-when-cross-origin',
            'Content-Security-Policy' => $env === 'development'
                ? "default-src * 'unsafe-inline' 'unsafe-eval'; img-src * data:; connect-src *"  // Relaxed for development
                : "default-src 'self'; script-src 'self' https://cdn.tailwindcss.com; style-src 'self' 'unsafe-inline' https://fonts.googleapis.com; img-src 'self' data:; connect-src 'self'", // Stricter for production
            'Strict-Transport-Security' => 'max-age=31536000; includeSubDomains',
        ],
        'cookies' => [
            'secure' => filter_var($_ENV['SECURE_COOKIES'] ?? false, FILTER_VALIDATE_BOOLEAN),
            'httponly' => true,
            'samesite' => 'Lax',
        ],
        'session' => [
            'secure' => filter_var($_ENV['SESSION_SECURE'] ?? false, FILTER_VALIDATE_BOOLEAN),
        ],
    ],
];
