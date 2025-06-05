<?php
declare(strict_types=1);

/**
 * Helper Functions and Core Utilities
 * 
 * This file contains utility functions and core functionality used throughout
 * the application, including the class autoloader.
 */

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

/**
 * Check if current URL matches a value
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

/**
 * PSR-4 Class Autoloader
 * 
 * Automatically loads class files based on their namespace and class name.
 * Follows PSR-4 autoloading standard where namespace \App maps to /Core directory.
 * 
 * @param string $className Fully qualified class name
 */
spl_autoload_register(function ($className) {
    // Convert namespace separators to directory separators
    $className = str_replace('\\', DIRECTORY_SEPARATOR, $className);
    
    // Remove the "App\" namespace prefix to match directory structure
    $className = str_replace('App' . DIRECTORY_SEPARATOR, '', $className);
    
    // Build the complete file path
    $file = APP_ROOT . '/Core/' . $className . '.php';
    
    // Load the file if it exists
    if (file_exists($file)) {
        require $file;
    }
});

/**
 * Check if the current condition is authorized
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

/**
 * Global Database Function
 * 
 * Provides global access to the database connection instance.
 * This function is defined here to ensure it's available throughout
 * the application for backward compatibility.
 * 
 * @return \App\Database\Database The database connection handler
 */
if (!function_exists('db')) {
    function db(): \App\Database\Database {
        global $db;
        return $db;
    }
}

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
