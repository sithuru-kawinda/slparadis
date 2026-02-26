<?php
require_once 'auth.php';
$page_title = 'Messages Management';
include 'header.php';

// Handle delete
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    
    // Check if message exists
    $check = fetchOne("SELECT id FROM contact_messages WHERE id = $id");
    if ($check) {
        if (executeQuery("DELETE FROM contact_messages WHERE id = $id")) {
            $_SESSION['success'] = "Message deleted successfully";
        } else {
            $_SESSION['error'] = "Failed to delete message";
        }
    } else {
        $_SESSION['error'] = "Message not found";
    }
    header("Location: messages.php");
    exit();
}

// Mark as read/unread - check if is_read column exists
$has_read_column = false;
$columns = $conn->query("SHOW COLUMNS FROM contact_messages LIKE 'is_read'");
if ($columns && $columns->num_rows > 0) {
    $has_read_column = true;
}

if (isset($_GET['mark_read']) && $has_read_column) {
    $id = (int)$_GET['mark_read'];
    executeQuery("UPDATE contact_messages SET is_read = 1 WHERE id = $id");
    $_SESSION['success'] = "Message marked as read";
    header("Location: messages.php");
    exit();
}

if (isset($_GET['mark_unread']) && $has_read_column) {
    $id = (int)$_GET['mark_unread'];
    executeQuery("UPDATE contact_messages SET is_read = 0 WHERE id = $id");
    $_SESSION['success'] = "Message marked as unread";
    header("Location: messages.php");
    exit();
}

// Mark all as read
if (isset($_GET['mark_all_read']) && $has_read_column) {
    executeQuery("UPDATE contact_messages SET is_read = 1 WHERE is_read = 0");
    $_SESSION['success'] = "All messages marked as read";
    header("Location: messages.php");
    exit();
}

// Get messages with error handling
$order_by = $has_read_column ? "CASE WHEN is_read = 0 THEN 0 ELSE 1 END, created_at DESC" : "created_at DESC";
$messages_query = "SELECT * FROM contact_messages ORDER BY $order_by";
$messages_result = executeQuery($messages_query);

if ($messages_result === false) {
    $messages = [];
    $error_message = "Error loading messages: " . $conn->error;
} else {
    $messages = [];
    while ($row = $messages_result->fetch_assoc()) {
        $messages[] = $row;
    }
}

// Get statistics with error handling
$stats_query = "SELECT 
    COUNT(*) as total";
    
if ($has_read_column) {
    $stats_query .= ",
    SUM(CASE WHEN is_read = 0 THEN 1 ELSE 0 END) as unread,
    SUM(CASE WHEN is_read = 1 THEN 1 ELSE 0 END) as read";
}

$stats_result = executeQuery($stats_query);
if ($stats_result && $stats_result->num_rows > 0) {
    $stats = $stats_result->fetch_assoc();
} else {
    $stats = ['total' => 0];
    if ($has_read_column) {
        $stats['unread'] = 0;
        $stats['read'] = 0;
    }
}

// Get messages by day for chart
$messages_by_day = executeQuery("SELECT 
    DATE(created_at) as date,
    COUNT(*) as count
FROM contact_messages 
WHERE created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY)
GROUP BY DATE(created_at)
ORDER BY date DESC");
?>

<style>
/* Your existing styles remain the same */
</style>

<!-- Page Header -->
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
    <div>
        <h4 class="mb-1"><i class="fas fa-envelope me-2"></i>Messages Management</h4>
        <p class="text-muted mb-0">View and manage contact form submissions from your website visitors.</p>
    </div>

    <?php if ($has_read_column): ?>
    <div class="actions-wrapper d-flex gap-2">
        <div class="filter-buttons">
            <a href="?filter=all" class="filter-btn <?php echo $filter == 'all' ? 'active' : ''; ?>">
                <i class="fas fa-envelope"></i>
                <span class="d-none d-sm-inline">All</span>
                <span class="badge bg-light text-dark ms-1"><?php echo $stats['total']; ?></span>
            </a>
            <a href="?filter=unread" class="filter-btn <?php echo $filter == 'unread' ? 'active' : ''; ?>">
                <i class="fas fa-envelope-open-text"></i>
                <span class="d-none d-sm-inline">Unread</span>
                <span class="badge bg-primary text-white ms-1"><?php echo $stats['unread'] ?? 0; ?></span>
            </a>
            <a href="?filter=read" class="filter-btn <?php echo $filter == 'read' ? 'active' : ''; ?>">
                <i class="fas fa-envelope-open"></i>
                <span class="d-none d-sm-inline">Read</span>
                <span class="badge bg-secondary text-white ms-1"><?php echo $stats['read'] ?? 0; ?></span>
            </a>
        </div>
    </div>
    <?php endif; ?>
</div>

<!-- Statistics Cards -->
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon" style="background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);">
            <i class="fas fa-envelope"></i>
        </div>
        <div class="stat-content">
            <h3><?php echo number_format($stats['total']); ?></h3>
            <p>Total Messages</p>
        </div>
    </div>

    <?php if ($has_read_column): ?>
    <div class="stat-card">
        <div class="stat-icon" style="background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);">
            <i class="fas fa-envelope-open-text"></i>
        </div>
        <div class="stat-content">
            <h3><?php echo number_format($stats['unread']); ?></h3>
            <p>Unread Messages</p>
        </div>
    </div>
    <?php endif; ?>

    <div class="stat-card">
        <div class="stat-icon" style="background: linear-gradient(135deg, #10b981 0%, #059669 100%);">
            <i class="fas fa-calendar-alt"></i>
        </div>
        <div class="stat-content">
            <h3><?php echo count($messages); ?></h3>
            <p>In Inbox</p>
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
            <i class="fas fa-list me-2"></i>Contact Messages
            <span class="badge bg-secondary ms-2"><?php echo count($messages); ?> total</span>
            <?php if ($has_read_column && ($stats['unread'] ?? 0) > 0): ?>
            <span class="badge bg-primary ms-2"><?php echo $stats['unread']; ?> unread</span>
            <?php endif; ?>
        </h5>

        <?php if ($has_read_column && ($stats['unread'] ?? 0) > 0): ?>
        <div class="bulk-actions">
            <a href="?mark_all_read=1" class="bulk-action-btn" onclick="return confirm('Mark all messages as read?')">
                <i class="fas fa-check-double"></i>
                <span class="d-none d-sm-inline">Mark All Read</span>
            </a>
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
        <?php if (empty($messages)): ?>
        <div class="empty-state">
            <i class="fas fa-inbox fa-3x mb-3"></i>
            <h5>No Messages Found</h5>
            <p class="text-muted">Your inbox is empty. Messages from your contact form will appear here.</p>
        </div>
        <?php else: ?>

        <!-- Desktop Table View -->
        <div class="table-responsive d-none d-md-block" id="tableView">
            <table class="admin-table" id="messagesTable">
                <thead>
                    <tr>
                        <th>ID</th>
                        <?php if ($has_read_column): ?><th>Status</th><?php endif; ?>
                        <th>Sender</th>
                        <th>Contact</th>
                        <th>Message</th>
                        <th>Received</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($messages as $m): ?>
                    <tr class="<?php echo ($has_read_column && !($m['is_read'] ?? 1)) ? 'unread-row' : ''; ?>">
                        <td><span class="fw-semibold">#<?php echo $m['id']; ?></span></td>

                        <?php if ($has_read_column): ?>
                        <td>
                            <span class="badge bg-<?php echo ($m['is_read'] ?? 1) ? 'secondary' : 'primary'; ?>">
                                <?php echo ($m['is_read'] ?? 1) ? 'Read' : 'Unread'; ?>
                            </span>
                        </td>
                        <?php endif; ?>

                        <td>
                            <div class="fw-semibold"><?php echo htmlspecialchars($m['name']); ?></div>
                            <small class="text-muted"><?php echo htmlspecialchars($m['country'] ?? 'N/A'); ?></small>
                        </td>
                        <td>
                            <div><i
                                    class="far fa-envelope me-1 text-muted"></i><?php echo htmlspecialchars($m['email']); ?>
                            </div>
                            <?php if (!empty($m['phone'])): ?>
                            <small class="text-muted"><i
                                    class="fas fa-phone me-1"></i><?php echo htmlspecialchars($m['phone']); ?></small>
                            <?php endif; ?>
                        </td>
                        <td>
                            <div class="message-preview">
                                <i class="fas fa-quote-left text-muted"></i>
                                <?php echo htmlspecialchars(substr($m['message'], 0, 60)); ?>...
                            </div>
                        </td>
                        <td>
                            <div><?php echo date('M d, Y', strtotime($m['created_at'])); ?></div>
                            <small class="text-muted"><?php echo date('h:i A', strtotime($m['created_at'])); ?></small>
                        </td>
                        <td>
                            <div class="btn-group" role="group">
                                <a href="view-message.php?id=<?php echo $m['id']; ?>" class="btn btn-sm btn-success"
                                    title="View Message" data-bs-toggle="tooltip">
                                    <i class="fas fa-eye"></i>
                                </a>

                                <?php if ($has_read_column): ?>
                                <?php if ($m['is_read'] ?? 1): ?>
                                <a href="?mark_unread=<?php echo $m['id']; ?>" class="btn btn-sm btn-warning"
                                    title="Mark as Unread" data-bs-toggle="tooltip">
                                    <i class="fas fa-envelope"></i>
                                </a>
                                <?php else: ?>
                                <a href="?mark_read=<?php echo $m['id']; ?>" class="btn btn-sm btn-info text-white"
                                    title="Mark as Read" data-bs-toggle="tooltip">
                                    <i class="fas fa-envelope-open"></i>
                                </a>
                                <?php endif; ?>
                                <?php endif; ?>

                                <a href="?delete=<?php echo $m['id']; ?>" class="btn btn-sm btn-danger"
                                    title="Delete Message" data-bs-toggle="tooltip"
                                    onclick="return confirm('Are you sure you want to delete this message?')">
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
            <?php foreach($messages as $m): ?>
            <div class="message-mobile-card <?php echo ($has_read_column && !($m['is_read'] ?? 1)) ? 'unread' : ''; ?>">
                <div class="message-mobile-header">
                    <div class="message-mobile-sender">
                        <div class="message-mobile-avatar">
                            <?php echo strtoupper(substr($m['name'], 0, 1)); ?>
                        </div>
                        <div class="message-mobile-sender-info">
                            <div class="message-mobile-name">
                                <?php echo htmlspecialchars($m['name']); ?>
                                <?php if ($has_read_column): ?>
                                <span
                                    class="message-mobile-badge <?php echo ($m['is_read'] ?? 1) ? 'badge-read' : 'badge-unread'; ?>">
                                    <?php echo ($m['is_read'] ?? 1) ? 'Read' : 'New'; ?>
                                </span>
                                <?php endif; ?>
                            </div>
                            <div class="message-mobile-email">
                                <?php echo htmlspecialchars($m['email']); ?>
                            </div>
                        </div>
                    </div>
                    <div class="message-mobile-time">
                        <?php echo date('M d, h:i A', strtotime($m['created_at'])); ?>
                    </div>
                </div>

                <div class="message-mobile-preview">
                    <?php echo htmlspecialchars(substr($m['message'], 0, 100)) . (strlen($m['message']) > 100 ? '...' : ''); ?>
                </div>

                <?php if (!empty($m['phone']) || !empty($m['country'])): ?>
                <div class="message-mobile-details">
                    <?php if (!empty($m['phone'])): ?>
                    <div class="message-mobile-detail-item">
                        <i class="fas fa-phone"></i>
                        <span><?php echo htmlspecialchars($m['phone']); ?></span>
                    </div>
                    <?php endif; ?>

                    <?php if (!empty($m['country'])): ?>
                    <div class="message-mobile-detail-item">
                        <i class="fas fa-map-marker-alt"></i>
                        <span><?php echo htmlspecialchars($m['country']); ?></span>
                    </div>
                    <?php endif; ?>
                </div>
                <?php endif; ?>

                <div class="message-mobile-footer">
                    <div class="message-mobile-id text-muted small">
                        #<?php echo $m['id']; ?>
                    </div>

                    <div class="message-mobile-actions">
                        <a href="view-message.php?id=<?php echo $m['id']; ?>" class="btn btn-sm btn-success"
                            title="View">
                            <i class="fas fa-eye"></i>
                        </a>

                        <?php if ($has_read_column): ?>
                        <?php if ($m['is_read'] ?? 1): ?>
                        <a href="?mark_unread=<?php echo $m['id']; ?>" class="btn btn-sm btn-warning"
                            title="Mark Unread">
                            <i class="fas fa-envelope"></i>
                        </a>
                        <?php else: ?>
                        <a href="?mark_read=<?php echo $m['id']; ?>" class="btn btn-sm btn-info text-white"
                            title="Mark Read">
                            <i class="fas fa-envelope-open"></i>
                        </a>
                        <?php endif; ?>
                        <?php endif; ?>

                        <a href="?delete=<?php echo $m['id']; ?>" class="btn btn-sm btn-danger" title="Delete"
                            onclick="return confirm('Delete this message?')">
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
    <?php if (!empty($messages)): ?>
    // Initialize DataTable only if there are messages
    var table = $('#messagesTable').DataTable({
        order: [
            [0, 'desc']
        ],
        pageLength: 25,
        responsive: false,
        searching: true,
        language: {
            emptyTable: "No messages available",
            zeroRecords: "No matching messages found"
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
    localStorage.setItem('messagesViewPreference', view);
}

// Handle responsive behavior
function handleResponsive() {
    var savedView = localStorage.getItem('messagesViewPreference');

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