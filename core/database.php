<?php

class Database {
    private $connection;

    // Constructor runs automatically when you create a new Database object
    public function __construct() {
        try {
            // Create the PDO connection
            $local = in_array($_SERVER['SERVER_NAME'] ?? '', ['localhost', '127.0.0.1', '::1'], true);
            $host = $local ? '127.0.0.1' : 'lrgs.ftsm.ukm.my';
            $database = $local ? 'pt2_a215501' : 'a215501';
            $username = $local ? 'root' : 'a215501';
            $password = getenv('PT2_DB_PASSWORD');
            if ($password === false && !$local) {
                throw new RuntimeException('Set PT2_DB_PASSWORD for the server database.');
            }
            $this->connection = new PDO("mysql:host=$host;dbname=$database", $username, $password === false ? '' : $password);
            $this->connection->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $this->connection->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);
            $this->connection->exec("SET NAMES utf8mb4");
        } catch (PDOException $e) {
            // Handle connection errors gracefully
            echo "Database connection failed: " . $e->getMessage();
            exit;
        }
    }

    // Method to get the PDO connection
    public function getConnection() {
        return $this->connection;
    }
}

?>
