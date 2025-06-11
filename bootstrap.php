<?php
declare(strict_types=1);

/**
 * Application Bootstrap File
 * 
 * Modern, clean bootstrap that provides object-oriented application initialization.
 * This file follows a logical flow:
 * 
 * 1. Environment Setup
 * 2. Infrastructure Setup 
 * 3. Application Dependencies
 * 4. Application Initialization
 * 
 * @author Damien Lawson
 * @version 2.0.0
 */

// =====================================================
// ENVIRONMENT SETUP
// =====================================================

/**
 * Define the application root directory
 * 
 * If APP_ROOT is not already defined by the public front controller,
 * we'll define it here for backward compatibility (direct access).
 */
if (!defined('APP_ROOT')) {
    define('APP_ROOT', __DIR__);
}

// =====================================================
// INFRASTRUCTURE SETUP
// =====================================================

/**
 * Initialize PHP Session
 * 
 * Start the session for the entire application. This must be done early
 * in the bootstrap process before any output is sent to the browser.
 */
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * PSR-4 Class Autoloader
 * 
 * Automatically loads class files based on their namespace and class name.
 * Follows PSR-4 autoloading standard where namespace \App maps to /Core directory.
 * This must be registered before any class instantiation.
 * 
 * @param string $className Fully qualified class name
 */
spl_autoload_register(function ($className) {
    // Convert namespace separators to directory separators
    $className = str_replace('\\', DIRECTORY_SEPARATOR, $className);
    
    // Handle Core namespace mapping to /Core directory
    if (str_starts_with($className, 'Core' . DIRECTORY_SEPARATOR)) {
        // Remove the "Core\\" namespace prefix to match directory structure
        $className = str_replace('Core' . DIRECTORY_SEPARATOR, '', $className);
        $file = APP_ROOT . '/Core/' . $className . '.php';
    } else {
        // Handle other namespaces (like App) - fallback for backward compatibility
        $className = str_replace('App' . DIRECTORY_SEPARATOR, '', $className);
        $file = APP_ROOT . '/Core/' . $className . '.php';
    }
    
    // Load the file if it exists
    if (file_exists($file)) {
        require $file;
    }
});

// =====================================================
// APPLICATION DEPENDENCIES
// =====================================================

/**
 * Load utility functions
 * 
 * Helper functions for common operations throughout the application.
 */
require APP_ROOT . '/Core/helpers.php';

/**
 * Load application configuration
 * 
 * Imports environment-specific settings including:
 * - Environment type (development/staging/production)
 * - Error display and logging settings
 * - Security headers configuration
 * - Database connection parameters
 */
$config = require APP_ROOT . '/config/app.php';

// =====================================================
// APPLICATION INITIALIZATION
// =====================================================

/**
 * Bootstrap and run the application
 * 
 * Creates an App instance with the loaded configuration
 * and uses fluent interface to initialize and run the application.
 * 
 * This replaces ~200 lines of procedural bootstrap code while
 * maintaining all the same functionality.
 */
$app = new Core\Orchestrator\App($config, APP_ROOT);
$app->initialize()->run();

