<?php
declare(strict_types=1);

/**
 * Helper Functions and Core Utilities
 * 
 * This file contains utility functions organized by category for better
 * readability and maintainability:
 * 
 * 1. Core System Functions
 * 2. Path and File Utilities
 * 3. View and Template Helpers
 * 4. Security and Authorization
 * 5. Service Container and Dependency Injection
 * 6. Development and Debug Tools
 */

// =====================================================
// CORE SYSTEM FUNCTIONS
// =====================================================

/**
 * Global Database Function
 * 
 * Provides convenient global access to the database instance with lazy loading.
 * The Database class handles lazy loading internally - actual database connection
 * only occurs when the first query is executed.
 * 
 * Usage: db()->query('SELECT * FROM users WHERE id = ?', [1])
 * 
 * @return \Core\Database\Database The database connection handler
 */
if (!function_exists('db')) {
    function db(): \Core\Database\Database {
        return $GLOBALS['app_database'];
    }
}

/**
 * Quick Service Access Function
 * 
 * Provides convenient access to services through the ServiceContainer.
 * This is a clean shorthand for ServiceContainer::get()
 * 
 * Usage:
 * - service('database')
 * - service('db')  // using nickname
 * - service('router')
 * 
 * @param string $service The service name to retrieve
 * @return object The requested service instance
 */
if (!function_exists('service')) {
    function service(string $service): object {
        return \Core\Container\ServiceContainer::get($service);
    }
}

// =====================================================
// PATH AND FILE UTILITIES
// =====================================================

/**
 * Get absolute path from application root
 *
 * @param string $path Relative path from application root
 * @return string Absolute path
 */
function base_path(string $path = ''): string
{
    return APP_ROOT . ($path ? '/' . ltrim($path, '/') : '');
}

// =====================================================
// VIEW AND TEMPLATE HELPERS
// =====================================================

/**
 * Load and render a view file with optional data
 *
 * @param string $path Path to view file (relative to views directory)
 * @param array $attributes Associative array of variables to extract into view scope
 * @return void
 */
function view(string $path, array $attributes = []): void
{
    // Extract attributes into local scope for the view
    extract($attributes);
    
    // Build the full path to the view file
    $viewPath = base_path('views/' . ltrim($path, '/'));
    
    // Add .view.php extension if not present
    if (!str_ends_with($viewPath, '.php')) {
        $viewPath .= '.view.php';
    }
    
    // Load the view file if it exists
    if (file_exists($viewPath)) {
        require $viewPath;
    } else {
        throw new RuntimeException("View file not found: {$viewPath}");
    }
}

/**
 * Check if current URL matches a value
 * 
 * VIEW HELPER FUNCTION: Used in templates for navigation highlighting
 * and conditional display. This is a stateless utility function that
 * belongs in helpers.php, not Router.php, as it's used by views for
 * presentation logic, not routing dispatch.
 * 
 * @param string $value URL to check against
 * @return bool True if URLs match
 */
function urlIs($value) {
    // Parse the URL to get just the path component, removing query strings
    $currentPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
    
    // Normalize both paths by removing trailing slashes (except for root)
    $currentPath = rtrim($currentPath, '/') ?: '/';
    $value = rtrim($value, '/') ?: '/';
    
    return $currentPath === $value;
}

// =====================================================
// SECURITY AND AUTHORIZATION
// =====================================================

/**
 * Check if the current condition is authorized
 * 
 * CONTROLLER UTILITY FUNCTION: Emergency authorization guard that
 * immediately exits on failure. This is a convenience function for
 * controllers and belongs in helpers.php as it's a general-purpose
 * utility, not routing-specific logic.
 * 
 * @param bool $condition The condition to check
 * @param int $status Optional HTTP status code to set (default: 403)
 * @return void
 */
function authorize(bool $condition, int $status = 403): void
{
    if (!$condition) {
        http_response_code($status);
        require base_path('views/403.view.php');
        exit();
    }
}

/**
 * Abort with HTTP error code and display error page
 * 
 * GLOBAL UTILITY FUNCTION: Emergency exit function that can be called
 * from anywhere (controllers, middleware, etc.) to immediately terminate
 * with an error page. This belongs in helpers.php as it's a stateless
 * convenience function, separate from Router's normal dispatch flow.
 * 
 * @param int $code HTTP status code (default: 404)
 * @return never
 */
function abort(int $code = 404): never
{
    http_response_code($code);
    
    $errorViewPath = base_path("views/{$code}.view.php");
    
    if (file_exists($errorViewPath)) {
        require $errorViewPath;
    } else {
        // Fallback error page
        echo "<h1>{$code} - Error</h1>";
        echo "<p>The page you requested could not be found.</p>";
    }
    
    exit();
}

// =====================================================
// DEVELOPMENT AND DEBUG TOOLS
// =====================================================

/**
 * Debug dump and die function
 * 
 * Dumps a variable's contents and terminates execution.
 * Only use during development.
 * 
 * @param mixed $value The value to dump
 * @return never
 */
function dd($value) {
    echo '<pre>';
    var_dump($value);
    echo '</pre>';
    die();
}
