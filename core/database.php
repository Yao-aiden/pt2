<?php

class Database {
    private $connection;

    public function __construct() {
        $local = in_array($_SERVER['SERVER_NAME'] ?? '', ['localhost', '127.0.0.1', '::1'], true);
        $host = $local ? '127.0.0.1' : 'lrgs.ftsm.ukm.my';
        $database = $local ? 'pt2_a215501' : 'a215501';
        $username = $local ? 'root' : 'a215501';
        $password = getenv('PT2_DB_PASSWORD');
        if ($password === false) {
            if (!$local) {
                throw new RuntimeException('Set PT2_DB_PASSWORD for the server database.');
            }
            $password = '';
        }
        $this->connection = new PDO(
            "mysql:host=$host;dbname=$database;charset=utf8mb4",
            $username,
            $password,
            [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
             PDO::ATTR_EMULATE_PREPARES => false]
        );
    }

    public function getConnection() {
        return $this->connection;
    }
}
