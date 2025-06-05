<?php
declare(strict_types=1);

/**
 * Modern Application Bootstrap File
 * 
 * This file provides a clean, object-oriented bootstrap approach that wraps
 * all the comprehensive functionality of the original bootstrap in an Application class.
 * 
 * 
 * @author Damien Lawson
 * @version 2.0.0
 */

/**
 * Define the application root directory
 * 
 * If APP_ROOT is not already defined by the public front controller,
 * we'll define it here for backward compatibility (direct access).
 */
if (!defined('APP_ROOT')) {
    define('APP_ROOT', __DIR__);
}

/**
 * Load utility functions and autoloader
 * 
 * This must be loaded before any class instantiation to ensure
 * the PSR-4 autoloader is available.
 */
require APP_ROOT . '/helpers.php';

/**
 * Load environment configuration
 * 
 * Imports environment-specific settings including:
 * - Environment type (development/staging/production)
 * - Error display and logging settings
 * - Security headers configuration
 * - Database connection parameters
 */
$config = require APP_ROOT . '/config/environment.php';

/**
 * Bootstrap and run the application
 * 
 * Creates an Application instance with the loaded configuration
 * and uses fluent interface to initialize and run the application.
 * 
 * This single line replaces ~200 lines of procedural bootstrap code
 * while maintaining all the same functionality.
 */
$app = new App\Application\Application($config, APP_ROOT);
$app->initialize()->run();

