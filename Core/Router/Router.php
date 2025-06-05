<?php
declare(strict_types=1);

namespace App\Router;

use RuntimeException;

/**
 * Router Class
 * Handles route resolution and controller dispatching
 * 
 * @package App\Router
 */
class Router 
{
    /**
     * Application root directory
     * 
     * @var string
     */
    private string $appRoot;
    
    /**
     * Routes configuration
     * 
     * @var array<string, string>
     */
    private array $routes;
    
    /**
     * Current URI
     * 
     * @var string
     */
    private string $currentUri;
    
    /**
     * Constructor
     * 
     * @param string $appRoot Application root directory
     * @param array<string, string> $routes Routes configuration (optional)
     */
    public function __construct(string $appRoot, array $routes = []) 
    {
        $this->appRoot = $appRoot;
        $this->routes = $routes;
        $this->currentUri = $this->resolveUri();
    }
    
    /**
     * Load routes from configuration file
     * 
     * Provides a fluent interface for loading routes from external files.
     * Can be chained with other methods for cleaner initialization.
     *
     * @param string $path Path to routes configuration file
     * @return self Fluent interface
     * @throws RuntimeException If routes file is not found or invalid
     */
    public function loadRoutes(string $path): self
    {
        if (!file_exists($path)) {
            throw new RuntimeException("Routes configuration file not found: {$path}");
        }
        
        $routes = require $path;
        
        if (!is_array($routes)) {
            throw new RuntimeException('Routes configuration must return an array');
        }
        
        $this->routes = array_merge($this->routes, $routes);
        
        return $this;
    }
    
    /**
     * Resolve the current URI from server variables
     * 
     * @return string Normalized URI
     */
    private function resolveUri(): string 
    {
        // Handle CLI mode or missing REQUEST_URI
        if (!isset($_SERVER['REQUEST_URI'])) {
            return '/';
        }
        
        $uri = parse_url($_SERVER['REQUEST_URI'])['path'] ?? '/';
        // Normalize by removing trailing slashes (except for root)
        $uri = rtrim($uri, '/');
        return empty($uri) ? '/' : $uri;
    }
    
    /**
     * Check if the current URI exists in routes
     * 
     * @return bool True if route exists, false otherwise
     */
    public function routeExists(): bool 
    {
        return array_key_exists($this->currentUri, $this->routes);
    }
    
    /**
     * Get the controller path for the current URI
     * 
     * @return string|false Controller path or false if not found
     */
    public function getControllerPath(): string|false 
    {
        if (!$this->routeExists()) {
            return false;
        }
        
        $controller = $this->routes[$this->currentUri];
        return $this->appRoot . '/' . $controller;
    }
    
    /**
     * Dispatch the request to the appropriate controller
     * 
     * @return void
     * @throws RuntimeException If controller file not found
     */
    public function dispatch(): void 
    {
        $controllerPath = $this->getControllerPath();
        
        if ($controllerPath === false) {
            $this->handleNotFound();
            return;
        }
        
        if (!file_exists($controllerPath)) {
            throw new RuntimeException("Controller file not found: {$controllerPath}");
        }
        
        // Load the controller file
        require $controllerPath;
    }
    
    /**
     * Handle 404 Not Found errors
     * 
     * @return void
     */
    public function handleNotFound(): void 
    {
        http_response_code(404);
        
        $notFoundPath = $this->appRoot . '/views/404.php';
        if (file_exists($notFoundPath)) {
            require $notFoundPath;
        } else {
            echo '<h1>404 - Page Not Found</h1>';
            echo '<p>The page you requested could not be found.</p>';
            echo '<p><a href="/">Return to home page</a></p>';
        }
    }

    /**
     * Handle 403 Unauthorized errors
     * 
     * @return void
     */
    public function handleNotAuthorized(): void 
    {
        http_response_code(403);
        
        $notAuthorizedPath = $this->appRoot . '/views/403.php';
        if (file_exists($notAuthorizedPath)) {
            require $notAuthorizedPath;
        } else {
            echo '<h1>403 - Unauthorized</h1>';
            echo '<p>You are not authorized to view this page.</p>';
            echo '<p><a href="/">Return to home page</a></p>';
        }
    }
    
    /**
     * Get the current URI
     * 
     * @return string Current URI
     */
    public function getCurrentUri(): string 
    {
        return $this->currentUri;
    }
}

