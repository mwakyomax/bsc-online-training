<?php
header('Content-Type: application/json; charset=utf-8');

// Simple DB diagnostic script for development use
// Usage:
// - In browser: http://localhost/bsc2n/php/test_db.php
// - CLI: php php/test_db.php

require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../db_connection.php';

$db = new Database();

$result = [
    'ok' => false,
    'message' => '',
    'db_host' => DB_HOST ?? null,
    'db_name' => DB_NAME ?? null,
    'tables' => []
];

try {
    // $db is created by db_connection.php
    if (!isset($db) || !method_exists($db, 'getConnection')) {
        throw new Exception('Database object not available');
    }

    $conn = $db->getConnection();
    if ($conn->connect_error) {
        throw new Exception('Connection error: ' . $conn->connect_error);
    }

    // Check users table
    $res = $conn->query("SHOW TABLES LIKE 'users'");
    $hasUsers = ($res && $res->num_rows > 0);
    $result['tables']['users'] = $hasUsers;

    if ($hasUsers) {
        $q = $conn->query('SELECT COUNT(*) AS cnt FROM users');
        $row = $q->fetch_assoc();
        $result['tables']['users_count'] = intval($row['cnt']);
    }

    $result['ok'] = true;
    $result['message'] = 'DB connection OK';
} catch (Throwable $e) {
    $result['ok'] = false;
    $result['message'] = $e->getMessage();
}

echo json_encode($result, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);

?>