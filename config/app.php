<?php
declare(strict_types=1);

/**
 * Application Configuration
 * 
 * This file provides organized configuration settings:
 * 
 * 1. Environment Loading
 * 2. Environment Detection
 * 3. Core Application Settings
 * 4. Database Configuration
 * 5. Server Configuration
 * 6. Security Configuration
 * 
 * SECURITY NOTE:
 * - All sensitive credentials MUST be loaded from environment variables
 * - No fallback values for credentials (forces proper .env configuration)
 * - Application will fail securely if required environment variables are missing
 * - Never commit actual credentials to version control
 */

// =====================================================
// ENVIRONMENT LOADING
// =====================================================

// Load environment variables from .env file if it exists
if (file_exists(APP_ROOT . '/.env')) {
    $env_lines = file(APP_ROOT . '/.env', FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($env_lines as $line) {
        $line = trim($line);
        // Skip comments and empty lines
        if (empty($line) || str_starts_with($line, '#')) continue;
        
        // Split on first = only
        if (str_contains($line, '=')) {
            [$name, $value] = explode('=', $line, 2);
            $name = trim($name);
            $value = trim($value);
            $_ENV[$name] = $value;
            putenv("$name=$value");
        }
    }
}

// =====================================================
// ENVIRONMENT DETECTION
// =====================================================

// Environment type
$env = $_ENV['APP_ENV'] ?? 'development';

return [
    // =====================================================
    // CORE APPLICATION SETTINGS
    // =====================================================
    // Environment settings
    'environment' => $env,
    'display_errors' => filter_var($_ENV['APP_DEBUG'] ?? true, FILTER_VALIDATE_BOOLEAN),
    'log_errors' => true,
    
    // =====================================================
    // DATABASE CONFIGURATION
    // =====================================================
    
    'database' => [
        'host' => $_ENV['DB_HOST'] ?? 'localhost',
        'port' => (int)($_ENV['DB_PORT'] ?? 3306),
        'dbname' => $_ENV['DB_NAME'] ?? throw new RuntimeException('DB_NAME environment variable is required'),
        'charset' => $_ENV['DB_CHARSET'] ?? 'utf8mb4',
        'username' => $_ENV['DB_USER'] ?? throw new RuntimeException('DB_USER environment variable is required'),
        'password' => $_ENV['DB_PASS'] ?? throw new RuntimeException('DB_PASS environment variable is required'),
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
    
    // =====================================================
    // SERVER CONFIGURATION
    // =====================================================
    
    'server' => [
        'memory_limit' => $_ENV['PHP_MEMORY_LIMIT'] ?? '256M',
        'document_root' => $_ENV['APACHE_DOCUMENT_ROOT'] ?? '/var/www/html',
        'port' => (int)($_ENV['APACHE_PORT'] ?? 8080),
    ],
    
    // =====================================================
    // SECURITY CONFIGURATION
    // =====================================================
    
    'security' => [
        // Session security settings
        'session' => [
            'cookie_httponly' => true,        // Prevent JavaScript access to session cookie
            'use_only_cookies' => true,       // Only use cookies for session ID
            'cookie_secure' => filter_var($_ENV['SESSION_SECURE'] ?? false, FILTER_VALIDATE_BOOLEAN), // HTTPS only in production
            'cookie_samesite' => 'Lax',       // CSRF protection
            'use_strict_mode' => true,        // Reject uninitialized session IDs
            'sid_length' => 48,               // Longer session ID for better security
            'sid_bits_per_character' => 6,    // More characters in session ID
            'name' => 'WEBAPP_SID',           // Generic session name
            'gc_maxlifetime' => (int)($_ENV['SESSION_LIFETIME'] ?? 7200), // 2 hours default
            'cookie_lifetime' => 0,           // Session cookie expires when browser closes
        ],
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
    ],
];
