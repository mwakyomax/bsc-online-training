<?php
// ===============================
// auth_handler.php
// ✅ ONLY place where session starts
// ✅ Correct require paths
// ===============================

ini_set('display_errors', 1);
error_reporting(E_ALL);

header('Content-Type: application/json');

session_start(); // ✅ SESSION STARTS HERE ONLY

require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../db_connection.php';
require_once __DIR__ . '/../auth.php';

function send_json($data, $code = 200) {
    http_response_code($code);
    echo json_encode($data);
    exit;
}

try {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        send_json(['success' => false, 'message' => 'POST required'], 405);
    }

    $action = $_POST['action'] ?? '';

    if (!$action) {
        send_json(['success' => false, 'message' => 'No action'], 400);
    }

    $auth = new Auth();

    if ($action === 'login') {
        send_json(
            $auth->login($_POST['email'] ?? '', $_POST['password'] ?? '')
        );
    }

    if ($action === 'register') {
        send_json(
            $auth->register(
                $_POST['full_name'] ?? '',
                $_POST['email'] ?? '',
                $_POST['phone'] ?? '',
                $_POST['password'] ?? '',
                $_POST['confirm_password'] ?? ''
            )
        );
    }

    send_json(['success' => false, 'message' => 'Invalid action'], 400);

} catch (Throwable $e) {
    send_json(['success' => false, 'message' => $e->getMessage()], 500);
}
