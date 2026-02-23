<?php
// ===============================
// config.php
// ONLY configuration constants
// ❌ REMOVED session_start() (was causing conflicts)
// ===============================

define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'bsc_training');
define('DB_SOCKET', '/opt/lampp/var/mysql/mysql.sock');

define('SITE_URL', 'http://localhost/bsc2n/');
define('SITE_NAME', 'BSC Online Training');

// Upload paths
define('UPLOAD_PATH', dirname(__FILE__) . '/../uploads/');
define('BOOK_UPLOAD_PATH', UPLOAD_PATH . 'books/');
define('VIDEO_UPLOAD_PATH', UPLOAD_PATH . 'videos/');
define('PROFILE_UPLOAD_PATH', UPLOAD_PATH . 'profiles/');

// Create folders if not exist
foreach ([UPLOAD_PATH, BOOK_UPLOAD_PATH, VIDEO_UPLOAD_PATH, PROFILE_UPLOAD_PATH] as $dir) {
    if (!file_exists($dir)) {
        mkdir($dir, 0777, true);
    }
}
