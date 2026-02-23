<?php
// ===============================
// auth.php
// ❌ REMOVED session_start()
// ✅ SAFER login logic
// ===============================

require_once __DIR__ . '/db_connection.php';

class Auth {
    private $db;

    public function __construct() {
        $this->db = new Database();
    }

    // REGISTER
    public function register($full_name, $email, $phone, $password, $confirm_password) {
        if (!$full_name || !$email || !$phone || !$password) {
            return ['success' => false, 'message' => 'All fields are required'];
        }

        if ($password !== $confirm_password) {
            return ['success' => false, 'message' => 'Passwords do not match'];
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return ['success' => false, 'message' => 'Invalid email'];
        }

        $stmt = $this->db->prepare("SELECT id FROM users WHERE email=?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            return ['success' => false, 'message' => 'Email already exists'];
        }

        $hashed = password_hash($password, PASSWORD_DEFAULT);
        $role = 'user';
        $status = 'active';
        $profile_image = '';

        $stmt = $this->db->prepare(
            "INSERT INTO users (full_name,email,phone,password,role,status,profile_image)
             VALUES (?,?,?,?,?,?,?)"
        );
        $stmt->bind_param("sssssss", $full_name, $email, $phone, $hashed, $role, $status, $profile_image);

        if ($stmt->execute()) {
            return ['success' => true];
        }

        return ['success' => false, 'message' => 'Registration failed'];
    }

    // LOGIN
    public function login($email, $password) {
        if (!$email || !$password) {
            return ['success' => false, 'message' => 'Email and password required'];
        }

        $stmt = $this->db->prepare(
            "SELECT id, full_name, email, password, role, profile_image
             FROM users WHERE email=? AND status='active'"
        );
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();

        // ✅ IMPORTANT FIX
        if ($stmt->num_rows !== 1) {
            return ['success' => false, 'message' => 'Invalid email or password'];
        }

        $stmt->bind_result($id, $name, $email_db, $hash, $role, $image);
        $stmt->fetch();

        if (!password_verify($password, $hash)) {
            return ['success' => false, 'message' => 'Invalid email or password'];
        }

        // ✅ Session set ONLY here
        $_SESSION['logged_in'] = true;
        $_SESSION['user_id'] = $id;
        $_SESSION['user_name'] = $name;
        $_SESSION['user_email'] = $email_db;
        $_SESSION['user_role'] = $role;
        $_SESSION['user_image'] = $image;

        return ['success' => true, 'role' => $role];
    }

    public function isLoggedIn() {
        return isset($_SESSION['logged_in']) && $_SESSION['logged_in'];
    }

    public function isAdmin() {
        return $this->isLoggedIn() && $_SESSION['user_role'] === 'admin';
    }

    public function getCurrentUser() {
        if (!$this->isLoggedIn()) return null;
        return [
            'id' => $_SESSION['user_id'],
            'name' => $_SESSION['user_name'],
            'email' => $_SESSION['user_email'],
            'role' => $_SESSION['user_role'],
            'image' => $_SESSION['user_image']
        ];
    }
}
