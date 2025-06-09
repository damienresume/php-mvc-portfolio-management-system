<?php
declare(strict_types=1);

namespace Core\Orchestrator;

use Core\Database\Database;
use Core\Container\ServiceContainer;
use Core\Error\ErrorHandler;
use Core\Router\Router;
use RuntimeException;

/**
 * App Class
 * 
 * Main application orchestrator that initializes and bootstraps the application.
 * This class is organized into logical sections:
 * 
 * 1. Properties and Constructor
 * 2. Public Interface Methods
 * 3. Core System Initialization
 * 4. Component Initialization
 * 5. Error Handling
 * 6. Getter Methods
 *
 * @package Core\Orchestrator
 * @author Damien Lawson
 * @version 2.0.0
 */
class App
{
    // =====================================================
    // PROPERTIES AND CONSTRUCTOR
    // =====================================================
    
    /** @var array Application configuration */
    protected array $config = [];
    
    /** @var string Application root directory */
    protected string $appRoot;
    
    /** @var Database Database instance */
    protected Database $database;
    
    /** @var Router Router instance */
    protected Router $router;
    
    /** @var ErrorHandler Error handler instance */
    protected ErrorHandler $errorHandler;
    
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
    
    // =====================================================
    // PUBLIC INTERFACE METHODS
    // =====================================================
    
    /**
     * Initialize the application with comprehensive setup
     * 
     * Performs all initialization tasks in logical order:
     * - Configure error handling
     * - Set security headers
     * - Initialize service container
     * - Initialize database connection
     * - Set up error handling
     * - Initialize router
     *
     * @return self Fluent interface
     */
    public function initialize(): self
    {
        $this->configureErrorHandling()
             ->setSecurityHeaders()
             ->initializeServiceContainer()
             ->initializeDatabase()
             ->initializeErrorHandler()
             ->initializeRouter();
        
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
    
    // =====================================================
    // CORE SYSTEM INITIALIZATION
    // =====================================================
    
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
    
    // =====================================================
    // COMPONENT INITIALIZATION
    // =====================================================
    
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
        // Get database from service container
        $this->database = ServiceContainer::get('database');
        
        // Keep global reference for backward compatibility with existing db() helper
        $GLOBALS['app_database'] = $this->database;
        
        return $this;
    }

    /**
     * Initialize Service Container
     * 
     * Sets up the service container with all application services.
     * This provides dependency injection capabilities throughout the application.
     *
     * @return self Fluent interface
     */
    protected function initializeServiceContainer(): self
    {
        // Register database service
        ServiceContainer::register('database', function() {
            if (!isset($this->config['database'])) {
                throw new RuntimeException('Database configuration is required');
            }
            return new Database($this->config['database']);
        });
        
        // Register router service
        ServiceContainer::register('router', function() {
            return new Router($this->appRoot);
        });
        
        // Register error handler service
        ServiceContainer::register('error_handler', function() {
            return new ErrorHandler([
                'display_errors' => $this->config['display_errors'] ?? false,
                'environment' => $this->config['environment'] ?? 'production',
            ]);
        });
        
        // Create convenient nicknames
        ServiceContainer::nickname('db', 'database');
        ServiceContainer::nickname('errors', 'error_handler');
        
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
        // Get error handler from service container
        $this->errorHandler = ServiceContainer::get('error_handler');
        
        $this->errorHandler->register();
        
        return $this;
    }
    
    /**
     * Initialize Router
     * 
     * Creates a Router instance and loads routes from configuration.
     *
     * @return self Fluent interface
     */
    protected function initializeRouter(): self
    {
        // Get router from service container
        $this->router = ServiceContainer::get('router');

        // Load routes with router instance available
        $routesPath = $this->appRoot . '/config/routes.php';
        if (file_exists($routesPath)) {
            $this->router->loadRoutesWithInstance($routesPath);
        }

        return $this;
    }
    
    // =====================================================
    // ERROR HANDLING
    // =====================================================
    
    /**
     * Handle uncaught exceptions
     *
     * Delegates to the ErrorHandler for consistent error handling.
     *
     * @param \Throwable $e The exception to handle
     * @return void
     */
    protected function handleException(\Throwable $e): void
    {
        // Delegate to the ErrorHandler for consistent error handling
        if ($this->errorHandler) {
            $this->errorHandler->handleException($e);
        } else {
            // Fallback if ErrorHandler is not available
            http_response_code(500);
            error_log("Application Error: {$e->getMessage()} in {$e->getFile()} on line {$e->getLine()}");
            echo '<h1>500 - Server Error</h1>';
            echo '<p>An unexpected error occurred.</p>';
        }
    }
}

