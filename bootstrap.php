<?php
declare(strict_types=1);

/**
 * Application Bootstrap File
 * 
 * This file initializes the PHP Portfolio Application and serves as the application
 * bootstrap point for all HTTP requests. It's the central initialization file that 
 * configures the environment before any application code executes.
 * 
 * FUNCTIONALITY:
 * This bootstrap file follows a sequential setup process that prepares the application
 * environment, initializes core services, and handles the incoming request.
 * 
 * Responsibilities:
 * 1. Load environment configuration
 * 2. Configure error handling based on environment
 * 3. Set up security headers
 * 4. Initialize database connection
 * 5. Initialize routing
 * 6. Dispatch requests to appropriate controllers
 * 
 * 
 * @author Damien Lawson
 * @version 1.0.0
 */

/**
 * Define the application root directory
 * 
 * Purpose: Creates a constant reference to the application's root directory
 * that can be used throughout the application for file path resolution.
 * 
 * Why it matters:
 * - Provides consistent path resolution regardless of the current working directory
 * - Prevents path traversal vulnerabilities by enforcing absolute paths
 * - Makes file inclusion safer and more reliable
 * 
 * Usage examples:
 * - require APP_ROOT . '/config/file.php'
 * - $templatePath = APP_ROOT . '/views/template.view.php'
 */
define('APP_ROOT', __DIR__);
/**
 * SECTION: ENVIRONMENT & CONFIGURATION SETUP
 * 
 * Purpose: Load application settings from configuration files and set up
 * environment-specific behaviors.
 * 
 * The configuration approach uses:
 * - External configuration files (separation of config from code)
 * - Environment-specific settings (dev/staging/production)
 * - Fallback defaults for missing configuration
 */

/**
 * Load environment configuration
 * 
 * Imports the main configuration file that defines environment-specific settings:
 * - Environment name (development, staging, production)
 * - Error display settings
 * - Security headers
 * - Feature flags
 * - External service credentials
 * 
 * PATTERN: Configuration Externalization
 * Moving configuration outside code improves security and deployability by:
 * - Allowing configuration changes without code modifications
 * - Supporting different configurations per environment
 * - Enabling configuration management through environment variables
 */
$config = require APP_ROOT . '/config/environment.php';
/**
 * SECTION: ERROR HANDLING & SECURITY CONFIGURATION
 * 
 * Purpose: Configure PHP's error behavior and apply security headers to
 * protect against common web vulnerabilities.
 */

/**
 * Configure PHP Error Handling
 * 
 * ENVIRONMENT-SPECIFIC BEHAVIOR:
 * - Development: display_errors=On, log_errors=On (visible & logged)
 * - Production: display_errors=Off, log_errors=On (only logged)
 */
error_reporting(E_ALL);                                      // Capture all error types
ini_set('display_errors', $config['display_errors'] ? '1' : '0'); // Show errors based on config
ini_set('log_errors', $config['log_errors'] ? '1' : '0');    // Log errors based on config

/**
 * Apply Security Headers
 * 
 * Sets HTTP response headers that enhance security by preventing common
 * web vulnerabilities and attacks.
 * 
 */
foreach ($config['security']['headers'] as $header => $value) {
    header("$header: $value");
}
/**
 * SECTION: UTILITIES AND CLASS LOADING
 * 
 * Purpose: Set up global utility functions and configure the class autoloading
 * mechanism that automatically loads PHP classes when they're needed.
 */

/**
 * Load Utility Functions
 * 
 * Imports helper functions that provide common utility operations used throughout
 * the application. These are typically simple, standalone functions that don't
 * warrant full classes.
 * 
 */
require APP_ROOT . '/helpers.php';

/**
 * Set up Autoloading System
 * 
 * Registers a function that PHP calls when it encounters an undefined class.
 * This function automatically loads the appropriate class file based on the
 * namespace and class name, eliminating the need for manual require statements.
 * 
 * AUTOLOADING MECHANISM:
 * 1. When PHP encounters an undefined class, it calls all registered autoloaders
 * 2. Our autoloader converts the class namespace to a file path
 * 3. If the file exists, it's loaded, making the class available
 * 
 * Example:
 * - Using class: new \App\Database\Database()
 * - Autoloader looks for: /src/Database/Database.php
 * 
 * NAMING CONVENTION:
 * This autoloader implements a PSR-4 style naming convention where:
 * - Namespace \App maps to the /src directory
 * - Each namespace segment maps to a directory
 * - Class name maps to a file with the same name plus .php extension
 * 
 * BEST PRACTICE:
 * - One class per file
 * - Filename matches the class name exactly (case-sensitive)
 * - Directory structure mirrors namespace structure
 */
spl_autoload_register(function ($className) {
    // Convert namespace separators (\) to directory separators (/ or \)
    $className = str_replace('\\', DIRECTORY_SEPARATOR, $className);
    // Remove the "App\" namespace prefix to match our directory structure
    // This maps the \App namespace to the /src directory
    $className = str_replace('App' . DIRECTORY_SEPARATOR, '', $className);
    // Build the complete file path
    $file = APP_ROOT . '/src/' . $className . '.php';
    // Load the file if it exists
    // This prevents errors when trying to autoload classes not in our project
    if (file_exists($file)) {
        require $file;
    }
});
/**
 * SECTION: DATABASE CONNECTION SETUP
 * 
 * Purpose: Initialize the database connection handler and make it available
 * throughout the application via a helper function.
 */

/**
 * Initialize Database Connection Handler
 * 
 * Creates a database connection object that will be used for all database
 * operations throughout the application.
 * 
 * DATABASE CONNECTION HANDLING:
 * This application uses a lazy loading approach for database connections:
 * 1. We create the database handler object here, but don't connect yet
 * 2. The actual connection to the database server is established only when
 *    the first query is executed
 * 3. This prevents unnecessary database connections for pages that don't
 *    need database access (like static pages)
 * 
 * DESIGN PATTERN: Service Container
 * The database connection is:
 * - Created once at application start
 * - Made available globally via a helper function
 * - Shared across all parts of the application that need database access
 * 
 * PERFORMANCE CONSIDERATIONS:
 * - Lazy loading saves resources for requests that don't need database access
 * - A single shared connection prevents connection pool exhaustion
 * - Connection parameters are configured for security and reliability
 * 
 * @var \App\Database\Database $db Database connection instance
 */
$db = new \App\Database\Database($config['database']);

/**
 * Make Database Connection Available Globally
 * 
 * Defines a global helper function that provides access to the database
 * connection from anywhere in the application.
 * 
 * DESIGN PATTERN: Service Locator
 * This function implements a simplified service locator pattern that:
 * 1. Encapsulates the global variable in a function
 * 2. Provides proper type hinting for IDE autocomplete
 * 3. Makes code more readable than using the global keyword everywhere
 * 
 * USAGE EXAMPLES:
 * - Simple query: $users = db()->query("SELECT * FROM users");
 * - With parameter binding: 
 *   $stmt = db()->prepare("SELECT * FROM users WHERE id = :id");
 *   $stmt->bindValue(':id', $userId, PDO::PARAM_INT);
 *   $stmt->execute();
 */
if (!function_exists('db')) {
    /**
     * Get the database connection instance
     * 
     * @return \App\Database\Database The database connection handler
     */
    function db(): \App\Database\Database {
        global $db;
        return $db;
    }
}
/**
 * SECTION: APPLICATION INITIALIZATION AND REQUEST HANDLING
 * 
 * Purpose: Set up the core application components that handle errors, routing,
 * and process the HTTP request.
 */

/**
 * Load Routes Configuration
 * 
 * Imports the routing configuration that maps URLs to controller actions.
 * 
 * ROUTING SYSTEM:
 * Routes define the application's URL structure and connect URLs to the code
 * that should handle each request.
 * 
 * Example route definition:
 * '/projects' => 'controllers/projects/index.php'  // Maps URL to controller file
 * '/projects/{id}' => 'controllers/projects/show.php'  // With parameter
 * 
 * DESIGN PATTERN: Front Controller
 * All requests go through this single entry point (index.php/bootstrap.php),
 * which uses routes to determine which controller should handle the request.
 * 
 * BENEFITS:
 * - Centralized URL structure
 * - Clean, user-friendly URLs
 * - Separation of URL structure from file structure
 * - Easy to change URL patterns without changing controller code
 */
$routes = require APP_ROOT . '/config/routes.php';

/**
 * Initialize Custom Error Handler
 * 
 * Sets up a custom error handler that catches unhandled exceptions and
 * provides appropriate error pages based on the environment.
 * 
 * ERROR HANDLING STRATEGY:
 * The custom error handler complements PHP's native error settings by:
 * 1. Catching all unhandled exceptions
 * 2. Logging errors with useful context
 * 3. Displaying user-friendly error pages
 * 
 * ENVIRONMENT-SPECIFIC BEHAVIOR:
 * - Development: Detailed error information with stack traces
 * - Production: Generic error messages that don't expose sensitive information
 * 
 * SECURITY CONSIDERATION:
 * Error handling is critical for security because improperly handled errors can:
 * - Expose sensitive application details
 * - Reveal database structure and queries
 * - Show file paths and server configuration
 * - Leak user data or authentication details
 */
$errorHandler = new \App\Error\ErrorHandler([
    'display_errors' => $config['display_errors'] ?? false,  // Show detailed errors?
    'environment' => $config['environment'] ?? 'production', // Current environment
]);
$errorHandler->register();  // Register with PHP's exception handling system

/**
 * Initialize Router and Process the HTTP Request
 * 
 * Creates a Router instance and dispatches the current HTTP request to
 * the appropriate controller based on the URL.
 * 
 * REQUEST LIFECYCLE:
 * 1. The router analyzes the current URL
 * 2. It finds a matching route in the routes configuration
 * 3. It loads the corresponding controller file
 * 4. The controller processes the request and generates a response
 * 
 * DESIGN PATTERN: Front Controller with Routing
 * This implements a front controller pattern where:
 * - All requests go through a single entry point (index.php)
 * - A router determines which controller should handle the request
 * - Controllers are responsible for the actual request processing
 * 
 * This is the final step in the bootstrap process that actually processes
 * the incoming HTTP request and generates a response.
 */
$router = new \App\Router\Router(APP_ROOT, $routes);
$router->dispatch();  // Process the current HTTP request

