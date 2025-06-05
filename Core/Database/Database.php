<?php
declare(strict_types=1);

namespace App\Database;

use PDO;
use PDOException;
use RuntimeException;

/**
 * Database Class - Simple PDO wrapper for database operations
 *
 * This class provides a simplified interface for database operations using PDO.
 * Features:
 * - Lazy loading connection (only connects when needed)
 * - Simple query interface with parameter binding
 * - Secure defaults (PDO prepared statements, proper error modes)
 * - Connection validation and automatic reconnection
 *
 * Example usage:
 * $config = [
 *     'host' => 'localhost',
 *     'dbname' => 'mydb',
 *     'username' => 'user',
 *     'password' => 'pass'
 * ];
 * 
 * $db = new Database($config);
 * 
 * @package App\Database
 */
class Database 
{
    /**
     * The PDO database connection instance
     * 
     * This property stores the PDO connection object.
     * It's initially null and only created when needed (lazy loading).
     * 
     * @var PDO|null The database connection or null if not connected
     */
    private ?PDO $pdo = null;
    
    /**
     * Database connection configuration
     */
    private array $config;
    
    /**
     * Create a new database connection handler
     * 
     * The actual connection is established lazily when first needed.
     * This constructor only validates and stores the configuration.
     * No database connection is made until a query is executed.
     * 
     * 
     * Example:
     * $db = new Database([
     *     'host' => 'localhost',
     *     'dbname' => 'myapp',
     *     'username' => 'dbuser',
     *     'password' => 'secret',
     *     'port' => 3306,             // optional
     *     'charset' => 'utf8mb4',     // optional
     *     'timeout' => 5              // optional
     * ]);
     * ```
     * 
     * @param array<string, mixed> $config Database connection settings
     * @throws RuntimeException If required configuration is missing
     */
    public function __construct(array $config) 
    {
        // Validate that all required configuration keys are present
        // This prevents attempting to connect with missing information later
        if (!isset($config['host']) || !isset($config['dbname']) || 
            !isset($config['username']) || !isset($config['password'])) {
            throw new RuntimeException("Incomplete database configuration");
        }
        
        $this->config = $config;
    }

    /**
     * Connect to the database
     * 
     * Establishes a connection to the database server using PDO.
     * Implements the lazy loading pattern - only connects when needed.
     * 
     * This method:
     * 1. Checks if a connection already exists and is valid
     * 2. If not, creates a new connection with secure settings
     * 3. Returns the PDO object for use in queries
     * 
     * Connection validation:
     * If a connection already exists, it's tested before reuse.
     * If the test fails (e.g., server timeout, connection dropped),
     * the connection is reset and a new one is established.
     * 
     * @return PDO The PDO connection object
     * @throws RuntimeException If connection cannot be established
     * @private This is an internal method used by query() and getPdo()
     */
    private function connect(): PDO 
    {
        // CONNECTION REUSE: Check if we already have a valid connection
        if ($this->pdo !== null) {
            try {
                // Test the connection with a lightweight query
                // This verifies the connection is still active before reusing it
                // Prevents using a stale connection that might have timed out
                $this->pdo->query('SELECT 1');
                return $this->pdo;
            } catch (PDOException $e) {
                // Connection failed (could be timeout, server restart, network issue)
                // Reset the connection object so we create a fresh connection
                $this->pdo = null;
            }
        }

        try {
            // CONNECTION CREATION: Build the DSN (Data Source Name) string
            $host = $this->config['host'];
            $port = $this->config['port'] ?? 3306; // Default MySQL port
            $dbname = $this->config['dbname'];
            $charset = $this->config['charset'] ?? 'utf8mb4'; // Full Unicode support
            
            // Construct the DSN with all connection parameters
            $dsn = "mysql:host=$host;port=$port;dbname=$dbname;charset=$charset";
            
            // Create PDO instance with secure defaults
            // Sets connection timeout to prevent hanging on connection issues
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
            // ERROR HANDLING: Log the error and throw a user-friendly exception
            error_log("Database connection failed: {$e->getMessage()}");
            throw new RuntimeException("Failed to connect to database: {$e->getMessage()}", 0, $e);
        }
    }

    /**
     * Execute an SQL statement with parameter binding
     * 
     * Universal method for any SQL operation (SELECT, INSERT, UPDATE, DELETE).
     * All queries use prepared statements with parameter binding for security.
     * 
     * QUERY TYPES:
     * 
     * 1. SELECT queries - return data:
     * // Simple query with positional parameters
     * $users = $db->query("SELECT * FROM users WHERE status = ? AND role = ?", 
     *     ['active', 'admin']);
     * 
     * // Query with named parameters
     * $user = $db->query(
     *     "SELECT * FROM users WHERE email = :email",
     *     [':email' => 'john@example.com']
     * );
     * 
     * ```
     * 2. INSERT queries:
     * // Insert with positional parameters
     * $db->query(
     *     "INSERT INTO users (name, email, created_at) VALUES (?, ?, NOW())",
     *     ['John Doe', 'john@example.com']
     * );
     * 
     * // Get the ID of the inserted row
     * $lastId = $db->getPdo()->lastInsertId();
     * ```
     * 
     * 3. UPDATE queries:
     * ```php
     * // Update with named parameters
     * $db->query(
     *     "UPDATE users SET status = :status WHERE id = :id",
     *     [':status' => 'inactive', ':id' => 5]
     * );
     * ```
     * 
     * 4. DELETE queries:
     * ```php
     * // Delete with positional parameter
     * $db->query("DELETE FROM users WHERE id = ?", [10]);
     * ```
     * 
     * @param string $sql The SQL statement to execute
     * @param array<string|int, mixed> $params Parameters to bind to the statement
     * @return array<int, array<string, mixed>> Results array (empty for non-SELECT operations)
     * @throws RuntimeException If execution fails
     */
    public function query(string $sql, array $params = []): array
    {
        try {
            // Get a valid database connection
            // This uses lazy loading - only connects when needed
            $stmt = $this->connect()->prepare($sql);
        
            // Execute the prepared statement with parameters
            $stmt->execute($params);
            
            // Return the query results
            return $stmt->fetchAll();
            
        } catch (PDOException $e) {
            throw new RuntimeException("Database error: " . $e->getMessage());
        }
    }

    /**
     * Execute an SQL statement and return a single record
     * 
     * This method is useful for queries that should return only one record,
     * such as selecting by primary key or unique identifier.
     * 
     * Example usage:
     * // Get a single user by ID
     * $user = $db->queryOne("SELECT * FROM users WHERE id = ?", [5]);
     * 
     * // Get user by unique email
     * $user = $db->queryOne(
     *     "SELECT * FROM users WHERE email = ?",
     *     ['john@example.com']
     * );
     * ```
     * 
     * @param string $sql The SQL statement to execute
     * @param array<string|int, mixed> $params Parameters to bind to the statement
     * @return array<string, mixed>|null The first record found or null if no records
     * @throws RuntimeException If execution fails
     */
    public function queryOne(string $sql, array $params = []): ?array
    {
        try {
            $stmt = $this->connect()->prepare($sql);
            $stmt->execute($params);
            
            $result = $stmt->fetch();
            
            // Return null if no record found, otherwise return the record
            return $result === false ? null : $result;
            
        } catch (PDOException $e) {
            throw new RuntimeException("Database error: " . $e->getMessage());
        }
    }
    
    /**
     * Get the PDO instance for direct access
     * 
     * Provides access to the raw PDO object for operations not covered by the query method,
     * such as transactions, stored procedures, or specialized fetch modes.
     * 
     * TRANSACTION EXAMPLE:
     * $pdo = $db->getPdo();
     * 
     * // Start transaction
     * $pdo->beginTransaction();
     * 
     * try {
     *     // Multiple operations that must succeed or fail together
     *     $db->query("UPDATE accounts SET balance = balance - 100 WHERE id = ?", [1]);
     *     $db->query("UPDATE accounts SET balance = balance + 100 WHERE id = ?", [2]);
     *     
     *     // Commit if all operations succeed
     *     $pdo->commit();
     * } catch (Exception $e) {
     *     // Rollback if any operation fails
     *     $pdo->rollBack();
     *     throw $e;
     * }
     * ```
     * 
     * LASTINSERTID EXAMPLE:
     * $db->query("INSERT INTO users (name) VALUES (?)", ["John"]);
     * $userId = $db->getPdo()->lastInsertId();
     * echo "New user ID: " . $userId;
     * ```
     * 
     * @return PDO The PDO connection object
     * @throws RuntimeException If connection cannot be established
     */
    public function getPdo(): PDO
    {
        // Connect and return the PDO instance
        // The connect() method ensures we have a valid connection
        // and will throw an exception if connection fails
        return $this->connect();
    }
}
