<?php
declare(strict_types=1);

namespace Http\Forms;

use App\Services\AuthService;
use Core\Container\ServiceContainer;

/**
 * Base Form Handler
 * 
 * Simplified form handler that focuses on validation and data processing.
 * Business logic (authentication, user creation) is delegated to services.
 * 
 * Responsibilities:
 * - Validate and sanitize user input
 * - Coordinate form processing workflow
 * - Manage form errors and success messages
 * - Delegate business operations to appropriate services
 */
abstract class BaseForm
{
    protected array $errors = [];
    protected array $sanitizedData = [];
    protected array $rawData = [];
    protected $database;
    protected AuthService $authService;
    
    public function __construct()
    {
        $this->database = ServiceContainer::get('database');
        $this->authService = new AuthService();
    }
    
    /**
     * Process form submission with complete workflow
     */
    public function handle(array $data): bool
    {
        // Clear any previous errors
        $this->clearErrors();
        
        // Store raw input data
        $this->rawData = $data;
        
        // Step 1: Clean the data
        $this->sanitizeData();
        
        // Step 2: Validate the data
        $this->validateData();
        
        // Step 3: If validation passed, process the form
        if ($this->isValid()) {
            return $this->processForm();
        }
        
        return false;
    }
    
    /**
     * Check if form validation passed (no errors)
     */
    public function isValid(): bool
    {
        return empty($this->errors);
    }
    
    /**
     * Clear all validation errors
     */
    protected function clearErrors(): void
    {
        $this->errors = [];
    }
    
    /**
     * Get validation errors
     */
    public function getErrors(): array
    {
        return $this->errors;
    }
    
    /**
     * Get sanitized form data
     */
    public function getSanitizedData(): array
    {
        return $this->sanitizedData;
    }
    
    /**
     * Check if form has errors
     */
    public function hasErrors(): bool
    {
        return !empty($this->errors);
    }
    
    /**
     * Add an error message
     */
    protected function addError(string $field, string $message): void
    {
        $this->errors[$field] = $message;
    }
    
    /**
     * Set success message in session
     */
    protected function setSuccessMessage(string $message): void
    {
        $_SESSION['success'] = $message;
    }
    
    /**
     * Sanitize string data
     */
    protected function sanitizeString(string $value, int $maxLength = 255): string
    {
        $clean = filter_var(
            trim($value), 
            FILTER_SANITIZE_SPECIAL_CHARS, 
            FILTER_FLAG_NO_ENCODE_QUOTES
        );
        return substr(strip_tags($clean), 0, $maxLength);
    }
    
    /**
     * Sanitize email
     */
    protected function sanitizeEmail(string $email): string
    {
        $clean = filter_var(
            strtolower(trim($email)), 
            FILTER_SANITIZE_EMAIL
        );
        return substr($clean, 0, 255);
    }
    
    /**
     * Regenerate session ID for security
     */
    protected function regenerateSession(): void
    {
        // Delegate to AuthService for session management
        session_regenerate_id(true);
    }
    
    /**
     * Log security events
     */
    protected function logEvent(string $message): void
    {
        error_log($message);
    }
    
    /**
     * Abstract methods that child classes must implement
     */
    abstract protected function sanitizeData(): void;
    abstract protected function validateData(): void;
    abstract protected function processForm(): bool;
}

