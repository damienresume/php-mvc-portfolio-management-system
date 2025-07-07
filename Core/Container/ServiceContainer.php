<?php
declare(strict_types=1);
namespace Core\Container;

use RuntimeException;
use Closure;

/**
 * Service Container
 * 
 * A simple dependency injection container that manages application services.
 * Allows you to register services once and reuse them throughout your app.
 * 
 * Basic Usage:
 * ServiceContainer::register('database', function() { return new Database(); });
 * $db = ServiceContainer::get('database');
 */
class ServiceContainer
{
    /** @var array Already created service instances */
    private static array $services = [];
    
    /** @var array Service creation bindings/factories */
    private static array $bindings = [];
    
    /** @var array Service name aliases/nicknames */
    private static array $nicknames = [];
    
    /**
     * Register a service factory function
     * 
     * This tells the container how to create a service when it's needed.
     * Think of it like giving the container a instruction - you're not making
     * the service yet, just telling it how to make one later.
     * 
     * Example:
     * ServiceContainer::register('database', function() {
     *     return new Database(['host' => 'localhost']);
     * });
     * 
     * @param string $name Service name (like 'database', 'mailer')
     * @param Closure $factory Function that creates and returns the service
     */
    public static function register(string $name, Closure $factory): void
    {
        self::$bindings[$name] = $factory;
    }
    
    /**
     * Create a nickname/alias for a service
     * 
     * This lets you create shorter or alternative names for services.
     * Instead of typing 'database' every time, you can create a 'db' nickname.
     * Both names will return the exact same service instance.
     * 
     * Example:
     * ServiceContainer::nickname('db', 'database');
     * // Now both ServiceContainer::get('database') and ServiceContainer::get('db')
     * // will return the same database instance
     * 
     * @param string $nickname Short name to use (like 'db', 'mail')
     * @param string $realName Actual service name (like 'database', 'mailer')
     */
    public static function nickname(string $nickname, string $realName): void
    {
        self::$nicknames[$nickname] = $realName;
    }
    
    /**
     * Get a service instance (creates once, reuses afterwards)
     * 
     * This is the main way to get services from the container. It uses the
     * "singleton pattern" - the first time you ask for a service, it creates it
     * and remembers it. Every time after that, it gives you the same instance.
     * This is efficient and ensures you don't create multiple database connections.
     * 
     * Example:
     * $db1 = ServiceContainer::get('database');  // Creates new database
     * $db2 = ServiceContainer::get('database');  // Returns same database
     * // $db1 and $db2 are the exact same object
     * 
     * @param string $name Service name or nickname (like 'database' or 'db')
     * @return object The service instance
     */
    public static function get(string $name): object
    {
        $realName = self::$nicknames[$name] ?? $name;
        
        if (isset(self::$services[$realName])) {
            return self::$services[$realName];
        }
        
        $object = self::makeNew($realName);
        self::$services[$realName] = $object;
        
        return $object;
    }
    
    /**
     * Get a fresh instance every time (doesn't reuse)
     * 
     * Unlike get(), this creates a brand new instance every time you call it.
     * Use this when you specifically need separate instances of a service,
     * like creating multiple database connections or separate email objects.
     * 
     * Example:
     * $db1 = ServiceContainer::fresh('database');  // Creates new database
     * $db2 = ServiceContainer::fresh('database');  // Creates another new database
     * // $db1 and $db2 are completely different objects
     * 
     * @param string $name Service name or nickname (like 'database' or 'db')
     * @return object A new service instance
     */
    public static function fresh(string $name): object
    {
        $realName = self::$nicknames[$name] ?? $name;
        return self::makeNew($realName);
    }
    
    /**
     * Create a new service instance using its binding
     * 
     * This is an internal helper method that actually calls the factory function
     * you provided when registering a service.
     */
    private static function makeNew(string $name): object
    {
        if (!isset(self::$bindings[$name])) {
            throw new RuntimeException("Service '{$name}' not registered. Did you forget to call ServiceContainer::register('{$name}', function() { ... })?");
        }
        
        $binding = self::$bindings[$name];
        return $binding();
    }
    
    /**
     * Check if a service is registered
     * 
     * This lets you check if the container knows how to create a service
     * before you try to get it. Useful for conditional logic or debugging.
     * 
     * Example:
     * if (ServiceContainer::has('mailer')) {
     *     $mail = ServiceContainer::get('mailer');
     *     // Send email
     * } else {
     *     // Handle case where mailer isn't set up
     * }
     * 
     * @param string $name Service name or nickname to check
     * @return bool True if service is registered, false if not
     */
    public static function has(string $name): bool
    {
        $realName = self::$nicknames[$name] ?? $name;
        return isset(self::$bindings[$realName]);
    }
    
    /**
     * Get all registered service names
     * 
     * This returns an array of all the service names you've registered.
     * Useful for debugging, documentation, or building admin interfaces.
     * 
     * Example:
     * $services = ServiceContainer::listAll();
     * // Returns: ['database', 'router', 'error_handler', 'mailer']
     * 
     * @return array List of all registered service names
     */
    public static function listAll(): array
    {
        return array_keys(self::$bindings);
    }
    
    /**
     * Clear all services (useful for testing)
     * 
     * This completely wipes the container clean, removing all registered services,
     * created instances, and nicknames. Mainly used in unit tests to start fresh
     * between test cases. Don't use this in production code!
     * 
     * Example (in a test):
     * ServiceContainer::reset();  // Clean slate
     * ServiceContainer::register('database', function() {
     *     return new FakeDatabase();  // Use test database
     * });
     */
    public static function reset(): void
    {
        self::$services = [];
        self::$bindings = [];
        self::$nicknames = [];
    }
    
    /**
     * Quick database access shortcut
     * 
     * This is a convenience method that's equivalent to ServiceContainer::get('database').
     * It's here because database access is so common in web applications.
     * 
     * Example:
     * $db = ServiceContainer::database();  // Same as ServiceContainer::get('database')
     * $users = $db->query('SELECT * FROM users');
     * 
     * @return object The database service instance
     */
    public static function database(): object
    {
        return self::get('database');
    }
}
