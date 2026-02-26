<?php
require_once 'auth.php';
$page_title = 'Bookings Management';
include 'header.php';

// Update status via POST
if (isset($_POST['update_status'])) {
    $id = (int)$_POST['booking_id'];
    $status = sanitize($_POST['status']);
    if ($conn->query("UPDATE bookings SET status = '$status' WHERE id = $id")) {
        $_SESSION['success'] = "Booking status updated successfully";
    } else {
        $_SESSION['error'] = "Failed to update booking status: " . $conn->error;
    }
    header("Location: bookings.php");
    exit();
}

// Delete via GET
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    if ($conn->query("DELETE FROM bookings WHERE id = $id")) {
        $_SESSION['success'] = "Booking deleted successfully";
    } else {
        $_SESSION['error'] = "Failed to delete booking: " . $conn->error;
    }
    header("Location: bookings.php");
    exit();
}

// Filter by tour
$tour_filter = (isset($_GET['tour']) && is_numeric($_GET['tour'])) ? "WHERE b.tour_id = " . (int)$_GET['tour'] : "";

// Get tours for filter dropdown
$tours_list = $conn->query("SELECT id, title FROM tours ORDER BY title");
if (!$tours_list) {
    $tours_list = false;
    error_log("Tours query failed: " . $conn->error);
}

// Get bookings with pagination
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$limit = 20;
$offset = ($page - 1) * $limit;

// Get total count with error handling
$count_query = "SELECT COUNT(*) as total FROM bookings b $tour_filter";
$total_result = $conn->query($count_query);

if ($total_result && $total_result->num_rows > 0) {
    $total_bookings = $total_result->fetch_assoc()['total'];
} else {
    $total_bookings = 0;
    error_log("Count query failed: " . $conn->error . " - Query: " . $count_query);
}

$total_pages = $total_bookings > 0 ? ceil($total_bookings / $limit) : 1;

// Get bookings with error handling
$bookings_query = "SELECT b.*, u.full_name, u.email, u.country, u.phone, u.profile_image, t.title as tour_title
                  FROM bookings b
                  JOIN users u ON b.user_id = u.id
                  JOIN tours t ON b.tour_id = t.id
                  $tour_filter
                  ORDER BY b.created_at DESC
                  LIMIT $offset, $limit";

$bookings = $conn->query($bookings_query);

if (!$bookings) {
    error_log("Bookings query failed: " . $conn->error . " - Query: " . $bookings_query);
    // Create an empty result set
    $bookings = false;
}

// Get statistics with error handling
$stats_query = "SELECT 
    COUNT(*) as total,
    SUM(CASE WHEN status='pending' THEN 1 ELSE 0 END) as pending,
    SUM(CASE WHEN status='confirmed' THEN 1 ELSE 0 END) as confirmed,
    SUM(CASE WHEN status='cancelled' THEN 1 ELSE 0 END) as cancelled,
    SUM(total_price) as revenue
FROM bookings";

$stats_result = $conn->query($stats_query);

if ($stats_result && $stats_result->num_rows > 0) {
    $stats = $stats_result->fetch_assoc();
} else {
    $stats = ['total' => 0, 'pending' => 0, 'confirmed' => 0, 'cancelled' => 0, 'revenue' => 0];
    error_log("Stats query failed: " . $conn->error);
}
?>

<style>
/* Your existing styles remain the same */
/* Add empty state styling */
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

/* Add error alert styling */
.alert-error {
    background-color: #fee2e2;
    border: 1px solid #fecaca;
    color: #991b1b;
    padding: 1rem;
    border-radius: 0.5rem;
    margin-bottom: 1rem;
}
</style>

<!-- Page Header -->
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
    <div>
        <h4 class="mb-1"><i class="fas fa-calendar-check me-2"></i>Bookings Management</h4>
        <p class="text-muted mb-0">View and manage all tour bookings, update statuses, and process customer requests.
        </p>
    </div>
    <div class="d-flex gap-2">
        <a href="export-bookings.php" class="btn btn-admin btn-admin-success">
            <i class="fas fa-download me-2"></i>Export CSV
        </a>
        <a href="bookings-calendar.php" class="btn btn-admin btn-admin-primary">
            <i class="fas fa-calendar-alt me-2"></i>Calendar View
        </a>
    </div>
</div>

<!-- Display database error if any -->
<?php if (isset($conn->error) && !empty($conn->error) && defined('DEVELOPMENT_MODE')): ?>
<div class="alert-error">
    <strong>Database Error:</strong> <?php echo $conn->error; ?>
</div>
<?php endif; ?>

<!-- Quick Stats -->
<div class="stats-row">
    <div class="stat-card">
        <div class="stat-icon" style="background: linear-gradient(135deg, #3498db, #2980b9); color: white;">
            <i class="fas fa-calendar-check"></i>
        </div>
        <div class="stat-content">
            <h3><?php echo number_format($stats['total']); ?></h3>
            <p>Total Bookings</p>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon" style="background: linear-gradient(135deg, #f39c12, #e67e22); color: white;">
            <i class="fas fa-clock"></i>
        </div>
        <div class="stat-content">
            <h3><?php echo number_format($stats['pending']); ?></h3>
            <p>Pending</p>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon" style="background: linear-gradient(135deg, #27ae60, #229954); color: white;">
            <i class="fas fa-check-circle"></i>
        </div>
        <div class="stat-content">
            <h3><?php echo number_format($stats['confirmed']); ?></h3>
            <p>Confirmed</p>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon" style="background: linear-gradient(135deg, #e74c3c, #c0392b); color: white;">
            <i class="fas fa-dollar-sign"></i>
        </div>
        <div class="stat-content">
            <h3>$<?php echo number_format($stats['revenue'] ?? 0, 2); ?></h3>
            <p>Total Revenue</p>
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
    <div class="card-header d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
        <h5 class="mb-0">
            <i class="fas fa-list me-2"></i>All Bookings
            <span class="badge bg-secondary ms-2"><?php echo $total_bookings; ?> total</span>
        </h5>

        <div class="filters-wrapper">
            <select class="filter-select" id="tourFilter" onchange="filterByTour(this.value)">
                <option value="">All Tours</option>
                <?php if ($tours_list && $tours_list->num_rows > 0): ?>
                <?php while($tour = $tours_list->fetch_assoc()): ?>
                <option value="<?php echo $tour['id']; ?>"
                    <?php echo (isset($_GET['tour']) && $_GET['tour'] == $tour['id']) ? 'selected' : ''; ?>>
                    <?php echo htmlspecialchars($tour['title']); ?>
                </option>
                <?php endwhile; ?>
                <?php endif; ?>
            </select>

            <select class="filter-select" id="statusFilter" onchange="filterByStatus(this.value)">
                <option value="">All Statuses</option>
                <option value="pending">Pending</option>
                <option value="confirmed">Confirmed</option>
                <option value="cancelled">Cancelled</option>
                <option value="completed">Completed</option>
            </select>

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
    </div>

    <div class="card-body p-0">
        <!-- Desktop Table View -->
        <div class="table-responsive d-none d-md-block" id="tableView">
            <table class="admin-table" id="bookingsTable">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Tour</th>
                        <th>Customer</th>
                        <th>Contact</th>
                        <th>Booking Date</th>
                        <th>People</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Booked On</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($bookings && $bookings->num_rows > 0): ?>
                    <?php while($b = $bookings->fetch_assoc()): ?>
                    <tr>
                        <td><span class="fw-semibold">#<?php echo $b['id']; ?></span></td>
                        <td>
                            <span class="d-inline-block" title="<?php echo htmlspecialchars($b['tour_title']); ?>">
                                <?php echo strlen($b['tour_title']) > 30 ? substr(htmlspecialchars($b['tour_title']), 0, 30) . '…' : htmlspecialchars($b['tour_title']); ?>
                            </span>
                        </td>
                        <td>
                            <div class="d-flex align-items-center">
                                <?php if (!empty($b['profile_image'])): ?>
                                <img src="<?php echo htmlspecialchars($b['profile_image']); ?>" alt=""
                                    class="rounded-circle me-2" style="width: 30px; height: 30px; object-fit: cover;">
                                <?php else: ?>
                                <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center me-2"
                                    style="width: 30px; height: 30px; font-size: 0.85rem;">
                                    <?php echo strtoupper(substr($b['full_name'], 0, 1)); ?>
                                </div>
                                <?php endif; ?>
                                <?php echo htmlspecialchars($b['full_name']); ?>
                            </div>
                        </td>
                        <td>
                            <div><i
                                    class="far fa-envelope me-1 text-muted"></i><?php echo htmlspecialchars($b['email']); ?>
                            </div>
                            <small class="text-muted"><i
                                    class="fas fa-phone me-1"></i><?php echo htmlspecialchars($b['phone'] ?? 'N/A'); ?></small>
                        </td>
                        <td>
                            <span
                                class="fw-semibold"><?php echo date('M d, Y', strtotime($b['booking_date'])); ?></span>
                        </td>
                        <td>
                            <span class="badge bg-light text-dark"><?php echo $b['num_people']; ?> pax</span>
                        </td>
                        <td><span
                                class="fw-bold text-success">$<?php echo number_format($b['total_price'], 2); ?></span>
                        </td>
                        <td>
                            <form method="POST" class="m-0" onchange="this.submit()">
                                <input type="hidden" name="booking_id" value="<?php echo $b['id']; ?>">
                                <select name="status" class="status-select <?php echo $b['status']; ?>">
                                    <option value="pending" <?php echo $b['status']=='pending'?'selected':''; ?>>Pending
                                    </option>
                                    <option value="confirmed" <?php echo $b['status']=='confirmed'?'selected':''; ?>>
                                        Confirmed</option>
                                    <option value="cancelled" <?php echo $b['status']=='cancelled'?'selected':''; ?>>
                                        Cancelled</option>
                                    <option value="completed" <?php echo $b['status']=='completed'?'selected':''; ?>>
                                        Completed</option>
                                </select>
                                <input type="hidden" name="update_status" value="1">
                            </form>
                        </td>
                        <td>
                            <div><?php echo date('M d, Y', strtotime($b['created_at'])); ?></div>
                            <small class="text-muted"><?php echo date('h:i A', strtotime($b['created_at'])); ?></small>
                        </td>
                        <td>
                            <div class="btn-group" role="group">
                                <a href="view-booking.php?id=<?php echo $b['id']; ?>" class="btn btn-sm btn-success"
                                    title="View Details" data-bs-toggle="tooltip">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="edit-booking.php?id=<?php echo $b['id']; ?>"
                                    class="btn btn-sm btn-info text-white" title="Edit Booking"
                                    data-bs-toggle="tooltip">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <a href="?delete=<?php echo $b['id']; ?>" class="btn btn-sm btn-danger"
                                    title="Delete Booking" data-bs-toggle="tooltip"
                                    onclick="return confirm('Are you sure you want to delete this booking? This action cannot be undone.')">
                                    <i class="fas fa-trash"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                    <?php else: ?>
                    <tr>
                        <td colspan="10" class="text-center py-4">
                            <div class="empty-state">
                                <i class="fas fa-calendar-times fa-3x mb-3"></i>
                                <h5>No Bookings Found</h5>
                                <p class="text-muted">There are no bookings matching your criteria.</p>
                            </div>
                        </td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <!-- Mobile Card View -->
        <div class="d-block d-md-none p-3" id="cardView">
            <?php if ($bookings && $bookings->num_rows > 0): ?>
            <?php 
                // Reset pointer to fetch again only if it's a valid result object
                if ($bookings && method_exists($bookings, 'data_seek')) {
                    $bookings->data_seek(0);
                }
                while($b = $bookings->fetch_assoc()): 
                ?>
            <div class="booking-mobile-card">
                <div class="booking-mobile-header">
                    <span class="booking-mobile-id">#<?php echo $b['id']; ?></span>
                    <span class="booking-mobile-status status-<?php echo $b['status']; ?>">
                        <?php echo ucfirst($b['status']); ?>
                    </span>
                </div>

                <div class="booking-mobile-tour">
                    <?php echo htmlspecialchars($b['tour_title']); ?>
                </div>

                <div class="booking-mobile-customer">
                    <?php if (!empty($b['profile_image'])): ?>
                    <img src="<?php echo htmlspecialchars($b['profile_image']); ?>" alt=""
                        class="booking-mobile-avatar">
                    <?php else: ?>
                    <div class="booking-mobile-avatar">
                        <?php echo strtoupper(substr($b['full_name'], 0, 1)); ?>
                    </div>
                    <?php endif; ?>

                    <div class="booking-mobile-customer-info">
                        <div class="booking-mobile-customer-name">
                            <?php echo htmlspecialchars($b['full_name']); ?>
                        </div>
                        <div class="booking-mobile-customer-email">
                            <?php echo htmlspecialchars($b['email']); ?>
                        </div>
                    </div>
                </div>

                <div class="booking-mobile-details">
                    <div class="booking-mobile-detail-item">
                        <span class="booking-mobile-detail-label">Booking Date</span>
                        <span class="booking-mobile-detail-value">
                            <?php echo date('M d, Y', strtotime($b['booking_date'])); ?>
                        </span>
                    </div>
                    <div class="booking-mobile-detail-item">
                        <span class="booking-mobile-detail-label">People</span>
                        <span class="booking-mobile-detail-value">
                            <?php echo $b['num_people']; ?> <?php echo $b['num_people'] > 1 ? 'persons' : 'person'; ?>
                        </span>
                    </div>
                    <div class="booking-mobile-detail-item">
                        <span class="booking-mobile-detail-label">Total Price</span>
                        <span class="booking-mobile-detail-value booking-mobile-price">
                            $<?php echo number_format($b['total_price'], 2); ?>
                        </span>
                    </div>
                    <div class="booking-mobile-detail-item">
                        <span class="booking-mobile-detail-label">Country</span>
                        <span class="booking-mobile-detail-value">
                            <?php echo htmlspecialchars($b['country']); ?>
                        </span>
                    </div>
                </div>

                <div class="booking-mobile-footer">
                    <div class="booking-mobile-date">
                        <i class="far fa-calendar-alt me-1"></i>
                        Booked: <?php echo date('M d, Y', strtotime($b['created_at'])); ?>
                    </div>

                    <div class="booking-mobile-actions">
                        <form method="POST" class="d-inline">
                            <input type="hidden" name="booking_id" value="<?php echo $b['id']; ?>">
                            <select name="status" class="status-select <?php echo $b['status']; ?>"
                                onchange="this.form.submit()">
                                <option value="pending" <?php echo $b['status']=='pending'?'selected':''; ?>>Pending
                                </option>
                                <option value="confirmed" <?php echo $b['status']=='confirmed'?'selected':''; ?>>
                                    Confirmed</option>
                                <option value="cancelled" <?php echo $b['status']=='cancelled'?'selected':''; ?>>
                                    Cancelled</option>
                                <option value="completed" <?php echo $b['status']=='completed'?'selected':''; ?>>
                                    Completed</option>
                            </select>
                            <input type="hidden" name="update_status" value="1">
                        </form>

                        <a href="view-booking.php?id=<?php echo $b['id']; ?>" class="btn btn-sm btn-success"
                            title="View">
                            <i class="fas fa-eye"></i>
                        </a>
                        <a href="?delete=<?php echo $b['id']; ?>" class="btn btn-sm btn-danger" title="Delete"
                            onclick="return confirm('Delete this booking?')">
                            <i class="fas fa-trash"></i>
                        </a>
                    </div>
                </div>
            </div>
            <?php endwhile; ?>
            <?php else: ?>
            <div class="empty-state">
                <i class="fas fa-calendar-times fa-3x mb-3"></i>
                <h5>No Bookings Found</h5>
                <p class="text-muted">There are no bookings matching your criteria.</p>
                <?php if (isset($_GET['tour']) || isset($_GET['status'])): ?>
                <a href="bookings.php" class="btn btn-primary mt-3">
                    <i class="fas fa-times me-2"></i>Clear Filters
                </a>
                <?php endif; ?>
            </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Pagination -->
    <?php if ($total_pages > 1): ?>
    <div class="card-footer d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
        <div class="pagination-info">
            Showing <?php echo $offset + 1; ?> to <?php echo min($offset + $limit, $total_bookings); ?> of
            <?php echo $total_bookings; ?> bookings
        </div>

        <nav aria-label="Bookings pagination">
            <ul class="pagination mb-0 flex-wrap">
                <?php if ($page > 1): ?>
                <li class="page-item">
                    <a class="page-link"
                        href="?page=<?php echo $page-1; ?><?php echo isset($_GET['tour']) ? '&tour='.$_GET['tour'] : ''; ?>">
                        <i class="fas fa-chevron-left"></i>
                    </a>
                </li>
                <?php endif; ?>

                <?php for($i = max(1, $page-2); $i <= min($page+2, $total_pages); $i++): ?>
                <li class="page-item <?php echo $i == $page ? 'active' : ''; ?>">
                    <a class="page-link"
                        href="?page=<?php echo $i; ?><?php echo isset($_GET['tour']) ? '&tour='.$_GET['tour'] : ''; ?>">
                        <?php echo $i; ?>
                    </a>
                </li>
                <?php endfor; ?>

                <?php if ($page < $total_pages): ?>
                <li class="page-item">
                    <a class="page-link"
                        href="?page=<?php echo $page+1; ?><?php echo isset($_GET['tour']) ? '&tour='.$_GET['tour'] : ''; ?>">
                        <i class="fas fa-chevron-right"></i>
                    </a>
                </li>
                <?php endif; ?>
            </ul>
        </nav>
    </div>
    <?php endif; ?>
</div>

<script>
$(document).ready(function() {
    <?php if ($bookings && $bookings->num_rows > 0): ?>
    // Initialize DataTable with responsive options only if there are bookings
    var table = $('#bookingsTable').DataTable({
        order: [
            [0, 'desc']
        ],
        pageLength: 25,
        responsive: false,
        language: {
            search: "Search bookings:",
            lengthMenu: "Show _MENU_ bookings",
            info: "Showing _START_ to _END_ of _TOTAL_ bookings",
            emptyTable: "No bookings available",
            zeroRecords: "No matching bookings found"
        },
        columnDefs: [{
            orderable: false,
            targets: [9]
        }]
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

// Filter by tour
function filterByTour(tourId) {
    if (tourId) {
        window.location.href = 'bookings.php?tour=' + tourId;
    } else {
        window.location.href = 'bookings.php';
    }
}

// Filter by status
function filterByStatus(status) {
    if (status) {
        window.location.href = 'bookings.php?status=' + status +
            '<?php echo isset($_GET['tour']) ? '&tour='.$_GET['tour'] : ''; ?>';
    } else {
        window.location.href = 'bookings.php<?php echo isset($_GET['tour']) ? '?tour='.$_GET['tour'] : ''; ?>';
    }
}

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
    localStorage.setItem('bookingsViewPreference', view);
}

// Handle responsive behavior
function handleResponsive() {
    var savedView = localStorage.getItem('bookingsViewPreference');

    if ($(window).width() < 768) {
        // On mobile, use card view by default unless table was specifically chosen
        if (savedView === 'table') {
            toggleView('table');
        } else {
            toggleView('card');
        }
    } else {
        // On desktop, use table view by default unless card was specifically chosen
        if (savedView === 'card') {
            toggleView('card');
        } else {
            toggleView('table');
        }
    }
}

// Auto-submit status change on mobile
$('.status-select').on('change', function() {
    if ($(window).width() < 768) {
        $(this).closest('form').submit();
    }
});

// Export functionality
function exportBookings() {
    window.location.href = 'export-bookings.php' + window.location.search;
}

// Auto-dismiss alerts after 5 seconds
setTimeout(function() {
    $('.alert').fadeOut('slow');
}, 5000);
</script>

<?php include 'footer.php'; ?>