<?php
require_once 'auth.php';
$page_title = 'Users Management';
include 'header.php';

// Handle user deletion
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    if ($id != $_SESSION['user_id']) { // cannot delete yourself
        // First check if user exists
        $check = fetchOne("SELECT id FROM users WHERE id = $id AND role = 'user'");
        if ($check) {
            // Delete user's bookings first (if table exists)
            if (tableExists('bookings')) {
                executeQuery("DELETE FROM bookings WHERE user_id = $id");
            }
            // Delete the user
            if (executeQuery("DELETE FROM users WHERE id = $id AND role = 'user'")) {
                $_SESSION['success'] = "User deleted successfully";
            } else {
                $_SESSION['error'] = "Failed to delete user";
            }
        } else {
            $_SESSION['error'] = "User not found";
        }
    } else {
        $_SESSION['error'] = "You cannot delete your own account";
    }
    header("Location: users.php");
    exit();
}

// Check if status column exists in users table
$status_column_exists = false;
$check_status_column = $conn->query("SHOW COLUMNS FROM users LIKE 'status'");
if ($check_status_column && $check_status_column->num_rows > 0) {
    $status_column_exists = true;
}

// Toggle user status (active/inactive) - only if status column exists
if (isset($_GET['toggle_status']) && $status_column_exists) {
    $id = (int)$_GET['toggle_status'];
    
    $current = fetchOne("SELECT status FROM users WHERE id = $id");
    if ($current) {
        $new_status = ($current['status'] ?? 'active') == 'active' ? 'inactive' : 'active';
        executeQuery("UPDATE users SET status = '$new_status' WHERE id = $id");
        $_SESSION['success'] = "User status updated";
    }
    header("Location: users.php");
    exit();
}

// Get users with error handling
$users_query = "SELECT * FROM users WHERE role='user' ORDER BY created_at DESC";
$users_result = executeQuery($users_query);

// Check if query was successful
if ($users_result === false) {
    $users = []; // Empty array for fallback
    $users_count = 0;
    $error_message = "Error loading users: " . $conn->error;
} else {
    $users = [];
    while ($row = $users_result->fetch_assoc()) {
        $users[] = $row;
    }
    $users_count = count($users);
}

// Get statistics with error handling - FIXED: removed status column dependency
$stats_query = "SELECT 
    COUNT(*) as total,
    COUNT(DISTINCT country) as countries
FROM users WHERE role='user'";

$stats_result = executeQuery($stats_query);
if ($stats_result && $stats_result->num_rows > 0) {
    $stats = $stats_result->fetch_assoc();
    // Add default values for active/inactive since column may not exist
    $stats['active'] = $stats['total'];
    $stats['inactive'] = 0;
} else {
    $stats = ['total' => 0, 'active' => 0, 'inactive' => 0, 'countries' => 0];
}

// Get recent activity with error handling - FIXED: removed status reference
$recent_query = "SELECT 
    COUNT(*) as new_users,
    COUNT(DISTINCT DATE(created_at)) as active_days
FROM users 
WHERE role='user' AND created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY)";

$recent_result = executeQuery($recent_query);
if ($recent_result && $recent_result->num_rows > 0) {
    $recent_activity = $recent_result->fetch_assoc();
} else {
    $recent_activity = ['new_users' => 0, 'active_days' => 0];
}

// Safe number formatting function
function safeNumberFormat($num, $decimals = 0) {
    return number_format((float)($num ?? 0), $decimals);
}
?>

<style>
:root {
    --primary-color: #667eea;
    --secondary-color: #764ba2;
    --success-color: #10b981;
    --danger-color: #ef4444;
    --warning-color: #f59e0b;
    --info-color: #3b82f6;
    --dark-color: #1f2937;
    --light-color: #f3f4f6;
    --border-color: #e5e7eb;
}

/* Stats Grid */
.stats-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
    gap: 20px;
    margin-bottom: 25px;
}

.stat-card {
    background: white;
    padding: 20px;
    border-radius: 12px;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
    display: flex;
    align-items: center;
    gap: 15px;
    transition: all 0.3s ease;
    border: 1px solid var(--border-color);
}

.stat-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
}

.stat-icon {
    width: 48px;
    height: 48px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.5rem;
    color: white;
    flex-shrink: 0;
}

.stat-content h3 {
    margin: 0;
    font-size: 1.5rem;
    font-weight: 700;
    color: var(--dark-color);
}

.stat-content p {
    margin: 0;
    font-size: 0.85rem;
    color: #6b7280;
}

/* Admin Card */
.admin-card {
    background: white;
    border-radius: 12px;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
    overflow: hidden;
    border: 1px solid var(--border-color);
}

.card-header {
    padding: 20px;
    background: white;
    border-bottom: 1px solid var(--border-color);
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 15px;
}

.card-header h5 {
    margin: 0;
    font-weight: 600;
    color: var(--dark-color);
    display: flex;
    align-items: center;
    gap: 8px;
}

/* Table Styles */
.table-responsive {
    width: 100%;
    overflow-x: auto;
    -webkit-overflow-scrolling: touch;
}

.admin-table {
    width: 100%;
    border-collapse: collapse;
    min-width: 800px;
}

.admin-table th {
    background: var(--light-color);
    padding: 15px;
    font-weight: 600;
    color: var(--dark-color);
    font-size: 0.9rem;
    text-align: left;
    border-bottom: 2px solid var(--border-color);
}

.admin-table td {
    padding: 15px;
    vertical-align: middle;
    font-size: 0.9rem;
    border-bottom: 1px solid var(--border-color);
}

.admin-table tr:hover td {
    background: var(--light-color);
}

/* Status Badge */
.status-badge {
    display: inline-block;
    padding: 0.25rem 0.75rem;
    border-radius: 20px;
    font-size: 0.75rem;
    font-weight: 600;
}

.status-badge.active {
    background: #d1fae5;
    color: #065f46;
}

.status-badge.inactive {
    background: #fee2e2;
    color: #991b1b;
}

.status-badge.default {
    background: #e5e7eb;
    color: #4b5563;
}

/* Buttons */
.btn-group {
    display: flex;
    gap: 5px;
    flex-wrap: wrap;
}

.btn-sm {
    padding: 0.4rem 0.8rem;
    font-size: 0.85rem;
    border-radius: 6px;
    border: none;
    cursor: pointer;
    transition: all 0.2s;
    display: inline-flex;
    align-items: center;
    gap: 5px;
    text-decoration: none;
}

.btn-success {
    background: var(--success-color);
    color: white;
}

.btn-success:hover {
    background: #059669;
    transform: translateY(-1px);
}

.btn-info {
    background: var(--info-color);
    color: white;
}

.btn-info:hover {
    background: #2563eb;
    transform: translateY(-1px);
}

.btn-warning {
    background: var(--warning-color);
    color: white;
}

.btn-warning:hover {
    background: #d97706;
    transform: translateY(-1px);
}

.btn-danger {
    background: var(--danger-color);
    color: white;
}

.btn-danger:hover {
    background: #dc2626;
    transform: translateY(-1px);
}

/* Export Dropdown */
.export-dropdown {
    position: relative;
    display: inline-block;
}

.export-btn {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.6rem 1.2rem;
    background: var(--success-color);
    color: white;
    border-radius: 8px;
    text-decoration: none;
    font-size: 0.95rem;
    border: none;
    cursor: pointer;
    transition: all 0.3s ease;
}

.export-btn:hover {
    background: #059669;
    transform: translateY(-2px);
}

.export-dropdown-content {
    display: none;
    position: absolute;
    right: 0;
    background: white;
    min-width: 200px;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    border-radius: 8px;
    z-index: 1;
    border: 1px solid var(--border-color);
}

.export-dropdown:hover .export-dropdown-content {
    display: block;
}

.export-dropdown-content a {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.75rem 1rem;
    text-decoration: none;
    color: var(--dark-color);
    transition: background 0.2s;
}

.export-dropdown-content a:hover {
    background: var(--light-color);
}

/* Mobile Card View */
.user-mobile-card {
    background: white;
    border-radius: 12px;
    padding: 1rem;
    margin-bottom: 1rem;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    border: 1px solid var(--border-color);
}

.user-mobile-header {
    display: flex;
    align-items: center;
    gap: 1rem;
    margin-bottom: 1rem;
}

.user-mobile-avatar {
    width: 50px;
    height: 50px;
    border-radius: 50%;
    background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
    color: white;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 600;
    font-size: 1.2rem;
    flex-shrink: 0;
}

.user-mobile-info {
    flex: 1;
}

.user-mobile-name {
    font-weight: 600;
    font-size: 1.1rem;
    margin-bottom: 0.25rem;
}

.user-mobile-username {
    font-size: 0.85rem;
    color: #6b7280;
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.user-mobile-status {
    display: inline-block;
    width: 8px;
    height: 8px;
    border-radius: 50%;
}

.status-active-dot {
    background: var(--success-color);
}

.status-inactive-dot {
    background: var(--danger-color);
}

.status-default-dot {
    background: #9ca3af;
}

.user-mobile-details {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 0.75rem;
    margin-bottom: 1rem;
    padding: 0.75rem;
    background: var(--light-color);
    border-radius: 8px;
}

.user-mobile-detail-item {
    display: flex;
    flex-direction: column;
}

.user-mobile-detail-label {
    font-size: 0.7rem;
    color: #6b7280;
    margin-bottom: 0.25rem;
    text-transform: uppercase;
}

.user-mobile-detail-value {
    font-size: 0.9rem;
    font-weight: 500;
    color: var(--dark-color);
    word-break: break-word;
}

.user-mobile-footer {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding-top: 0.75rem;
    border-top: 1px solid var(--border-color);
}

.user-mobile-date {
    font-size: 0.8rem;
    color: #6b7280;
}

.user-mobile-actions {
    display: flex;
    gap: 0.5rem;
}

/* Empty State */
.empty-state {
    text-align: center;
    padding: 3rem 1rem;
    color: #6b7280;
}

.empty-state i {
    font-size: 3rem;
    margin-bottom: 1rem;
    opacity: 0.5;
}

/* Alerts */
.alert {
    padding: 1rem;
    border-radius: 8px;
    margin-bottom: 1rem;
    display: flex;
    align-items: center;
    gap: 10px;
}

.alert-success {
    background: #d4edda;
    color: #155724;
    border: 1px solid #c3e6cb;
}

.alert-danger {
    background: #f8d7da;
    color: #721c24;
    border: 1px solid #f5c6cb;
}

.alert-dismissible {
    position: relative;
    padding-right: 3rem;
}

.btn-close {
    position: absolute;
    top: 50%;
    right: 1rem;
    transform: translateY(-50%);
    background: transparent;
    border: none;
    font-size: 1rem;
    cursor: pointer;
    opacity: 0.5;
}

/* Responsive */
@media (max-width: 768px) {
    .stats-grid {
        grid-template-columns: repeat(2, 1fr);
        gap: 10px;
    }

    .stat-card {
        padding: 15px;
    }

    .stat-icon {
        width: 40px;
        height: 40px;
        font-size: 1.2rem;
    }

    .stat-content h3 {
        font-size: 1.2rem;
    }

    .card-header {
        flex-direction: column;
        align-items: flex-start;
    }

    .btn-group-sm {
        width: 100%;
    }

    .btn-group-sm .btn {
        flex: 1;
    }

    .user-mobile-details {
        grid-template-columns: 1fr;
    }
}

@media (max-width: 480px) {
    .stats-grid {
        grid-template-columns: 1fr;
    }

    .user-mobile-footer {
        flex-direction: column;
        gap: 10px;
        align-items: flex-start;
    }

    .user-mobile-actions {
        width: 100%;
        justify-content: flex-end;
    }
}
</style>

<!-- Page Header -->
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
    <div>
        <h4 class="mb-1"><i class="fas fa-users me-2"></i>Users Management</h4>
        <p class="text-muted mb-0">Manage registered users, view profiles, and control user access.</p>
    </div>

    <div class="export-dropdown">
        <button class="export-btn">
            <i class="fas fa-download"></i>
            <span>Export Users</span>
            <i class="fas fa-chevron-down ms-1"></i>
        </button>
        <div class="export-dropdown-content">
            <a href="export-users.php?format=csv"><i class="fas fa-file-csv"></i> Export as CSV</a>
        </div>
    </div>
</div>

<!-- Display any error message -->
<?php if (isset($error_message)): ?>
<div class="alert alert-danger alert-dismissible fade show" role="alert">
    <i class="fas fa-exclamation-circle me-2"></i><?php echo $error_message; ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
<?php endif; ?>

<!-- Statistics Cards -->
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
            <i class="fas fa-users"></i>
        </div>
        <div class="stat-content">
            <h3><?php echo safeNumberFormat($stats['total']); ?></h3>
            <p>Total Users</p>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon" style="background: linear-gradient(135deg, #10b981 0%, #059669 100%);">
            <i class="fas fa-user-check"></i>
        </div>
        <div class="stat-content">
            <h3><?php echo safeNumberFormat($stats['active']); ?></h3>
            <p>Active Users</p>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon" style="background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);">
            <i class="fas fa-globe"></i>
        </div>
        <div class="stat-content">
            <h3><?php echo safeNumberFormat($stats['countries']); ?></h3>
            <p>Countries</p>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon" style="background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);">
            <i class="fas fa-chart-line"></i>
        </div>
        <div class="stat-content">
            <h3><?php echo safeNumberFormat($recent_activity['new_users']); ?></h3>
            <p>New (7 days)</p>
        </div>
    </div>
</div>

<!-- Session Messages -->
<?php if (isset($_SESSION['success'])): ?>
<div class="alert alert-success alert-dismissible fade show" role="alert">
    <i class="fas fa-check-circle me-2"></i><?php echo $_SESSION['success']; unset($_SESSION['success']); ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
<?php endif; ?>

<?php if (isset($_SESSION['error'])): ?>
<div class="alert alert-danger alert-dismissible fade show" role="alert">
    <i class="fas fa-exclamation-circle me-2"></i><?php echo $_SESSION['error']; unset($_SESSION['error']); ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
<?php endif; ?>

<!-- Main Card -->
<div class="admin-card">
    <div class="card-header">
        <h5>
            <i class="fas fa-list me-2"></i>Registered Users
            <span class="badge bg-secondary ms-2"><?php echo $users_count; ?> total</span>
        </h5>

        <div class="btn-group btn-group-sm" role="group">
            <button type="button" class="btn btn-outline-secondary active" id="tableViewBtn"
                onclick="toggleView('table')">
                <i class="fas fa-table"></i>
            </button>
            <button type="button" class="btn btn-outline-secondary" id="cardViewBtn" onclick="toggleView('card')">
                <i class="fas fa-th-large"></i>
            </button>
        </div>
    </div>

    <div class="card-body p-0">
        <?php if (empty($users)): ?>
        <div class="empty-state">
            <i class="fas fa-users-slash fa-3x mb-3"></i>
            <h5>No Users Found</h5>
            <p class="text-muted">No users have registered yet.</p>
        </div>
        <?php else: ?>

        <!-- Desktop Table View -->
        <div class="table-responsive d-none d-md-block" id="tableView">
            <table class="admin-table" id="usersTable">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>User</th>
                        <th>Contact</th>
                        <th>Location</th>
                        <th>Status</th>
                        <th>Registered</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($users as $u): ?>
                    <?php 
                        // Determine status display
                        $user_status = $u['status'] ?? 'active';
                        $status_class = $status_column_exists ? $user_status : 'default';
                        $status_text = $status_column_exists ? ucfirst($user_status) : 'Active';
                    ?>
                    <tr>
                        <td><span class="fw-semibold">#<?php echo $u['id']; ?></span></td>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <div class="user-avatar-placeholder"
                                    style="width: 40px; height: 40px; border-radius: 50%; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; display: flex; align-items: center; justify-content: center; font-weight: 600;">
                                    <?php echo strtoupper(substr($u['full_name'] ?? $u['username'], 0, 1)); ?>
                                </div>
                                <div>
                                    <div class="fw-semibold">
                                        <?php echo htmlspecialchars($u['full_name'] ?? $u['username']); ?></div>
                                    <small class="text-muted">@<?php echo htmlspecialchars($u['username']); ?></small>
                                </div>
                            </div>
                        </td>
                        <td>
                            <div><i
                                    class="far fa-envelope me-1 text-muted"></i><?php echo htmlspecialchars($u['email']); ?>
                            </div>
                            <?php if (!empty($u['phone'])): ?>
                            <small class="text-muted"><i
                                    class="fas fa-phone me-1"></i><?php echo htmlspecialchars($u['phone']); ?></small>
                            <?php endif; ?>
                        </td>
                        <td>
                            <i class="fas fa-map-marker-alt me-1 text-muted"></i>
                            <?php echo htmlspecialchars($u['country'] ?: 'N/A'); ?>
                        </td>
                        <td>
                            <span class="status-badge <?php echo $status_class; ?>">
                                <?php echo $status_text; ?>
                            </span>
                        </td>
                        <td>
                            <div><?php echo date('M d, Y', strtotime($u['created_at'])); ?></div>
                            <small class="text-muted"><?php echo date('h:i A', strtotime($u['created_at'])); ?></small>
                        </td>
                        <td>
                            <div class="btn-group" role="group">
                                <a href="view-user.php?id=<?php echo $u['id']; ?>" class="btn btn-sm btn-success"
                                    title="View Details" data-bs-toggle="tooltip">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="edit-user.php?id=<?php echo $u['id']; ?>"
                                    class="btn btn-sm btn-info text-white" title="Edit User" data-bs-toggle="tooltip">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <?php if ($status_column_exists): ?>
                                <a href="?toggle_status=<?php echo $u['id']; ?>" class="btn btn-sm btn-warning"
                                    title="<?php echo ($user_status == 'active') ? 'Deactivate' : 'Activate'; ?> User"
                                    data-bs-toggle="tooltip">
                                    <i
                                        class="fas fa-<?php echo ($user_status == 'active') ? 'ban' : 'check-circle'; ?>"></i>
                                </a>
                                <?php endif; ?>
                                <?php if ($u['id'] != $_SESSION['user_id']): ?>
                                <a href="?delete=<?php echo $u['id']; ?>" class="btn btn-sm btn-danger"
                                    title="Delete User" data-bs-toggle="tooltip"
                                    onclick="return confirm('Are you sure you want to delete this user? This will also delete all their bookings and cannot be undone.')">
                                    <i class="fas fa-trash"></i>
                                </a>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <!-- Mobile Card View -->
        <div class="d-block d-md-none p-3" id="cardView">
            <?php foreach($users as $u): ?>
            <?php 
                $user_status = $u['status'] ?? 'active';
                $status_dot_class = $status_column_exists ? 
                    ($user_status == 'active' ? 'status-active-dot' : 'status-inactive-dot') : 
                    'status-default-dot';
                $status_text = $status_column_exists ? ucfirst($user_status) : 'Active';
            ?>
            <div class="user-mobile-card">
                <div class="user-mobile-header">
                    <div class="user-mobile-avatar">
                        <?php echo strtoupper(substr($u['full_name'] ?? $u['username'], 0, 1)); ?>
                    </div>

                    <div class="user-mobile-info">
                        <div class="user-mobile-name"><?php echo htmlspecialchars($u['full_name'] ?? $u['username']); ?>
                        </div>
                        <div class="user-mobile-username">
                            <span class="user-mobile-status <?php echo $status_dot_class; ?>"></span>
                            @<?php echo htmlspecialchars($u['username']); ?> (<?php echo $status_text; ?>)
                        </div>
                    </div>
                </div>

                <div class="user-mobile-details">
                    <div class="user-mobile-detail-item">
                        <span class="user-mobile-detail-label">Email</span>
                        <span class="user-mobile-detail-value"><?php echo htmlspecialchars($u['email']); ?></span>
                    </div>
                    <div class="user-mobile-detail-item">
                        <span class="user-mobile-detail-label">Phone</span>
                        <span
                            class="user-mobile-detail-value"><?php echo htmlspecialchars($u['phone'] ?: 'N/A'); ?></span>
                    </div>
                    <div class="user-mobile-detail-item">
                        <span class="user-mobile-detail-label">Country</span>
                        <span
                            class="user-mobile-detail-value"><?php echo htmlspecialchars($u['country'] ?: 'N/A'); ?></span>
                    </div>
                    <div class="user-mobile-detail-item">
                        <span class="user-mobile-detail-label">User ID</span>
                        <span class="user-mobile-detail-value">#<?php echo $u['id']; ?></span>
                    </div>
                </div>

                <div class="user-mobile-footer">
                    <div class="user-mobile-date">
                        <i class="far fa-calendar-alt me-1"></i>
                        Joined: <?php echo date('M d, Y', strtotime($u['created_at'])); ?>
                    </div>

                    <div class="user-mobile-actions">
                        <a href="view-user.php?id=<?php echo $u['id']; ?>" class="btn btn-sm btn-success" title="View">
                            <i class="fas fa-eye"></i>
                        </a>
                        <a href="edit-user.php?id=<?php echo $u['id']; ?>" class="btn btn-sm btn-info text-white"
                            title="Edit">
                            <i class="fas fa-edit"></i>
                        </a>
                        <?php if ($u['id'] != $_SESSION['user_id']): ?>
                        <a href="?delete=<?php echo $u['id']; ?>" class="btn btn-sm btn-danger" title="Delete"
                            onclick="return confirm('Delete this user?')">
                            <i class="fas fa-trash"></i>
                        </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </div>
</div>

<!-- Scripts -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
$(document).ready(function() {
    <?php if (!empty($users)): ?>
    var table = $('#usersTable').DataTable({
        order: [
            [0, 'desc']
        ],
        pageLength: 25,
        language: {
            emptyTable: "No users available",
            zeroRecords: "No matching users found"
        }
    });
    <?php endif; ?>

    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    tooltipTriggerList.map(function(tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });

    handleResponsive();
    loadViewPreference();
});

function loadViewPreference() {
    var savedView = localStorage.getItem('usersViewPreference');
    if (savedView) {
        toggleView(savedView);
    }
}

function toggleView(view) {
    if (view === 'table') {
        $('#tableView').removeClass('d-none');
        $('#cardView').addClass('d-none');
        $('#tableViewBtn').addClass('active');
        $('#cardViewBtn').removeClass('active');
    } else {
        $('#tableView').addClass('d-none');
        $('#cardView').removeClass('d-none');
        $('#tableViewBtn').removeClass('active');
        $('#cardViewBtn').addClass('active');
    }
    localStorage.setItem('usersViewPreference', view);
}

function handleResponsive() {
    if ($(window).width() < 768) {
        if (!$('#cardViewBtn').hasClass('active')) {
            toggleView('card');
        }
    }
}

$(window).resize(function() {
    handleResponsive();
});

setTimeout(function() {
    $('.alert').fadeOut('slow');
}, 5000);
</script>

<?php include 'footer.php'; ?>