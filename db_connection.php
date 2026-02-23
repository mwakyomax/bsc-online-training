<?php
// ===============================
// db_connection.php
// ❌ REMOVED global $db
// ❌ REMOVED die()
// ✅ THROW exception instead
// ===============================

require_once __DIR__ . '/config.php';

class Database {
    private $connection;

    public function __construct() {
        $this->connect();
    }

    private function connect() {
        $this->connection = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME, 3306, DB_SOCKET);

        if ($this->connection->connect_error) {
            // ❌ die() removed → breaks fetch()
            throw new Exception('Database connection failed');
        }

        $this->connection->set_charset('utf8mb4');
    }

    public function prepare($sql) {
        return $this->connection->prepare($sql);
    }

    public function getConnection() {
        return $this->connection;
    }
}
