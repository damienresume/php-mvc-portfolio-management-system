<?php
declare(strict_types=1);

namespace Core\Error;

use Throwable;

/**
 * ErrorHandler Class
 * 
 * Handles application errors and exceptions with organized structure:
 * 
 * 1. Properties and Constructor
 * 2. Public Interface Methods
 * 3. Error Display Logic
 * 4. Error Logging
 * 
 * @package App\Error
 */
class ErrorHandler 
{
    // =====================================================
    // PROPERTIES AND CONSTRUCTOR
    // =====================================================
    
    /** @var bool Display errors flag */
    private bool $displayErrors;
    
    /** @var string Environment name */
    private string $environment;
    
    /**
     * Constructor
     * 
     * @param array<string, mixed> $config Error handling configuration
     */
    public function __construct(array $config) 
    {
        $this->displayErrors = $config['display_errors'] ?? false;
        $this->environment = $config['environment'] ?? 'production';
    }
    
    // =====================================================
    // PUBLIC INTERFACE METHODS
    // =====================================================
    
    /**
     * Handle an exception
     * 
     * @param Throwable $e The exception to handle
     * @return void
     */
    public function handleException(Throwable $e): void 
    {
        // Set HTTP response code
        http_response_code(500);
        
        // Log the error
        $this->logError($e);
        
        // Display appropriate error page
        $this->displayErrorPage($e);
    }
    
    /**
     * Register the error handler
     * 
     * @return void
     */
    public function register(): void 
    {
        set_exception_handler([$this, 'handleException']);
    }
    
    // =====================================================
    // ERROR DISPLAY LOGIC
    // =====================================================
    
    /**
     * Display an appropriate error page
     * 
     * @param Throwable $e The exception to display
     * @return void
     */
    private function displayErrorPage(Throwable $e): void 
    {
        if ($this->displayErrors) {
            echo '<h1>500 - Server Error</h1>';
            echo '<p>An error occurred while processing your request.</p>';
            echo '<pre>' . htmlspecialchars($e->getMessage()) . '</pre>';
            echo '<p>Location: ' . htmlspecialchars($e->getFile()) . ' (line ' . $e->getLine() . ')</p>';
            
            if ($this->environment === 'development') {
                echo '<h2>Stack Trace:</h2>';
                echo '<pre>' . htmlspecialchars($e->getTraceAsString()) . '</pre>';
            }
        } else {
            // In production, show a generic error page
            echo '<h1>500 - Server Error</h1>';
            echo '<p>An unexpected error occurred. Our technical team has been notified.</p>';
            echo '<p><a href="/">Return to home page</a></p>';
        }
    }
    
    // =====================================================
    // ERROR LOGGING
    // =====================================================
    
    /**
     * Log an error to the error log
     * 
     * @param Throwable $e The exception to log
     * @return void
     */
    private function logError(Throwable $e): void 
    {
        error_log("Error: {$e->getMessage()} in {$e->getFile()} on line {$e->getLine()}");
    }
}

