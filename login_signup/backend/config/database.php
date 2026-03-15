<?php
/**
 * =====================================================
 * DATABASE CONFIGURATION
 * 
 * Database connection and configuration settings
 * =====================================================
 */

// Database credentials
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');  // Leave empty if no password
define('DB_NAME', 'auth_system');
define('DB_PORT', 3306);

// Application settings
define('APP_NAME', 'Authentication System');
define('APP_ENV', 'development');  // 'development' or 'production'
define('APP_DEBUG', true);

// Security settings
define('PASSWORD_ALGO', PASSWORD_BCRYPT);
define('PASSWORD_COST', 10);
define('SESSION_TIMEOUT', 3600);  // 1 hour in seconds
define('SESSION_NAME', 'auth_session');

// CORS and Security headers
define('ALLOWED_ORIGINS', ['http://localhost', 'http://127.0.0.1']);
define('API_KEY', 'your-secret-api-key-here');

// Email settings (if needed)
define('SMTP_HOST', 'smtp.gmail.com');
define('SMTP_PORT', 587);
define('SMTP_USER', 'your-email@gmail.com');
define('SMTP_PASS', 'your-app-password');
define('FROM_EMAIL', 'noreply@yourdomain.com');
define('FROM_NAME', APP_NAME);

/**
 * Database Connection Class
 */
class Database {
    private $connection;
    private static $instance = null;

    private function __construct() {
        $this->connect();
    }

    /**
     * Get singleton instance of database
     */
    public static function getInstance() {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    /**
     * Connect to database
     */
    private function connect() {
        try {
            $dsn = "mysql:host=" . DB_HOST . ";port=" . DB_PORT . ";dbname=" . DB_NAME;
            
            $this->connection = new PDO(
                $dsn,
                DB_USER,
                DB_PASS,
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8mb4"
                ]
            );
        } catch (PDOException $e) {
            if (APP_DEBUG) {
                die("Database Connection Error: " . $e->getMessage());
            } else {
                die("Database connection failed. Please contact support.");
            }
        }
    }

    /**
     * Get database connection
     */
    public function getConnection() {
        return $this->connection;
    }

    /**
     * Prepare and execute query
     */
    public function execute($query, $params = []) {
        try {
            $stmt = $this->connection->prepare($query);
            $stmt->execute($params);
            return $stmt;
        } catch (PDOException $e) {
            if (APP_DEBUG) {
                throw new Exception("Query Error: " . $e->getMessage());
            }
            throw new Exception("Database error occurred");
        }
    }

    /**
     * Fetch single row
     */
    public function fetchOne($query, $params = []) {
        $stmt = $this->execute($query, $params);
        return $stmt->fetch();
    }

    /**
     * Fetch all rows
     */
    public function fetchAll($query, $params = []) {
        $stmt = $this->execute($query, $params);
        return $stmt->fetchAll();
    }

    /**
     * Insert record
     */
    public function insert($table, $data) {
        $columns = array_keys($data);
        $values = array_values($data);
        $placeholders = array_fill(0, count($data), '?');

        $query = "INSERT INTO $table (" . implode(', ', $columns) . ") 
                  VALUES (" . implode(', ', $placeholders) . ")";

        return $this->execute($query, $values);
    }

    /**
     * Update record
     */
    public function update($table, $data, $where, $whereParams = []) {
        $sets = [];
        $params = [];

        foreach ($data as $key => $value) {
            $sets[] = "$key = ?";
            $params[] = $value;
        }

        $params = array_merge($params, $whereParams);

        $query = "UPDATE $table SET " . implode(', ', $sets) . " WHERE $where";

        return $this->execute($query, $params);
    }

    /**
     * Delete record
     */
    public function delete($table, $where, $params = []) {
        $query = "DELETE FROM $table WHERE $where";
        return $this->execute($query, $params);
    }

    /**
     * Get last insert ID
     */
    public function lastInsertId() {
        return $this->connection->lastInsertId();
    }
}
?>
