<?php
declare(strict_types=1);

namespace App\Application;

use App\Database\Database;
use App\Error\ErrorHandler;
use App\Router\Router;
use RuntimeException;

/**
 * Application Class
 * 
 * Main application class that initializes and bootstraps the application.
 * Handles environment setup, configuration, error handling, database initialization,
 * and request dispatching.
 * 
 * This class wraps the comprehensive bootstrap logic in an object-oriented structure
 * while maintaining all existing functionality and features.
 *
 * @package App\Application
 * @author Damien Lawson
 * @version 2.0.0
 */
class Application
{
    /**
     * Application configuration
     *
     * @var array
     */
    protected array $config = [];
    
    /**
     * Application root directory
     *
     * @var string
     */
    protected string $appRoot;
    
    /**
     * Database instance
     *
     * @var Database
     */
    protected Database $database;
    
    /**
     * Router instance
     *
     * @var Router
     */
    protected Router $router;
    
    /**
     * Error handler instance
     *
     * @var ErrorHandler
     */
    protected ErrorHandler $errorHandler;
    
    /**
     * Routes configuration
     *
     * @var array
     */
    protected array $routes = [];

    /**
     * Application constructor
     *
     * @param array $config Configuration array
     * @param string $appRoot Application root directory
     */
    public function __construct(array $config = [], string $appRoot = '')
    {
        $this->config = $config;
        $this->appRoot = $appRoot ?: APP_ROOT;
    }
    
    /**
     * Initialize the application with comprehensive setup
     * 
     * This method performs all the initialization tasks that were previously
     * handled in the procedural bootstrap file:
     * - Configure error handling
     * - Set security headers
     * - Initialize database connection
     * - Load routes
     * - Set up error handling
     * - Initialize router
     *
     * @return self Fluent interface
     */
    public function initialize(): self
    {
        $this->configureErrorHandling()
             ->setSecurityHeaders()
             ->initializeDatabase()
             ->loadRoutes()
             ->initializeErrorHandler()
             ->initializeRouter();
        
        return $this;
    }
    
    /**
     * Configure PHP Error Handling
     * 
     * Sets error reporting and display settings based on environment configuration.
     * - Development: display_errors=On, log_errors=On (visible & logged)
     * - Production: display_errors=Off, log_errors=On (only logged)
     *
     * @return self Fluent interface
     */
    protected function configureErrorHandling(): self
    {
        error_reporting(E_ALL);
        ini_set('display_errors', $this->config['display_errors'] ? '1' : '0');
        ini_set('log_errors', $this->config['log_errors'] ? '1' : '0');
        
        return $this;
    }

    /**
     * Set HTTP security headers
     * 
     * Applies security headers from configuration to prevent common
     * web vulnerabilities and attacks.
     *
     * @return self Fluent interface
     */
    protected function setSecurityHeaders(): self
    {
        if (isset($this->config['security']['headers'])) {
            foreach ($this->config['security']['headers'] as $header => $value) {
                header("$header: $value");
            }
        }
        
        return $this;
    }
    
    /**
     * Initialize Database Connection Handler
     * 
     * Creates a database connection object using lazy loading approach.
     * The actual connection is established only when the first query is executed.
     *
     * @return self Fluent interface
     * @throws RuntimeException If database configuration is missing
     */
    protected function initializeDatabase(): self
    {
        if (!isset($this->config['database'])) {
            throw new RuntimeException('Database configuration is required');
        }
        
        $this->database = new Database($this->config['database']);
        
        // Make database connection available globally for backward compatibility
        $this->setupGlobalDatabaseFunction();
        
        return $this;
    }
    
    /**
     * Set up global database function for backward compatibility
     * 
     * Maintains the existing db() helper function that provides global
     * access to the database connection.
     *
     * @return void
     */
    protected function setupGlobalDatabaseFunction(): void
    {
        // Make database available globally using the same pattern as bootstrap.php
        $GLOBALS['db'] = $this->database;
    }
    
    /**
     * Load routes configuration
     * 
     * Imports the routing configuration that maps URLs to controller actions.
     *
     * @return self Fluent interface
     * @throws RuntimeException If routes file is not found
     */
    protected function loadRoutes(): self
    {
        $routesPath = $this->appRoot . '/config/routes.php';
        
        if (!file_exists($routesPath)) {
            throw new RuntimeException("Routes configuration file not found: {$routesPath}");
        }
        
        $this->routes = require $routesPath;
        
        if (!is_array($this->routes)) {
            throw new RuntimeException('Routes configuration must return an array');
        }
        
        return $this;
    }
    
    /**
     * Initialize Custom Error Handler
     * 
     * Sets up a custom error handler that catches unhandled exceptions and
     * provides appropriate error pages based on the environment.
     *
     * @return self Fluent interface
     */
    protected function initializeErrorHandler(): self
    {
        $this->errorHandler = new ErrorHandler([
            'display_errors' => $this->config['display_errors'] ?? false,
            'environment' => $this->config['environment'] ?? 'production',
        ]);
        
        $this->errorHandler->register();
        
        return $this;
    }
    
    /**
     * Initialize Router
     * 
     * Creates a Router instance with the application root and loaded routes.
     *
     * @return self Fluent interface
     */
    protected function initializeRouter(): self
    {
        $this->router = new Router($this->appRoot, $this->routes);
        
        return $this;
    }
    
    /**
     * Run the application
     * 
     * Dispatches the current HTTP request to the appropriate controller
     * and handles any exceptions that occur during processing.
     *
     * @return void
     */
    public function run(): void
    {
        try {
            // Dispatch the current HTTP request
            $this->router->dispatch();
            
        } catch (\Throwable $e) {
            $this->handleException($e);
        }
    }
    
    /**
     * Handle uncaught exceptions
     * 
     * Provides comprehensive exception handling with environment-aware
     * error display and logging.
     *
     * @param \Throwable $e The exception to handle
     * @return void
     */
    protected function handleException(\Throwable $e): void
    {
        // Set HTTP response code
        http_response_code(500);
        
        // Log the error with context
        error_log(sprintf(
            "Application Error: %s in %s on line %d",
            $e->getMessage(),
            $e->getFile(),
            $e->getLine()
        ));
        
        // Display error based on environment
        if ($this->config['display_errors']) {
            $this->displayDevelopmentError($e);
        } else {
            $this->displayProductionError();
        }
    }
    
    /**
     * Display detailed error information for development environment
     *
     * @param \Throwable $e The exception to display
     * @return void
     */
    protected function displayDevelopmentError(\Throwable $e): void
    {
        echo '<h1>500 - Server Error</h1>';
        echo '<p>An error occurred while processing your request.</p>';
        echo '<pre>' . htmlspecialchars($e->getMessage()) . '</pre>';
        echo '<p>Location: ' . htmlspecialchars($e->getFile()) . ' (line ' . $e->getLine() . ')</p>';
        
        if (($this->config['environment'] ?? '') === 'development') {
            echo '<h2>Stack Trace:</h2>';
            echo '<pre>' . htmlspecialchars($e->getTraceAsString()) . '</pre>';
        }
    }
    
    /**
     * Display generic error page for production environment
     *
     * @return void
     */
    protected function displayProductionError(): void
    {
        echo '<h1>500 - Server Error</h1>';
        echo '<p>An unexpected error occurred. Our technical team has been notified.</p>';
        echo '<p><a href="/">Return to home page</a></p>';
    }
    
    /**
     * Get the database instance
     *
     * @return Database
     */
    public function getDatabase(): Database
    {
        return $this->database;
    }
    
    /**
     * Get the router instance
     *
     * @return Router
     */
    public function getRouter(): Router
    {
        return $this->router;
    }
    
    /**
     * Get the error handler instance
     *
     * @return ErrorHandler
     */
    public function getErrorHandler(): ErrorHandler
    {
        return $this->errorHandler;
    }
    
    /**
     * Get application configuration
     *
     * @return array
     */
    public function getConfig(): array
    {
        return $this->config;
    }
}

