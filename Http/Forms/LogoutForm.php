<?php
declare(strict_types=1);

namespace Http\Forms;

/**
 * Logout Form Handler
 * 
 * Handles secure user logout using AuthService.
 * Validates logout request and delegates actual logout to AuthService.
 * 
 * Security: Requires DELETE method to prevent accidental logouts
 */
class LogoutForm extends BaseForm
{
    /**
     * No data sanitization needed for logout
     */
    protected function sanitizeData(): void
    {
        // Logout doesn't require data sanitization
    }
    
    /**
     * Validate logout request security requirements
     */
    protected function validateData(): void
    {
        // Validate HTTP method (must be POST with DELETE method)
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || ($_POST['_method'] ?? '') !== 'DELETE') {
            $this->addError('method', 'Invalid logout request method');
        }
        
        // Validate user is authenticated
        if (!$this->authService->isAuthenticated()) {
            $this->addError('auth', 'No active user session found');
        }
    }
    
    /**
     * Process logout using AuthService
     */
    protected function processForm(): bool
    {
        // Use AuthService to handle logout
        if ($this->authService->logout()) {
            $this->setSuccessMessage('You have been successfully logged out.');
            return true;
        }
        
        $this->addError('logout', 'Logout failed. Please try again.');
        return false;
    }
    
    /**
     * Simplified logout method for controller compatibility
     */
    public function logout(): bool
    {
        return $this->handle([]);
    }
    
    /**
     * Get redirect URL for different logout scenarios
     */
    public function getRedirectUrl(bool $success = true): string
    {
        return $success ? '/' : '/login';
    }
}

