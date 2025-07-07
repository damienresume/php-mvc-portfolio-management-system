<?php
declare(strict_types=1);

namespace Http\Forms;

use Core\Validation\Validator;

/**
 * Login Form Handler
 * 
 * Handles user authentication logic:
 * - Email/password validation
 * - User authentication
 * - Session management
 * - Security logging
 */
class LoginForm extends BaseForm
{
    /**
     * Sanitize login form data
     */
    protected function sanitizeData(): void
    {
        $email = $this->rawData['email'] ?? '';
        
        $this->sanitizedData = [
            'email' => $this->sanitizeEmail($email)
        ];
    }
    
    /**
     * Validate login form data
     */
    protected function validateData(): void
    {
        $email = $this->rawData['email'] ?? '';
        $password = $this->rawData['password'] ?? '';
        
        // Validate email
        $emailErrors = Validator::email($email);
        if (!empty($emailErrors)) {
            $this->addError('email', $emailErrors[0]);
        }
        
        // Validate password
        if (empty($password)) {
            $this->addError('password', 'Password is required');
        }
    }
    
    /**
     * Process login authentication
     */
    protected function processForm(): bool
    {
        $email = $this->sanitizedData['email'];
        $password = $this->rawData['password'];
        
        // Use AuthService for authentication
        $user = $this->authService->authenticate($email, $password);
        
        if ($user) {
            // Login successful
            $this->setSuccessMessage('Welcome back! You have been successfully logged in.');
            return true;
        } else {
            // Login failed
            $this->addError('login', 'Invalid email or password. Please try again.');
            return false;
        }
    }
    
    /**
     * Get redirect URL after successful login
     */
    public function getRedirectUrl(): string
    {
        return '/';
    }
}

