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
    return $_SERVER['REQUEST_URI'] === $value;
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
        require __DIR__ . "/views/403.view.php";
        exit();
    }
}

function abort($code = 404)
{
    http_response_code($code);
    require "views/{$code}.php";
    die();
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
