<?php
declare(strict_types=1);

namespace Core\Router;

use RuntimeException;
use Http\Middleware\Auth;
use Http\Middleware\Guest;

/**
 * Router Class - URL Routing and Request Dispatching
 *
 * Handles HTTP request routing with middleware support and method chaining.
 *
 * @package Core\Router
 */
class Router 
{
    // =================================================
    // PROPERTIES AND CONSTRUCTOR
    // =================================================
    
    private string $appRoot;
    private array $routes;
    private string $currentUri;
    
    /**
     * Initialize router with app root path and resolve current URI
     */
    public function __construct(string $appRoot)
    {
        $this->appRoot = $appRoot;
        $this->routes = [];
        $this->currentUri = $this->resolveUri();
    }
    
    // =================================================
    // ROUTE REGISTRATION
    // =================================================
    
    /**
     * Register a GET route
     */
    public function get(string $uri, string $controller): self
    {
        $this->addRoute('GET', $uri, $controller);
        return $this;
    }
    
    /**
     * Register a POST route
     */
    public function post(string $uri, string $controller): self
    {
        $this->addRoute('POST', $uri, $controller);
        return $this;
    }
    
    /**
     * Register a DELETE route
     */
    public function delete(string $uri, string $controller): self
    {
        $this->addRoute('DELETE', $uri, $controller);
        return $this;
    }
    
    /**
     * Register a PATCH route
     */
    public function patch(string $uri, string $controller): self
    {
        $this->addRoute('PATCH', $uri, $controller);
        return $this;
    }

    /**
     * Register a PUT route
     */
    public function put(string $uri, string $controller): self
    {
        $this->addRoute('PUT', $uri, $controller);
        return $this;
    }

    /**
     * Store route in internal routes array with middleware support
     */
    private function addRoute(string $method, string $uri, string $controller): void
    {
        $this->routes[$method][$uri] = [
            'controller' => $controller,
            'middleware' => null
        ];
    }
    
    /**
     * Load and execute routes configuration file with router instance available
     */
    public function loadRoutesWithInstance(string $path): self
    {
        if (!file_exists($path)) {
            throw new RuntimeException("Routes configuration file not found: {$path}");
        }
        
        $router = $this;
        require $path;
        
        return $this;
    }
    
    // =================================================
    // MIDDLEWARE SYSTEM
    // =================================================
    
    /**
     * Apply middleware to last registered route (guest/auth protection)
     */
    public function only(string $key): self
    {
        if (!in_array($key, ['guest', 'auth'])) {
            throw new RuntimeException("Unknown middleware key: {$key}. Use 'guest' or 'auth'.");
        }
        
        $lastMethod = array_key_last($this->routes);
        $lastUri = array_key_last($this->routes[$lastMethod]);
        $this->routes[$lastMethod][$lastUri]['middleware'] = $key;
        
        return $this;
    }
    
    /**
     * Check current route for middleware and execute if present
     */
    private function executeMiddleware(): void
    {
        $method = $this->getEffectiveHttpMethod();
        $route = $this->routes[$method][$this->currentUri] ?? null;
        
        if (is_array($route) && !empty($route['middleware'])) {
            $this->applyMiddleware($route['middleware']);
        }
    }
    
    /**
     * Execute specific middleware logic using dedicated middleware classes
     */
    private function applyMiddleware(string $middleware): void
    {
        switch ($middleware) {
            case 'guest':
                Guest::handle();
                break;
                
            case 'auth':
                Auth::handle();
                break;
                
            default:
                throw new RuntimeException("Unknown middleware: {$middleware}");
        }
    }
    
    // =================================================
    // REQUEST PROCESSING
    // =================================================
    
    /**
     * Main entry point: find route, apply middleware, execute controller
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
        
        $this->executeMiddleware();
        require $controllerPath;
    }
    
    // =================================================
    // ROUTE RESOLUTION
    // =================================================
    
    /**
     * Get full file path to controller for current route
     */
    public function getControllerPath(): string|false
    {
        if (!$this->routeExists()) {
            return false;
        }
        
        $method = $this->getEffectiveHttpMethod();
        $route = $this->routes[$method][$this->currentUri];
        
        $controller = is_array($route) ? $route['controller'] : $route;
        
        return $this->appRoot . '/Http/controllers/' . $controller;
    }
    
    /**
     * Check if a route is registered for current method and URI
     */
    public function routeExists(): bool
    {
        $method = $this->getEffectiveHttpMethod();
        return isset($this->routes[$method][$this->currentUri]);
    }
    
    // =================================================
    // HTTP HANDLING
    // =================================================
    
    /**
     * Extract clean URI from request (removes query params, normalizes slashes)
     */
    private function resolveUri(): string
    {
        if (!isset($_SERVER['REQUEST_URI'])) {
            return '/';
        }
        
        $uri = parse_url($_SERVER['REQUEST_URI'])['path'] ?? '/';
        $uri = rtrim($uri, '/');
        
        return empty($uri) ? '/' : $uri;
    }
    
    /**
     * Get HTTP method with support for method spoofing via _method field
     */
    private function getEffectiveHttpMethod(): string
    {
        $actualMethod = $_SERVER['REQUEST_METHOD'] ?? 'GET';
        
        if ($actualMethod !== 'POST') {
            return $actualMethod;
        }
        
        $spoofedMethod = $_POST['_method'] ?? null;
        
        if ($spoofedMethod !== null) {
            $spoofedMethod = strtoupper(trim($spoofedMethod));
            $allowedSpoofedMethods = ['DELETE', 'PUT', 'PATCH'];
            
            if (in_array($spoofedMethod, $allowedSpoofedMethods, true)) {
                return $spoofedMethod;
            }
        }
        
        return $actualMethod;
    }
    
    // =================================================
    // ERROR HANDLING
    // =================================================
    
    /**
     * Display 404 error page
     */
    public function handleNotFound(): void
    {
        $this->handleHttpError(404, '404 - Page Not Found', 'The page you requested could not be found.');
    }

    /**
     * Display 403 authorization error page
     */
    public function handleNotAuthorized(): void
    {
        $this->handleHttpError(403, '403 - Unauthorized', 'You are not authorized to view this page.');
    }
    
    /**
     * Generic error handler with fallback for missing error views
     */
    private function handleHttpError(int $statusCode, string $title, string $message): void
    {
        http_response_code($statusCode);
        
        try {
            view((string)$statusCode, [
                'heading' => $title,
                'message' => $message
            ]);
        } catch (RuntimeException $e) {
            echo "<h1>{$title}</h1>";
            echo "<p>{$message}</p>";
            echo '<p><a href="/">Return to home page</a></p>';
        }
    }
    
    // =================================================
    // UTILITIES
    // =================================================
    
    /**
     * Get the current normalized URI for debugging/logging
     */
    public function getCurrentUri(): string
    {
        return $this->currentUri;
    }
}

