<?php
/**
 * Database Configuration
 * PayG SuperChat CRM - MySQL Database Connection
 */

class Database {
    private $host = 'localhost';
    private $db_name = 'supedmws_paygcrm';
    private $username = 'supedmws_paygcrm';
    private $password = 'Superchat@007';
    private $charset = 'utf8mb4';

    public $conn;

    public function getConnection() {
        $this->conn = null;

        try {
            $dsn = "mysql:host={$this->host};dbname={$this->db_name};charset={$this->charset}";
            $this->conn = new PDO($dsn, $this->username, $this->password, [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false
            ]);
        } catch (PDOException $e) {
            // DO NOT ECHO ANYTHING (breaks JSON output)
            error_log("DB Connection Error: " . $e->getMessage());
            return null;
        }

        return $this->conn;
    }
}

function getDB() {
    static $db = null;
    if ($db === null) {
        $database = new Database();
        $db = $database->getConnection();
    }
    return $db;
}

?>
