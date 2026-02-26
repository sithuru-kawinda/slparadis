<?php
// header.php – common header for admin panel
if (empty($page_title)) $page_title = 'Admin Panel';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0, user-scalable=yes">
    <title><?php echo $page_title; ?> - <?php echo SITE_NAME; ?> Admin</title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">
    <!-- DataTables -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/dataTables.bootstrap5.min.css">
    <!-- Summernote -->
    <link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-bs4.min.css" rel="stylesheet">
    <!-- AOS Animation -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

    <style>
    :root {
        --admin-primary: #2c3e50;
        --admin-secondary: #34495e;
        --admin-success: #27ae60;
        --admin-danger: #e74c3c;
        --admin-warning: #f39c12;
        --admin-info: #3498db;
        --admin-light: #ecf0f1;
        --admin-dark: #2c3e50;
        --sidebar-width: 280px;
        --sidebar-collapsed: 70px;
        --header-height: 70px;
        --mobile-header-height: 60px;
    }

    /* Reset & Base Styles */
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    body {
        font-family: 'Poppins', sans-serif;
        background: #f4f6f9;
        overflow-x: hidden;
        width: 100%;
        min-height: 100vh;
    }

    /* Sidebar Styles */
    .admin-sidebar {
        position: fixed;
        top: 0;
        left: 0;
        height: 100vh;
        width: var(--sidebar-width);
        background: linear-gradient(135deg, var(--admin-primary), var(--admin-secondary));
        color: #fff;
        overflow-y: auto;
        overflow-x: hidden;
        transition: all 0.3s ease;
        z-index: 1050;
        box-shadow: 2px 0 10px rgba(0, 0, 0, 0.1);
    }

    .admin-sidebar.collapsed {
        width: var(--sidebar-collapsed);
    }

    .admin-sidebar.collapsed .sidebar-header h3,
    .admin-sidebar.collapsed .sidebar-header p,
    .admin-sidebar.collapsed .nav-link span {
        display: none;
    }

    .admin-sidebar.collapsed .nav-link {
        justify-content: center;
        padding: 15px;
    }

    .admin-sidebar.collapsed .nav-link i {
        margin: 0;
        font-size: 1.3rem;
    }

    .admin-sidebar .sidebar-header {
        padding: 20px;
        text-align: center;
        border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        min-height: 100px;
        display: flex;
        flex-direction: column;
        justify-content: center;
    }

    .admin-sidebar .sidebar-header h3 {
        margin: 0;
        font-size: clamp(1.2rem, 2vw, 1.5rem);
        font-weight: 600;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .admin-sidebar .sidebar-header h3 i {
        font-size: 1.3rem;
    }

    .admin-sidebar .sidebar-header p {
        margin: 5px 0 0;
        font-size: 0.85rem;
        opacity: 0.8;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .admin-sidebar .nav-menu {
        padding: 20px 0;
        list-style: none;
        margin: 0;
    }

    .admin-sidebar .nav-item {
        list-style: none;
        width: 100%;
    }

    .admin-sidebar .nav-link {
        padding: 12px 25px;
        color: rgba(255, 255, 255, 0.8);
        display: flex;
        align-items: center;
        gap: 12px;
        transition: all 0.3s ease;
        text-decoration: none;
        white-space: nowrap;
        position: relative;
        min-height: 50px;
    }

    .admin-sidebar .nav-link:hover,
    .admin-sidebar .nav-link.active {
        background: rgba(255, 255, 255, 0.1);
        color: #fff;
        border-left: 4px solid var(--admin-warning);
    }

    .admin-sidebar .nav-link i {
        width: 20px;
        font-size: 1.1rem;
        text-align: center;
        flex-shrink: 0;
    }

    .admin-sidebar .nav-link span {
        font-size: 0.95rem;
        transition: all 0.3s ease;
    }

    /* Main Content Area */
    .admin-main {
        margin-left: var(--sidebar-width);
        padding: 20px;
        transition: all 0.3s ease;
        min-height: 100vh;
        width: calc(100% - var(--sidebar-width));
    }

    .admin-main.sidebar-collapsed {
        margin-left: var(--sidebar-collapsed);
        width: calc(100% - var(--sidebar-collapsed));
    }

    /* Top Navigation */
    .admin-top-nav {
        background: #fff;
        padding: 15px 25px;
        border-radius: 15px;
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.05);
        margin-bottom: 25px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        min-height: var(--header-height);
        border: 1px solid rgba(0, 0, 0, 0.05);
    }

    .admin-top-nav .page-title {
        margin: 0;
        font-size: clamp(1.2rem, 3vw, 1.5rem);
        font-weight: 600;
        color: var(--admin-primary);
    }

    .admin-top-nav .user-info {
        display: flex;
        align-items: center;
        gap: 15px;
    }

    .admin-top-nav .user-info img {
        width: 45px;
        height: 45px;
        border-radius: 50%;
        object-fit: cover;
        border: 2px solid var(--admin-light);
    }

    /* Menu Toggle Button */
    .menu-toggle {
        background: transparent;
        border: none;
        font-size: 1.5rem;
        color: var(--admin-primary);
        width: 45px;
        height: 45px;
        border-radius: 10px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all 0.3s ease;
        background: var(--admin-light);
    }

    .menu-toggle:hover {
        background: var(--admin-primary);
        color: #fff;
    }

    /* Cards */
    .admin-card {
        background: #fff;
        border-radius: 15px;
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.05);
        padding: 20px;
        margin-bottom: 25px;
        border: 1px solid rgba(0, 0, 0, 0.05);
        transition: all 0.3s ease;
    }

    .admin-card:hover {
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
    }

    .admin-card .card-header {
        background: none;
        border-bottom: 2px solid #f4f6f9;
        padding: 0 0 15px 0;
        margin-bottom: 15px;
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        justify-content: space-between;
        align-items: center;
    }

    .admin-card .card-header h5 {
        margin: 0;
        font-weight: 600;
        color: var(--admin-primary);
        font-size: clamp(1rem, 2.5vw, 1.2rem);
    }

    /* Stats Cards */
    .stat-card {
        background: #fff;
        border-radius: 15px;
        padding: 20px;
        display: flex;
        align-items: center;
        gap: 15px;
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.05);
        transition: all 0.3s ease;
        height: 100%;
        border: 1px solid rgba(0, 0, 0, 0.05);
    }

    .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
    }

    .stat-card .icon {
        width: 60px;
        height: 60px;
        border-radius: 15px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.8rem;
        color: #fff;
        flex-shrink: 0;
    }

    .stat-card .info {
        flex: 1;
        min-width: 0;
    }

    .stat-card .info h3 {
        margin: 0;
        font-size: clamp(1.5rem, 3vw, 1.8rem);
        font-weight: 700;
        line-height: 1.2;
        color: var(--admin-dark);
    }

    .stat-card .info p {
        margin: 0;
        color: #7f8c8d;
        font-size: 0.9rem;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    /* Tables */
    .table-responsive {
        width: 100%;
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
        margin: 0;
        border-radius: 10px;
    }

    .admin-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 600px;
    }

    .admin-table th {
        background: #f8f9fa;
        padding: 15px;
        font-weight: 600;
        color: var(--admin-primary);
        font-size: 0.9rem;
        white-space: nowrap;
    }

    .admin-table td {
        padding: 15px;
        vertical-align: middle;
        font-size: 0.9rem;
        border-bottom: 1px solid #e9ecef;
    }

    .admin-table img {
        width: 50px;
        height: 50px;
        border-radius: 10px;
        object-fit: cover;
    }

    /* Status Badges */
    .badge-status {
        padding: 6px 12px;
        border-radius: 30px;
        font-size: 0.8rem;
        font-weight: 500;
        display: inline-block;
        min-width: 90px;
        text-align: center;
    }

    .badge-pending {
        background: #fff3cd;
        color: #856404;
        border: 1px solid #ffeeba;
    }

    .badge-confirmed {
        background: #d4edda;
        color: #155724;
        border: 1px solid #c3e6cb;
    }

    .badge-cancelled {
        background: #f8d7da;
        color: #721c24;
        border: 1px solid #f5c6cb;
    }

    /* Buttons */
    .btn-admin {
        padding: 10px 20px;
        border-radius: 10px;
        font-weight: 500;
        transition: all 0.3s ease;
        border: none;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        font-size: 0.95rem;
        min-height: 44px;
        text-decoration: none;
        cursor: pointer;
    }

    .btn-admin i {
        font-size: 1rem;
    }

    .btn-admin-primary {
        background: linear-gradient(135deg, var(--admin-primary), var(--admin-secondary));
        color: #fff;
    }

    .btn-admin-primary:hover {
        background: linear-gradient(135deg, var(--admin-secondary), var(--admin-primary));
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(44, 62, 80, 0.3);
        color: #fff;
    }

    .btn-admin-success {
        background: linear-gradient(135deg, var(--admin-success), #218838);
        color: #fff;
    }

    .btn-admin-success:hover {
        background: linear-gradient(135deg, #218838, var(--admin-success));
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(39, 174, 96, 0.3);
        color: #fff;
    }

    .btn-admin-danger {
        background: linear-gradient(135deg, var(--admin-danger), #c82333);
        color: #fff;
    }

    .btn-admin-warning {
        background: linear-gradient(135deg, var(--admin-warning), #e67e22);
        color: #fff;
    }

    .btn-admin-info {
        background: linear-gradient(135deg, var(--admin-info), #2980b9);
        color: #fff;
    }

    /* Forms */
    .admin-form .form-label {
        font-weight: 500;
        color: var(--admin-primary);
        margin-bottom: 5px;
        font-size: 0.95rem;
    }

    .admin-form .form-control,
    .admin-form .form-select {
        border: 2px solid #e9ecef;
        border-radius: 10px;
        padding: 12px 15px;
        transition: all 0.3s ease;
        font-size: 1rem;
        width: 100%;
    }

    .admin-form .form-control:focus,
    .admin-form .form-select:focus {
        border-color: var(--admin-primary);
        box-shadow: 0 0 0 0.2rem rgba(44, 62, 80, 0.1);
        outline: none;
    }

    /* Image Preview */
    .image-preview {
        width: 100%;
        max-width: 300px;
        height: 200px;
        border: 2px dashed #e0e0e0;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-top: 10px;
        overflow: hidden;
        position: relative;
        background: #f8f9fa;
    }

    .image-preview img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .image-preview .remove-image {
        position: absolute;
        top: 10px;
        right: 10px;
        background: rgba(231, 76, 60, 0.9);
        color: #fff;
        width: 35px;
        height: 35px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        border: 2px solid #fff;
        transition: all 0.3s ease;
    }

    .image-preview .remove-image:hover {
        background: var(--admin-danger);
        transform: scale(1.1);
    }

    /* Dropdown Menu */
    .dropdown-menu {
        border: none;
        border-radius: 12px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        padding: 10px;
        min-width: 200px;
    }

    .dropdown-item {
        padding: 10px 15px;
        border-radius: 8px;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .dropdown-item:hover {
        background: var(--admin-light);
        transform: translateX(5px);
    }

    .dropdown-item i {
        width: 20px;
        color: var(--admin-primary);
    }

    /* Alerts */
    .alert {
        border-radius: 12px;
        padding: 15px 20px;
        border: none;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
        margin-bottom: 20px;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .alert-success {
        background: #d4edda;
        color: #155724;
        border-left: 5px solid var(--admin-success);
    }

    .alert-danger {
        background: #f8d7da;
        color: #721c24;
        border-left: 5px solid var(--admin-danger);
    }

    /* Responsive Breakpoints */
    @media (max-width: 768px) {
        .admin-sidebar {
            transform: translateX(-100%);
            width: 85%;
            max-width: 300px;
        }

        .admin-sidebar.active {
            transform: translateX(0);
        }

        .admin-main {
            margin-left: 0;
            width: 100%;
            padding: 15px;
        }

        .admin-main.sidebar-collapsed {
            margin-left: 0;
            width: 100%;
        }

        .admin-top-nav {
            padding: 12px 15px;
            min-height: var(--mobile-header-height);
        }

        .admin-top-nav .page-title {
            font-size: 1.2rem;
        }

        .user-info .dropdown span {
            display: none;
        }

        .user-info img {
            width: 40px;
            height: 40px;
        }

        .stat-card {
            padding: 15px;
        }

        .stat-card .icon {
            width: 50px;
            height: 50px;
            font-size: 1.5rem;
        }

        .admin-card {
            padding: 15px;
        }

        .admin-card .card-header {
            flex-direction: column;
            align-items: flex-start;
        }

        .btn-admin {
            width: 100%;
            justify-content: center;
        }
    }

    @media (min-width: 769px) and (max-width: 992px) {
        .admin-sidebar {
            width: 240px;
        }

        .admin-main {
            margin-left: 240px;
            width: calc(100% - 240px);
        }

        .admin-sidebar.collapsed {
            width: var(--sidebar-collapsed);
        }

        .admin-main.sidebar-collapsed {
            margin-left: var(--sidebar-collapsed);
            width: calc(100% - var(--sidebar-collapsed));
        }
    }

    @media (min-width: 993px) {
        .admin-sidebar:not(.collapsed) {
            width: var(--sidebar-width);
        }

        .admin-main:not(.sidebar-collapsed) {
            margin-left: var(--sidebar-width);
            width: calc(100% - var(--sidebar-width));
        }
    }

    /* Landscape Mode */
    @media (max-width: 768px) and (orientation: landscape) {
        .admin-sidebar {
            width: 70%;
        }

        .admin-sidebar .sidebar-header {
            padding: 15px;
            min-height: 80px;
        }

        .admin-sidebar .nav-link {
            padding: 10px 20px;
        }
    }

    /* Touch Optimizations */
    @media (hover: none) and (pointer: coarse) {

        .btn-admin:hover,
        .stat-card:hover,
        .admin-card:hover {
            transform: none;
        }

        .btn-admin:active,
        .nav-link:active {
            transform: scale(0.98);
        }

        .dropdown-item {
            padding: 12px 15px;
        }
    }

    /* Loading States */
    .loading {
        position: relative;
        pointer-events: none;
        opacity: 0.7;
    }

    .loading::after {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(255, 255, 255, 0.3);
        backdrop-filter: blur(3px);
    }

    /* Animations */
    @keyframes slideIn {
        from {
            transform: translateX(-100%);
            opacity: 0;
        }

        to {
            transform: translateX(0);
            opacity: 1;
        }
    }

    .admin-sidebar.active {
        animation: slideIn 0.3s ease forwards;
    }

    /* Scrollbar Styling */
    .admin-sidebar::-webkit-scrollbar {
        width: 5px;
    }

    .admin-sidebar::-webkit-scrollbar-track {
        background: rgba(255, 255, 255, 0.1);
    }

    .admin-sidebar::-webkit-scrollbar-thumb {
        background: rgba(255, 255, 255, 0.3);
        border-radius: 5px;
    }

    .admin-sidebar::-webkit-scrollbar-thumb:hover {
        background: rgba(255, 255, 255, 0.5);
    }

    /* Content Area */
    .admin-content {
        min-height: calc(100vh - 150px);
    }

    /* Utility Classes */
    .text-truncate-2 {
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    .cursor-pointer {
        cursor: pointer;
    }

    /* Backdrop for mobile */
    .sidebar-backdrop {
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(0, 0, 0, 0.5);
        z-index: 1040;
        backdrop-filter: blur(3px);
    }

    .sidebar-backdrop.active {
        display: block;
    }

    /* Print Styles */
    @media print {

        .admin-sidebar,
        .admin-top-nav,
        .btn-admin,
        .menu-toggle {
            display: none !important;
        }

        .admin-main {
            margin-left: 0 !important;
            width: 100% !important;
            padding: 0 !important;
        }
    }
    </style>
</head>

<body>
    <!-- Sidebar Backdrop for Mobile -->
    <div class="sidebar-backdrop" onclick="toggleSidebar()"></div>

    <!-- Sidebar -->
    <div class="admin-sidebar" id="adminSidebar">
        <div class="sidebar-header">
            <h3><i class="fas fa-palm-tree me-2"></i><?php echo SITE_NAME; ?></h3>
            <p>Admin Panel</p>
        </div>
        <ul class="nav-menu">
            <li class="nav-item">
                <a href="dashboard.php"
                    class="nav-link <?php echo basename($_SERVER['PHP_SELF'])=='dashboard.php'?'active':''; ?>">
                    <i class="fas fa-tachometer-alt"></i>
                    <span>Dashboard</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="tours.php"
                    class="nav-link <?php echo in_array(basename($_SERVER['PHP_SELF']), ['tours.php','add-tour.php','edit-tour.php','view-tour.php'])?'active':''; ?>">
                    <i class="fas fa-map-marked-alt"></i>
                    <span>Tours</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="add-tour.php"
                    class="nav-link <?php echo basename($_SERVER['PHP_SELF'])=='add-tour.php'?'active':''; ?>">
                    <i class="fas fa-plus-circle"></i>
                    <span>Add New Tour</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="bookings.php"
                    class="nav-link <?php echo basename($_SERVER['PHP_SELF'])=='bookings.php'?'active':''; ?>">
                    <i class="fas fa-calendar-check"></i>
                    <span>Bookings</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="users.php"
                    class="nav-link <?php echo basename($_SERVER['PHP_SELF'])=='users.php'?'active':''; ?>">
                    <i class="fas fa-users"></i>
                    <span>Users</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="messages.php"
                    class="nav-link <?php echo basename($_SERVER['PHP_SELF'])=='messages.php'?'active':''; ?>">
                    <i class="fas fa-envelope"></i>
                    <span>Messages</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="newsletter.php"
                    class="nav-link <?php echo basename($_SERVER['PHP_SELF'])=='newsletter.php'?'active':''; ?>">
                    <i class="fas fa-newspaper"></i>
                    <span>Newsletter</span>
                </a>
            </li>
            <li class="nav-item" style="margin-top:20px;">
                <a href="../logout.php" class="nav-link" onclick="return confirm('Are you sure you want to logout?')">
                    <i class="fas fa-sign-out-alt"></i>
                    <span>Logout</span>
                </a>
            </li>
        </ul>
    </div>

    <!-- Main Content -->
    <div class="admin-main" id="adminMain">
        <!-- Top Navigation -->
        <div class="admin-top-nav">
            <div class="d-flex align-items-center">
                <button class="menu-toggle d-flex d-md-none me-2" onclick="toggleSidebar()">
                    <i class="fas fa-bars"></i>
                </button>
                <button class="menu-toggle d-none d-md-flex me-2" onclick="toggleSidebarCollapse()">
                    <i class="fas fa-chevron-left" id="collapseIcon"></i>
                </button>
                <h4 class="page-title"><?php echo $page_title; ?></h4>
            </div>
            <div class="user-info">
                <div class="dropdown">
                    <button class="btn dropdown-toggle d-flex align-items-center" type="button"
                        data-bs-toggle="dropdown" aria-expanded="false">
                        <img src="https://ui-avatars.com/api/?name=<?php echo urlencode($_SESSION['admin_name'] ?? 'Admin'); ?>&background=2c3e50&color=fff&size=40"
                            alt="Admin" onerror="this.src='assets/images/default-avatar.png'">
                        <span class="ms-2 d-none d-md-inline"><?php echo $_SESSION['admin_name'] ?? 'Admin'; ?></span>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li>
                            <a class="dropdown-item" href="profile.php">
                                <i class="fas fa-user me-2"></i>Profile
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item" href="settings.php">
                                <i class="fas fa-cog me-2"></i>Settings
                            </a>
                        </li>
                        <li>
                            <hr class="dropdown-divider">
                        </li>
                        <li>
                            <a class="dropdown-item text-danger" href="../logout.php">
                                <i class="fas fa-sign-out-alt me-2"></i>Logout
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Content Area -->
        <div class="admin-content">
            <!-- Alert Messages -->
            <?php if (isset($_SESSION['success'])): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle me-2"></i>
                <?php 
                echo $_SESSION['success']; 
                unset($_SESSION['success']); 
                ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
            <?php endif; ?>

            <?php if (isset($_SESSION['error'])): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="fas fa-exclamation-circle me-2"></i>
                <?php 
                echo $_SESSION['error']; 
                unset($_SESSION['error']); 
                ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
            <?php endif; ?>

            <?php if (isset($_SESSION['warning'])): ?>
            <div class="alert alert-warning alert-dismissible fade show" role="alert">
                <i class="fas fa-exclamation-triangle me-2"></i>
                <?php 
                echo $_SESSION['warning']; 
                unset($_SESSION['warning']); 
                ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
            <?php endif; ?>

            <?php if (isset($_SESSION['info'])): ?>
            <div class="alert alert-info alert-dismissible fade show" role="alert">
                <i class="fas fa-info-circle me-2"></i>
                <?php 
                echo $_SESSION['info']; 
                unset($_SESSION['info']); 
                ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
            <?php endif; ?>