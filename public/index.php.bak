<?php
declare(strict_types=1);

/**
 * Public Front Controller
 * 
 * This is the ONLY file that should be accessible via HTTP requests.
 * All application files are kept outside the document root for security.
 * 
 * SECURITY ARCHITECTURE:
 * - Document Root: /public/ (this directory)
 * - Application Root: ../ (parent directory - protected)
 * - Only this file and public assets should be web-accessible
 * 
 * @security This file is the ONLY entry point for web requests
 * @version 2.1.0
 */

// Determine application root directory
// Try Docker path first, then fallback to relative path
$dockerAppRoot = '/var/www/portfolio';
$localAppRoot = realpath(__DIR__ . '/..');

if (is_dir($dockerAppRoot) && file_exists($dockerAppRoot . '/bootstrap.php')) {
    // Docker environment detected
    $appRoot = $dockerAppRoot;
} elseif ($localAppRoot && file_exists($localAppRoot . '/bootstrap.php')) {
    // Local environment detected
    $appRoot = $localAppRoot;
} else {
    // Unable to locate application
    http_response_code(500);
    die('Application configuration error: Unable to locate application root directory.');
}

// Define the application root constant for use throughout the application
define('APP_ROOT', $appRoot);

// Load the application bootstrap from the protected directory
require APP_ROOT . '/bootstrap.php';

