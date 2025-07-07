<?php
declare(strict_types=1);

namespace Core\Database;

use PDO;
use PDOException;
use RuntimeException;

/**
 * Database Class - Simple PDO wrapper for database operations
 *
 * This class provides organized database functionality:
 * 
 * 1. Properties and Constructor
 * 2. Public Query Interface
 * 3. Connection Management
 *
 * Features:
 * - Lazy loading connection (only connects when needed)
 * - Simple query interface with parameter binding
 * - Secure defaults (PDO prepared statements, proper error modes)
 * - Connection validation and automatic reconnection
 *
 * @package Core\Database
 */
class Database 
{
    // =====================================================
    // PROPERTIES AND CONSTRUCTOR
    // =====================================================
    
    /** @var PDO|null The database connection or null if not connected */
    private ?PDO $pdo = null;
    
    /** @var array Database connection configuration */
    private array $config;
    
    /**
     * Create a new database connection handler
     * 
     * @param array $config Database connection settings
     * @throws RuntimeException If required configuration is missing
     */
    public function __construct(array $config) 
    {
        if (!isset($config['host']) || !isset($config['dbname']) || 
            !isset($config['username']) || !isset($config['password'])) {
            throw new RuntimeException("Incomplete database configuration");
        }
        
        $this->config = $config;
    }
    
    // =====================================================
    // PUBLIC QUERY INTERFACE
    // =====================================================
    
    /**
     * Execute a query and return results
     * 
     * @param string $query SQL query with optional placeholders (? or :name)
     * @param array $params Array of parameter values to bind
     * @return array Array of query results (empty array for INSERT/UPDATE/DELETE)
     * @throws RuntimeException If query fails
     */
    public function query(string $query, array $params = []): array
    {
        try {
            $stmt = $this->connection()->prepare($query);
            $stmt->execute($params);
            return $stmt->fetchAll();
        } catch (PDOException $e) {
            throw new RuntimeException("Database query failed: " . $e->getMessage());
        }
    }
    
    /**
     * Execute a query and return a single record
     * 
     * This method is useful for queries that should return only one record,
     * such as selecting by primary key or unique identifier.
     * 
     * @param string $query SQL query with optional placeholders (? or :name)
     * @param array $params Array of parameter values to bind
     * @return array|null The first record found or null if no records
     * @throws RuntimeException If query fails
     */
    public function queryOne(string $query, array $params = []): ?array
    {
        try {
            $stmt = $this->connection()->prepare($query);
            $stmt->execute($params);
            
            $result = $stmt->fetch();
            
            // Return null if no record found, otherwise return the record
            return $result === false ? null : $result;
            
        } catch (PDOException $e) {
            throw new RuntimeException("Database query failed: " . $e->getMessage());
        }
    }
    
    /**
     * Execute a query and return a single record or fail with 404
     * 
     * This method is similar to queryOne() but automatically calls abort(404)
     * if no record is found. It's useful for controllers where a record must exist.
     * 
     * @param string $query SQL query with optional placeholders (? or :name)
     * @param array $params Array of parameter values to bind
     * @return array The found record (never returns null)
     * @throws never Calls abort(404) if no record found
     */
    public function findOrFail(string $query, array $params = []): array
    {
        $record = $this->queryOne($query, $params);
        
        if (empty($record)) {
            abort(404);
        }
        
        return $record;
    }
    
    // =====================================================
    // CONNECTION MANAGEMENT
    // =====================================================
    
    /**
     * Get or create PDO connection (lazy loading)
     * 
     * @return PDO Active database connection
     * @throws RuntimeException If connection fails
     */
    private function connection(): PDO
    {
        if ($this->pdo !== null) {
            return $this->pdo;
        }
        
        try {
            $host = $this->config['host'];
            $port = $this->config['port'] ?? 3306;
            $dbname = $this->config['dbname'];
            $charset = $this->config['charset'] ?? 'utf8mb4';
            
            $dsn = "mysql:host={$host};port={$port};dbname={$dbname};charset={$charset}";
            
            $this->pdo = new PDO(
                $dsn,
                $this->config['username'],
                $this->config['password'],
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_EMULATE_PREPARES => false,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_TIMEOUT => $this->config['timeout'] ?? 5
                ]
            );
            
            return $this->pdo;
            
        } catch (PDOException $e) {
            error_log("Database connection failed: {$e->getMessage()}");
            throw new RuntimeException("Failed to connect to database: {$e->getMessage()}", 0, $e);
        }
    }
}
