<?php
require_once 'auth.php';
$page_title = 'Newsletter Subscribers';
include 'header.php';

// Check if newsletter table exists
if (!tableExists('newsletter')) {
    // Create newsletter table if it doesn't exist
    $create_table = "CREATE TABLE IF NOT EXISTS newsletter (
        id INT AUTO_INCREMENT PRIMARY KEY,
        email VARCHAR(255) NOT NULL UNIQUE,
        status ENUM('active', 'inactive') DEFAULT 'active',
        subscribed_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        INDEX (email)
    )";
    executeQuery($create_table);
}

// Handle delete
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    
    $check = fetchOne("SELECT id FROM newsletter WHERE id = $id");
    if ($check) {
        if (executeQuery("DELETE FROM newsletter WHERE id = $id")) {
            $_SESSION['success'] = "Subscriber removed successfully";
        } else {
            $_SESSION['error'] = "Failed to remove subscriber";
        }
    } else {
        $_SESSION['error'] = "Subscriber not found";
    }
    header("Location: newsletter.php");
    exit();
}

// Handle status toggle - check if status column exists
$has_status_column = false;
$columns = $conn->query("SHOW COLUMNS FROM newsletter LIKE 'status'");
if ($columns && $columns->num_rows > 0) {
    $has_status_column = true;
}

if (isset($_GET['toggle_status']) && $has_status_column) {
    $id = (int)$_GET['toggle_status'];
    $current = fetchOne("SELECT status FROM newsletter WHERE id = $id");
    if ($current) {
        $new_status = ($current['status'] ?? 'active') == 'active' ? 'inactive' : 'active';
        executeQuery("UPDATE newsletter SET status = '$new_status' WHERE id = $id");
        $_SESSION['success'] = "Subscriber status updated";
    }
    header("Location: newsletter.php");
    exit();
}

// Handle export
if (isset($_GET['export']) && $_GET['export'] == 'csv') {
    $subs_result = executeQuery("SELECT * FROM newsletter ORDER BY subscribed_at DESC");
    
    if ($subs_result) {
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="newsletter_subscribers_' . date('Y-m-d') . '.csv"');
        
        $output = fopen('php://output', 'w');
        fputcsv($output, ['ID', 'Email', 'Status', 'Subscribed Date']);
        
        while ($row = $subs_result->fetch_assoc()) {
            fputcsv($output, [
                $row['id'],
                $row['email'],
                $row['status'] ?? 'active',
                date('Y-m-d H:i:s', strtotime($row['subscribed_at']))
            ]);
        }
        fclose($output);
        exit();
    }
}

// Get subscribers
$subs_query = "SELECT * FROM newsletter ORDER BY subscribed_at DESC";
$subs_result = executeQuery($subs_query);

if ($subs_result === false) {
    $subscribers = [];
    $error_message = "Error loading subscribers: " . $conn->error;
} else {
    $subscribers = [];
    while ($row = $subs_result->fetch_assoc()) {
        $subscribers[] = $row;
    }
}

// Get statistics
$stats_query = "SELECT 
    COUNT(*) as total";
    
if ($has_status_column) {
    $stats_query .= ",
    SUM(CASE WHEN status = 'active' OR status IS NULL THEN 1 ELSE 0 END) as active,
    SUM(CASE WHEN status = 'inactive' THEN 1 ELSE 0 END) as inactive";
}

$stats_result = executeQuery($stats_query);
if ($stats_result && $stats_result->num_rows > 0) {
    $stats = $stats_result->fetch_assoc();
} else {
    $stats = ['total' => 0];
    if ($has_status_column) {
        $stats['active'] = 0;
        $stats['inactive'] = 0;
    }
}
?>

<style>
/* Your existing styles remain the same */
</style>

<!-- Page Header -->
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
    <div>
        <h4 class="mb-1"><i class="fas fa-newspaper me-2" style="color: #10b981;"></i>Newsletter Subscribers</h4>
        <p class="text-muted mb-0">Manage your email newsletter subscribers.</p>
    </div>

    <div class="search-export-wrapper">
        <a href="?export=csv" class="export-btn" title="Export to CSV">
            <i class="fas fa-file-csv"></i>
            <span class="d-none d-sm-inline">Export CSV</span>
        </a>
    </div>
</div>

<!-- Statistics Cards -->
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon" style="background: linear-gradient(135deg, #10b981 0%, #059669 100%);">
            <i class="fas fa-users"></i>
        </div>
        <div class="stat-content">
            <h3><?php echo number_format($stats['total']); ?></h3>
            <p>Total Subscribers</p>
        </div>
    </div>

    <?php if ($has_status_column): ?>
    <div class="stat-card">
        <div class="stat-icon" style="background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);">
            <i class="fas fa-user-check"></i>
        </div>
        <div class="stat-content">
            <h3><?php echo number_format($stats['active']); ?></h3>
            <p>Active</p>
        </div>
    </div>
    <?php endif; ?>
</div>

<!-- Display any error message -->
<?php if (isset($error_message)): ?>
<div class="alert alert-danger alert-dismissible fade show" role="alert">
    <i class="fas fa-exclamation-circle me-2"></i><?php echo $error_message; ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
<?php endif; ?>

<!-- Session Messages -->
<?php if (isset($_SESSION['success'])): ?>
<div class="alert alert-success alert-dismissible fade show" role="alert">
    <i class="fas fa-check-circle me-2"></i><?php echo $_SESSION['success']; unset($_SESSION['success']); ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
<?php endif; ?>

<!-- Main Card -->
<div class="admin-card">
    <div class="card-header d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
        <h5 class="mb-0">
            <i class="fas fa-list me-2"></i>Subscriber List
            <span class="badge bg-secondary ms-2"><?php echo count($subscribers); ?> total</span>
        </h5>

        <?php if ($has_status_column): ?>
        <div class="btn-group btn-group-sm" role="group">
            <a href="?status=active" class="btn btn-outline-success">Active</a>
            <a href="?status=inactive" class="btn btn-outline-secondary">Inactive</a>
            <a href="?" class="btn btn-outline-primary">All</a>
        </div>
        <?php endif; ?>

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
        <?php if (empty($subscribers)): ?>
        <div class="empty-state">
            <i class="fas fa-newspaper fa-3x mb-3"></i>
            <h5>No Subscribers Found</h5>
            <p class="text-muted">Your newsletter subscriber list is empty. They will appear here when people sign up.
            </p>
        </div>
        <?php else: ?>

        <!-- Desktop Table View -->
        <div class="table-responsive d-none d-md-block" id="tableView">
            <table class="admin-table" id="subsTable">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Email</th>
                        <?php if ($has_status_column): ?><th>Status</th><?php endif; ?>
                        <th>Subscribed On</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($subscribers as $s): ?>
                    <tr>
                        <td><span class="fw-semibold">#<?php echo $s['id']; ?></span></td>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <div
                                    style="width: 32px; height: 32px; background: #10b981; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-size: 0.9rem;">
                                    <?php echo strtoupper(substr($s['email'], 0, 1)); ?>
                                </div>
                                <span><?php echo htmlspecialchars($s['email']); ?></span>
                            </div>
                        </td>

                        <?php if ($has_status_column): ?>
                        <td>
                            <span
                                class="badge bg-<?php echo ($s['status'] ?? 'active') == 'active' ? 'success' : 'secondary'; ?>">
                                <?php echo ucfirst($s['status'] ?? 'active'); ?>
                            </span>
                        </td>
                        <?php endif; ?>

                        <td>
                            <div><?php echo date('M d, Y', strtotime($s['subscribed_at'])); ?></div>
                            <small
                                class="text-muted"><?php echo date('h:i A', strtotime($s['subscribed_at'])); ?></small>
                        </td>
                        <td>
                            <div class="btn-group" role="group">
                                <?php if ($has_status_column): ?>
                                <a href="?toggle_status=<?php echo $s['id']; ?>"
                                    class="btn btn-sm btn-<?php echo ($s['status'] ?? 'active') == 'active' ? 'warning' : 'success'; ?>"
                                    title="<?php echo ($s['status'] ?? 'active') == 'active' ? 'Deactivate' : 'Activate'; ?>"
                                    data-bs-toggle="tooltip">
                                    <i
                                        class="fas fa-<?php echo ($s['status'] ?? 'active') == 'active' ? 'ban' : 'check-circle'; ?>"></i>
                                </a>
                                <?php endif; ?>
                                <a href="?delete=<?php echo $s['id']; ?>" class="btn btn-sm btn-danger" title="Delete"
                                    data-bs-toggle="tooltip" onclick="return confirm('Remove this subscriber?')">
                                    <i class="fas fa-trash"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <!-- Mobile Card View -->
        <div class="d-block d-md-none p-3" id="cardView">
            <?php foreach($subscribers as $s): ?>
            <div class="subscriber-mobile-card">
                <div class="d-flex align-items-center gap-2 mb-2">
                    <div class="subscriber-mobile-avatar">
                        <?php echo strtoupper(substr($s['email'], 0, 1)); ?>
                    </div>
                    <div class="subscriber-mobile-info">
                        <div class="subscriber-mobile-email">
                            <?php echo htmlspecialchars($s['email']); ?>
                        </div>
                        <div class="subscriber-mobile-meta">
                            <?php if ($has_status_column): ?>
                            <span class="status-badge-mobile <?php echo $s['status'] ?? 'active'; ?>">
                                <?php echo ucfirst($s['status'] ?? 'active'); ?>
                            </span>
                            <?php endif; ?>
                            <span class="subscriber-mobile-date">
                                <i class="far fa-calendar-alt me-1"></i>
                                <?php echo date('M d, Y', strtotime($s['subscribed_at'])); ?>
                            </span>
                        </div>
                    </div>
                </div>

                <div class="subscriber-mobile-footer">
                    <div class="subscriber-mobile-id">
                        ID: #<?php echo $s['id']; ?>
                    </div>

                    <div class="subscriber-mobile-actions">
                        <?php if ($has_status_column): ?>
                        <a href="?toggle_status=<?php echo $s['id']; ?>"
                            class="btn btn-sm btn-<?php echo ($s['status'] ?? 'active') == 'active' ? 'warning' : 'success'; ?>"
                            title="<?php echo ($s['status'] ?? 'active') == 'active' ? 'Deactivate' : 'Activate'; ?>">
                            <i
                                class="fas fa-<?php echo ($s['status'] ?? 'active') == 'active' ? 'ban' : 'check-circle'; ?>"></i>
                        </a>
                        <?php endif; ?>
                        <a href="?delete=<?php echo $s['id']; ?>" class="btn btn-sm btn-danger" title="Delete"
                            onclick="return confirm('Remove this subscriber?')">
                            <i class="fas fa-trash"></i>
                        </a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </div>
</div>

<script>
$(document).ready(function() {
    <?php if (!empty($subscribers)): ?>
    // Initialize DataTable only if there are subscribers
    var table = $('#subsTable').DataTable({
        order: [
            [0, 'desc']
        ],
        pageLength: 25,
        responsive: false,
        searching: true,
        language: {
            emptyTable: "No subscribers found",
            zeroRecords: "No matching subscribers found"
        }
    });
    <?php endif; ?>

    // Initialize tooltips
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    tooltipTriggerList.map(function(tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });

    // Handle responsive view
    handleResponsive();
});

// Toggle between table and card view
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

    // Save preference to localStorage
    localStorage.setItem('newsletterViewPreference', view);
}

// Handle responsive behavior
function handleResponsive() {
    var savedView = localStorage.getItem('newsletterViewPreference');

    if ($(window).width() < 768) {
        if (savedView === 'table') {
            toggleView('table');
        } else {
            toggleView('card');
        }
    } else {
        if (savedView === 'card') {
            toggleView('card');
        } else {
            toggleView('table');
        }
    }
}

// Auto-dismiss alerts after 5 seconds
setTimeout(function() {
    $('.alert').fadeOut('slow');
}, 5000);
</script>

<?php include 'footer.php'; ?>