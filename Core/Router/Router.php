<?php
declare(strict_types=1);

namespace Core\Router;

use RuntimeException;

/**
 * Router Class - URL Routing and Request Dispatching
 *
 * This class handles HTTP request routing with a clean, organized structure:
 * 
 * 1. Properties and Constructor
 * 2. Route Registration Methods
 * 3. Route Loading and Configuration
 * 4. Request Processing and Dispatch
 * 5. URI Resolution and HTTP Method Detection
 * 6. Error Handling (404, 403)
 * 7. Utility Methods
 *
 * @package App\Router
 */
class Router 
{
    // =====================================================
    // PROPERTIES AND CONSTRUCTOR
    // =====================================================
    
    /** @var string Application root directory path */
    private string $appRoot;
    
    /** @var array<string, array<string, string>> Routes storage: $routes[METHOD][URI] = controller */
    private array $routes;
    
    /** @var string Current normalized request URI */
    private string $currentUri;
    
    /**
     * Initialize router with app root
     * 
     * @param string $appRoot Application root directory path
     */
    public function __construct(string $appRoot) 
    {
        $this->appRoot = $appRoot;
        $this->routes = [];
        
        $this->currentUri = $this->resolveUri();
    }
    
    // =====================================================
    // ROUTE REGISTRATION METHODS
    // =====================================================

    /** Register GET route for data retrieval */
    public function get(string $uri, string $controller): void
    {
        $this->addRoute('GET', $uri, $controller);
    }
    
    /** Register POST route for data creation/submission */
    public function post(string $uri, string $controller): void
    {
        $this->addRoute('POST', $uri, $controller);
    }
    
    /** Register DELETE route for resource removal */
    public function delete(string $uri, string $controller): void
    {
        $this->addRoute('DELETE', $uri, $controller);
    }
    
    /** Register PATCH route for partial resource updates */
    public function patch(string $uri, string $controller): void
    {
        $this->addRoute('PATCH', $uri, $controller);
    }

    /** Register PUT route for complete resource replacement */
    public function put(string $uri, string $controller): void
    {
        $this->addRoute('PUT', $uri, $controller);
    }

    /** Store route in nested array structure for O(1) lookup */
    private function addRoute(string $method, string $uri, string $controller): void
    {
        $this->routes[$method][$uri] = $controller;
    }
    
    // =====================================================
    // ROUTE LOADING AND CONFIGURATION
    // =====================================================
    
    /**
     * Load routes from PHP configuration file with router instance available
     * 
     * This allows the routes.php file to call router methods directly
     * 
     * @param string $path Path to PHP file that uses the router instance
     * @return self For method chaining
     * @throws RuntimeException If file not found
     */
    public function loadRoutesWithInstance(string $path): self
    {
        if (!file_exists($path)) {
            throw new RuntimeException("Routes configuration file not found: {$path}");
        }
        
        // Make router instance available to the routes file
        // The $router variable will be accessible within the required file's scope
        $router = $this;
        require $path; // The routes.php file can now use $router->get(), $router->post(), etc.
        
        return $this;
    }
    
    // =====================================================
    // REQUEST PROCESSING AND DISPATCH
    // =====================================================
    
    /** 
     * Process current request: match route, validate controller, execute
     * 
     * @throws RuntimeException If controller file missing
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
        
        require $controllerPath;
    }
    
    /** Get absolute controller path for current route, or false if not found */
    public function getControllerPath(): string|false 
    {
        if (!$this->routeExists()) {
            return false;
        }
        
        $method = $this->getEffectiveHttpMethod();
        $controller = $this->routes[$method][$this->currentUri];
        
        return $this->appRoot . '/' . $controller;
    }
    
    /** Check if route exists for current method + URI (O(1) lookup) */
    public function routeExists(): bool 
    {
        $method = $this->getEffectiveHttpMethod();
        return isset($this->routes[$method][$this->currentUri]);
    }
    
    // =====================================================
    // URI RESOLUTION AND HTTP METHOD DETECTION
    // =====================================================
    
    /** Extract and normalize URI from request (removes query params, trailing slashes) */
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
     * Get HTTP method with spoofing support (POST + _method=DELETE/PUT/PATCH)
     * 
     * @return string Effective HTTP method for routing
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
    
    // =====================================================
    // ERROR HANDLING (404, 403)
    // =====================================================
    
    /** Display 404 page using the view template system */
    public function handleNotFound(): void
    {
        $this->handleHttpError(404, '404 - Page Not Found', 'The page you requested could not be found.');
    }

    /** Display 403 page using the view template system */
    public function handleNotAuthorized(): void 
    {
        $this->handleHttpError(403, '403 - Unauthorized', 'You are not authorized to view this page.');
    }
    
    /**
     * Generic HTTP error handler with view template support
     * 
     * @param int $statusCode HTTP status code (404, 403, 500, etc.)
     * @param string $title Error page title
     * @param string $message Error message to display
     * @return void
     */
    private function handleHttpError(int $statusCode, string $title, string $message): void
    {
        http_response_code($statusCode);
        
        try {
            // Try to load a specific view template for this error code
            view((string)$statusCode, [
                'heading' => $title,
                'message' => $message
            ]);
        } catch (RuntimeException $e) {
            // Fallback to generic error page if specific template doesn't exist
            echo "<h1>{$title}</h1>";
            echo "<p>{$message}</p>";
            echo '<p><a href="/">Return to home page</a></p>';
        }
    }
    
    // =====================================================
    // UTILITY METHODS
    // =====================================================
    
    /** Get normalized URI for current request (useful for debugging) */
    public function getCurrentUri(): string
    {
        return $this->currentUri;
    }
}

