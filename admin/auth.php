<?php
// admin/auth.php - Admin authentication
require_once __DIR__ . '/../config.php'; // Include main config

// Check if user is logged in and is admin
if (!isAdmin()) {
    // Not logged in or not admin, redirect to login page
    redirect('../login.php');
}

// Optional: Check if session has expired
if (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity'] > 3600)) {
    // Session expired after 1 hour
    session_unset();
    session_destroy();
    redirect('../login.php?expired=1');
}

// Update last activity time
$_SESSION['last_activity'] = time();

// Get current admin info
$admin_id = $_SESSION['user_id'];
$admin_name = $_SESSION['user_name'] ?? 'Admin';
?>