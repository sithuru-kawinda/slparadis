<?php
require_once 'config.php';

// Check if user is logged in and is admin
function requireAdmin() {
    if(!isLoggedIn()) {
        $_SESSION['error'] = "Please login to access admin area";
        redirect('login.php');
    }
    
    if($_SESSION['user_role'] !== 'admin') {
        $_SESSION['error'] = "Access denied. Admin privileges required.";
        redirect('index.php');
    }
}

// Check admin and set page title
$page_title = isset($page_title) ? $page_title . ' - Admin' : 'Admin Panel';
requireAdmin();
?>