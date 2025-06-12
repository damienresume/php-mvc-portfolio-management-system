<?php
declare(strict_types=1);

namespace Core\Session;

/**
 * Session Manager - Handles secure session configuration and management
 * 
 * Centralizes all session-related functionality with security best practices
 */
class SessionManager
{
    private array $config;
    
    public function __construct(array $sessionConfig)
    {
        $this->config = $sessionConfig;
    }
    
    /**
     * Configure and start secure session
     */
    public function start(): void
    {
        if (session_status() === PHP_SESSION_ACTIVE) {
            return; // Session already started
        }
        
        // Apply session configuration
        $this->configureSession();
        
        // Start the session
        session_start();
    }
    
    /**
     * Regenerate session ID for security (prevents session hijacking)
     */
    public function regenerateId(bool $deleteOldSession = true): bool
    {
        return session_regenerate_id($deleteOldSession);
    }
    
    /**
     * Destroy session completely
     */
    public function destroy(): bool
    {
        // Clear session data
        $_SESSION = [];
        
        // Destroy session cookie
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(
                session_name(),
                '',
                time() - 42000,
                $params['path'],
                $params['domain'],
                $params['secure'],
                $params['httponly']
            );
        }
        
        // Destroy the session
        return session_destroy();
    }
    
    /**
     * Apply secure session configuration
     */
    private function configureSession(): void
    {
        // Basic session security settings
        ini_set('session.cookie_httponly', $this->config['cookie_httponly'] ? '1' : '0');
        ini_set('session.use_only_cookies', $this->config['use_only_cookies'] ? '1' : '0');
        ini_set('session.cookie_secure', $this->config['cookie_secure'] ? '1' : '0');
        ini_set('session.cookie_samesite', $this->config['cookie_samesite']);
        ini_set('session.use_strict_mode', $this->config['use_strict_mode'] ? '1' : '0');
        ini_set('session.sid_length', (string)$this->config['sid_length']);
        ini_set('session.sid_bits_per_character', (string)$this->config['sid_bits_per_character']);
        ini_set('session.gc_maxlifetime', (string)$this->config['gc_maxlifetime']);
        ini_set('session.cookie_lifetime', (string)$this->config['cookie_lifetime']);
        
        // Set session name
        session_name($this->config['name']);
    }
}

