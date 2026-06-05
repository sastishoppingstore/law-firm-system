<?php
/**
 * Database Configuration Class
 * Manages database connections with PDO and prepared statements
 */
class Database {
    private $host;
    private $db_name;
    private $username;
    private $password;
    private $charset = "utf8mb4";
    private static $instance = null;
    public $conn;

    private function __construct() {
        // Load config from file if exists, otherwise use defaults
        $config_file = __DIR__ . '/config.php';
        if (file_exists($config_file)) {
            $config = require $config_file;
            $this->host = $config['db_host'];
            $this->db_name = $config['db_name'];
            $this->username = $config['db_user'];
            $this->password = $config['db_pass'];
        } else {
            $this->host = 'localhost';
            $this->db_name = 'law_firm_db';
            $this->username = 'root';
            $this->password = '';
        }
    }

    public static function getInstance() {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    public function getConnection() {
        if ($this->conn === null) {
            try {
                $dsn = "mysql:host=" . $this->host . ";dbname=" . $this->db_name . ";charset=" . $this->charset;
                $options = [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES => false,
                ];
                $this->conn = new PDO($dsn, $this->username, $this->password, $options);
            } catch (PDOException $e) {
                error_log("Connection Error: " . $e->getMessage());
                die("Database connection failed. Please run <a href='/setup_db.php'>setup_db.php</a> first.");
            }
        }
        return $this->conn;
    }

    // Prevent cloning and unserialization
    private function __clone() {}
    public function __wakeup() {
        throw new Exception("Cannot unserialize singleton");
    }
}
?>
