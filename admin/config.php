<?php
// config.php – database configuration
session_start();

define('DB_HOST', 'localhost');
define('DB_USER', 'root');          // your DB username
define('DB_PASS', '');              // your DB password
define('DB_NAME', 'srilanka_travel');

$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Site name used in admin panel
define('SITE_NAME', 'Sri Lanka Paradise Travel');

// Helper function to sanitize input
function sanitize($data) {
    global $conn;
    return mysqli_real_escape_string($conn, htmlspecialchars(trim($data)));
}
?>