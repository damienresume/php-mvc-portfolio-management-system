<?php
declare(strict_types=1);

namespace Http\Forms;

use Core\Validation\Validator;
use Exception;

/**
 * Registration Form Handler
 * 
 * Handles user registration logic:
 * - Data sanitization and validation
 * - Password strength validation
 * - Email uniqueness checking
 * - User account creation
 * - Automatic login after registration
 */
class RegistrationForm extends BaseForm
{
    /**
     * Sanitize registration form data
     */
    protected function sanitizeData(): void
    {
        $firstName = $this->rawData['first_name'] ?? '';
        $lastName = $this->rawData['last_name'] ?? '';
        $email = $this->rawData['email'] ?? '';
        
        // Comprehensive data sanitization
        $cleanFirstName = $this->sanitizeString($firstName, 50);
        $cleanLastName = $this->sanitizeString($lastName, 50);
        $cleanEmail = $this->sanitizeEmail($email);
        
        $this->sanitizedData = [
            'first_name' => $cleanFirstName,
            'last_name'  => $cleanLastName,
            'email'      => $cleanEmail
        ];
    }
    
    /**
     * Validate registration form data
     */
    protected function validateData(): void
    {
        $firstName = $this->rawData['first_name'] ?? '';
        $lastName = $this->rawData['last_name'] ?? '';
        $email = $this->rawData['email'] ?? '';
        $password = $this->rawData['password'] ?? '';
        $confirmPassword = $this->rawData['confirm-password'] ?? '';
        
        // Validate first name
        $this->validateName('first_name', $firstName);
        $firstNameErrors = Validator::string($firstName, 2, 50);
        if (!empty($firstNameErrors)) {
            $this->addError('first_name', $firstNameErrors[0]);
        }
        
        // Validate last name
        $this->validateName('last_name', $lastName);
        $lastNameErrors = Validator::string($lastName, 2, 50);
        if (!empty($lastNameErrors)) {
            $this->addError('last_name', $lastNameErrors[0]);
        }
        
        // Validate email
        $emailErrors = Validator::email($email);
        if (!empty($emailErrors)) {
            $this->addError('email', $emailErrors[0]);
        } else {
            $this->validateEmailUniqueness($email);
        }
        
        // Validate password
        $this->validatePassword($password);
        
        // Validate password confirmation
        $this->validatePasswordConfirmation($password, $confirmPassword);
    }
    
    /**
     * Validate name fields (first name, last name)
     * Names can only contain letters, spaces, hyphens, and apostrophes
     */
    private function validateName(string $field, string $value): void
    {
        if (!empty($value)) {
            // Pattern allows international names: Mary, Jean-Pierre, O'Connor, etc.
            $namePattern = '/^[a-zA-Z\s\-\']+$/';
            if (!preg_match($namePattern, $value)) {
                $fieldName = ucfirst(str_replace('_', ' ', $field));
                $this->addError($field, "{$fieldName} can only contain letters, spaces, hyphens, and apostrophes");
            }
        }
    }
    
    /**
     * Validate password meets security requirements
     * Must be 8-255 characters with uppercase, lowercase, and number
     */
    private function validatePassword(string $password): void
    {
        // Check length requirements
        $passwordErrors = Validator::string($password, 8, 255);
        if (!empty($passwordErrors)) {
            $this->addError('password', $passwordErrors[0]);
            return;
        }
        
        // Check complexity requirements
        if (!preg_match('/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)/', $password)) {
            $this->addError('password', 'Password must contain at least one uppercase letter, one lowercase letter, and one number');
        }
    }
    
    /**
     * Ensure password confirmation matches the original password
     */
    private function validatePasswordConfirmation(string $password, string $confirmPassword): void
    {
        if (empty($confirmPassword)) {
            $this->addError('confirm_password', 'Please confirm your password');
        } elseif ($password !== $confirmPassword) {
            $this->addError('confirm_password', 'Passwords do not match');
        }
    }
    
    /**
     * Check if email already exists in database
     */
    private function validateEmailUniqueness(string $email): void
    {
        $existingUser = $this->database->queryOne(
            'SELECT id FROM users WHERE email = ?',
            [$email]
        );
        
        if ($existingUser) {
            $this->addError('email', 'An account with this email already exists');
        }
    }
    
    /**
     * Process user registration
     */
    protected function processForm(): bool
    {
        $password = $this->rawData['password'];
        
        try {
            // Create user account
            $newUser = $this->createUserAccount($password);
            
            if ($newUser) {
                // Auto-login the newly registered user using AuthService
                $this->authService->loginUser($newUser);
                $this->setSuccessMessage('Registration successful! Welcome to our platform.');
                return true;
            }
            
        } catch (Exception $e) {
            // Log the error
            $this->logEvent('User registration failed: ' . $e->getMessage());
            
            // Show user-friendly error message
            $this->addError('general', 'Registration failed. Please try again later.');
        }
        
        return false;
    }
    
    /**
     * Create new user account in database
     */
    private function createUserAccount(string $password): ?array
    {
        // Hash the password
        $hashedPassword = password_hash($password, PASSWORD_BCRYPT);
        $fullName = $this->sanitizedData['first_name'] . ' ' . $this->sanitizedData['last_name'];
        
        // Insert new user into database
        $this->database->query(
            'INSERT INTO users (full_name, first_name, last_name, email, password, created_at) VALUES (?, ?, ?, ?, ?, NOW())',
            [
                $fullName,
                $this->sanitizedData['first_name'],
                $this->sanitizedData['last_name'],
                $this->sanitizedData['email'],
                $hashedPassword
            ]
        );
        
        // Get the newly created user
        return $this->database->queryOne(
            'SELECT id, full_name, first_name, last_name, email FROM users WHERE email = ?',
            [$this->sanitizedData['email']]
        );
    }
    
    /**
     * Get redirect URL after successful registration
     */
    public function getRedirectUrl(): string
    {
        return '/';
    }
}

