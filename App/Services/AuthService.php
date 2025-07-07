<?php
declare(strict_types=1);

namespace App\Services;

use Core\Container\ServiceContainer;
use Core\Session\SessionManager;

/**
 * Authentication Service
 * 
 * Handles authentication business logic:
 * - User authentication
 * - Session management
 * - Security logging
 */
class AuthService
{
    private $database;
    private SessionManager $sessionManager;
    
    public function __construct()
    {
        $this->database = ServiceContainer::get('database');
        $config = require APP_ROOT . '/config/app.php';
        $this->sessionManager = new SessionManager($config['security']['session']);
    }
    
    /**
     * Authenticate user with email and password
     */
    public function authenticate(string $email, string $password): ?array
    {
        // Find user by email
        $user = $this->database->queryOne(
            'SELECT id, full_name, first_name, last_name, email, password FROM users WHERE email = ?',
            [$email]
        );
        
        if ($user && password_verify($password, $user['password'])) {
            $this->loginUser($user);
            return $user;
        }
        
        return null;
    }
    
    /**
     * Log in user and set session data
     */
    public function loginUser(array $user): void
    {
        // Regenerate session ID for security
        $this->sessionManager->regenerateId(true);
        
        // Set session data
        $_SESSION['logged_in']       = true;
        $_SESSION['user_id']         = $user['id'];
        $_SESSION['user_full_name']  = $user['full_name'];
        $_SESSION['user_first_name'] = $user['first_name'];
        $_SESSION['user_last_name']  = $user['last_name'];
        $_SESSION['user_email']      = $user['email'];
        
        // Log successful login
        $this->logEvent("Successful login for user: {$user['email']} (ID: {$user['id']})");
    }
    
    /**
     * Log out current user
     */
    public function logout(): bool
    {
        if (!($_SESSION['logged_in'] ?? false)) {
            return false;
        }
        
        // Log logout attempt
        $userEmail = $_SESSION['user_email'] ?? 'unknown';
        $userId = $_SESSION['user_id'] ?? 'unknown';
        $this->logEvent("User logout: {$userEmail} (ID: {$userId})");
        
        // Destroy session
        $this->sessionManager->destroy();
        
        return true;
    }
    
    /**
     * Check if user is authenticated
     */
    public function isAuthenticated(): bool
    {
        return session_status() === PHP_SESSION_ACTIVE 
            && !empty($_SESSION['logged_in']) 
            && $_SESSION['logged_in'] === true;
    }
    
    /**
     * Get current authenticated user
     */
    public function getCurrentUser(): ?array
    {
        if (!$this->isAuthenticated()) {
            return null;
        }
        
        return [
            'id'         => $_SESSION['user_id'] ?? null,
            'full_name'  => $_SESSION['user_full_name'] ?? null,
            'first_name' => $_SESSION['user_first_name'] ?? null,
            'last_name'  => $_SESSION['user_last_name'] ?? null,
            'email'      => $_SESSION['user_email'] ?? null,
        ];
    }
    
    /**
     * Log security events
     */
    private function logEvent(string $message): void
    {
        error_log($message);
    }
}

