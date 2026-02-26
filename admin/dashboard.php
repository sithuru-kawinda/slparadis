<?php
require_once 'auth.php';
$page_title = 'Dashboard';
include 'header.php';

// Fetch stats
$tours_count = $conn->query("SELECT COUNT(*) as c FROM tours")->fetch_assoc()['c'];
$bookings_count = $conn->query("SELECT COUNT(*) as c FROM bookings")->fetch_assoc()['c'];
$users_count = $conn->query("SELECT COUNT(*) as c FROM users WHERE role='user'")->fetch_assoc()['c'];
$messages_count = $conn->query("SELECT COUNT(*) as c FROM contact_messages")->fetch_assoc()['c'];

// Recent bookings
$recent_bookings = $conn->query("
    SELECT b.*, u.full_name, t.title 
    FROM bookings b 
    JOIN users u ON b.user_id = u.id 
    JOIN tours t ON b.tour_id = t.id 
    ORDER BY b.created_at DESC LIMIT 5
");
?>

<style>
/* Additional responsive styles */
@media (max-width: 576px) {
    .stat-card {
        margin-bottom: 1rem;
    }

    .admin-table {
        font-size: 0.85rem;
    }

    .admin-table th,
    .admin-table td {
        padding: 0.75rem 0.5rem;
    }

    .btn-admin {
        font-size: 0.9rem;
    }

    .btn-admin i {
        font-size: 1.5rem !important;
    }
}

@media (min-width: 577px) and (max-width: 768px) {
    .stat-card h3 {
        font-size: 1.5rem;
    }

    .stat-card p {
        font-size: 0.9rem;
    }
}

/* Ensure tables don't overflow on mobile */
.table-responsive {
    overflow-x: auto;
    -webkit-overflow-scrolling: touch;
}

/* Better spacing for quick actions */
.quick-actions-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(140px, 1fr));
    gap: 1rem;
}

@media (max-width: 480px) {
    .quick-actions-grid {
        grid-template-columns: repeat(2, 1fr);
        gap: 0.75rem;
    }
}

/* Card improvements */
.admin-card {
    height: 100%;
    display: flex;
    flex-direction: column;
}

.admin-card .card-body {
    flex: 1;
}

/* Status badges */
.badge-status {
    display: inline-block;
    padding: 0.35rem 0.65rem;
    font-size: 0.75rem;
    font-weight: 600;
    line-height: 1;
    text-align: center;
    white-space: nowrap;
    vertical-align: baseline;
    border-radius: 0.25rem;
}

.badge-pending {
    background-color: #fff3cd;
    color: #856404;
}

.badge-confirmed {
    background-color: #d4edda;
    color: #155724;
}

.badge-cancelled {
    background-color: #f8d7da;
    color: #721c24;
}

.badge-completed {
    background-color: #d1ecf1;
    color: #0c5460;
}

/* Welcome section */
.welcome-section {
    margin-bottom: 2rem;
    padding: 1.5rem;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border-radius: 1rem;
    color: white;
}

.welcome-section h1 {
    margin: 0;
    font-size: 1.8rem;
    font-weight: 600;
}

.welcome-section p {
    margin: 0.5rem 0 0;
    opacity: 0.9;
}

@media (max-width: 768px) {
    .welcome-section {
        padding: 1.25rem;
        border-radius: 0.75rem;
    }

    .welcome-section h1 {
        font-size: 1.5rem;
    }
}
</style>

<!-- Welcome Section -->
<div class="welcome-section">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center">
        <div>
            <h1><i class="fas fa-tachometer-alt me-2"></i>Dashboard</h1>
            <p>Welcome back, <?php echo htmlspecialchars($_SESSION['admin_name'] ?? 'Admin'); ?>! Here's what's
                happening with your tours today.</p>
        </div>
        <div class="mt-3 mt-md-0">
            <span class="badge bg-light text-dark p-3">
                <i class="fas fa-calendar-alt me-2"></i><?php echo date('l, F j, Y'); ?>
            </span>
        </div>
    </div>
</div>

<!-- Stats Cards -->
<div class="row g-3 g-md-4">
    <div class="col-6 col-md-3">
        <div class="stat-card h-100">
            <div class="icon" style="background:linear-gradient(135deg,#3498db,#2980b9)">
                <i class="fas fa-map-marked-alt"></i>
            </div>
            <div class="info text-center text-md-start">
                <h3 class="mb-1"><?php echo $tours_count; ?></h3>
                <p class="mb-0 text-muted">Total Tours</p>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card h-100">
            <div class="icon" style="background:linear-gradient(135deg,#27ae60,#229954)">
                <i class="fas fa-calendar-check"></i>
            </div>
            <div class="info text-center text-md-start">
                <h3 class="mb-1"><?php echo $bookings_count; ?></h3>
                <p class="mb-0 text-muted">Total Bookings</p>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card h-100">
            <div class="icon" style="background:linear-gradient(135deg,#f39c12,#e67e22)">
                <i class="fas fa-users"></i>
            </div>
            <div class="info text-center text-md-start">
                <h3 class="mb-1"><?php echo $users_count; ?></h3>
                <p class="mb-0 text-muted">Active Users</p>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card h-100">
            <div class="icon" style="background:linear-gradient(135deg,#e74c3c,#c0392b)">
                <i class="fas fa-envelope"></i>
            </div>
            <div class="info text-center text-md-start">
                <h3 class="mb-1"><?php echo $messages_count; ?></h3>
                <p class="mb-0 text-muted">Unread Messages</p>
            </div>
        </div>
    </div>
</div>

<!-- Main Content Row -->
<div class="row g-3 g-md-4 mt-2">
    <!-- Recent Bookings -->
    <div class="col-lg-7">
        <div class="admin-card">
            <div class="card-header d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-2">
                <h5 class="mb-0"><i class="fas fa-history me-2"></i>Recent Bookings</h5>
                <a href="bookings.php" class="btn btn-sm btn-primary">
                    <i class="fas fa-eye me-1"></i>View All
                </a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="admin-table mb-0">
                        <thead>
                            <tr>
                                <th>Tour</th>
                                <th>Customer</th>
                                <th>Date</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($recent_bookings->num_rows > 0): ?>
                            <?php while($b = $recent_bookings->fetch_assoc()): ?>
                            <tr>
                                <td>
                                    <span class="d-inline-block" title="<?php echo htmlspecialchars($b['title']); ?>">
                                        <?php echo strlen($b['title']) > 20 ? substr(htmlspecialchars($b['title']), 0, 20) . '…' : htmlspecialchars($b['title']); ?>
                                    </span>
                                </td>
                                <td><?php echo htmlspecialchars($b['full_name']); ?></td>
                                <td><?php echo date('M d, Y', strtotime($b['booking_date'])); ?></td>
                                <td>
                                    <span class="badge-status badge-<?php echo $b['status']; ?>">
                                        <?php echo ucfirst($b['status']); ?>
                                    </span>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                            <?php else: ?>
                            <tr>
                                <td colspan="4" class="text-center py-4 text-muted">
                                    <i class="fas fa-inbox fa-2x mb-2"></i><br>
                                    No recent bookings found
                                </td>
                            </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="col-lg-5">
        <div class="admin-card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-bolt me-2"></i>Quick Actions</h5>
            </div>
            <div class="card-body">
                <div class="quick-actions-grid">
                    <a href="add-tour.php" class="btn btn-admin btn-admin-success text-center p-3">
                        <i class="fas fa-plus-circle fa-2x mb-2"></i>
                        <span class="d-block">Add Tour</span>
                    </a>
                    <a href="tours.php" class="btn btn-admin btn-admin-primary text-center p-3">
                        <i class="fas fa-edit fa-2x mb-2"></i>
                        <span class="d-block">Manage Tours</span>
                    </a>
                    <a href="bookings.php" class="btn btn-admin btn-admin-info text-center p-3">
                        <i class="fas fa-calendar-check fa-2x mb-2"></i>
                        <span class="d-block">View Bookings</span>
                    </a>
                    <a href="messages.php" class="btn btn-admin btn-admin-warning text-center p-3">
                        <i class="fas fa-envelope fa-2x mb-2"></i>
                        <span class="d-block">Messages</span>
                        <?php if ($messages_count > 0): ?>
                        <span class="badge bg-danger position-absolute top-0 end-0 mt-2 me-2">
                            <?php echo $messages_count; ?>
                        </span>
                        <?php endif; ?>
                    </a>
                </div>

                <!-- Additional Stats -->
                <hr class="my-4">
                <div class="row g-3 text-center">
                    <div class="col-6">
                        <div class="p-3 bg-light rounded">
                            <h6 class="mb-2 text-muted">Today's Bookings</h6>
                            <h4 class="mb-0 text-primary">0</h4>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="p-3 bg-light rounded">
                            <h6 class="mb-2 text-muted">Pending Reviews</h6>
                            <h4 class="mb-0 text-warning">0</h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Footer Scripts -->
<script>
// Add active class to current nav item
document.addEventListener('DOMContentLoaded', function() {
    const currentPage = window.location.pathname.split('/').pop();
    const navLinks = document.querySelectorAll('.nav-link');
    navLinks.forEach(link => {
        if (link.getAttribute('href') === currentPage) {
            link.classList.add('active');
        }
    });
});
</script>

<?php include 'footer.php'; ?>