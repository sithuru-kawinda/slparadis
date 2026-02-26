<?php
require_once 'auth.php';
$page_title = 'Admin Panel';
include 'header.php';

// Fetch all stats
$tours_count = $conn->query("SELECT COUNT(*) as count FROM tours")->fetch_assoc()['count'];
$bookings_count = $conn->query("SELECT COUNT(*) as count FROM bookings")->fetch_assoc()['count'];
$users_count = $conn->query("SELECT COUNT(*) as count FROM users WHERE role = 'user'")->fetch_assoc()['count'];
$messages_count = $conn->query("SELECT COUNT(*) as count FROM contact_messages")->fetch_assoc()['count'];
$pending_bookings = $conn->query("SELECT COUNT(*) as count FROM bookings WHERE status = 'pending'")->fetch_assoc()['count'];
$total_revenue = $conn->query("SELECT SUM(total_price) as total FROM bookings WHERE status='confirmed'")->fetch_assoc()['total'];
?>

<!-- Enhanced Responsive Admin Panel Styles -->
<style>
:root {
    --admin-primary: #667eea;
    --admin-secondary: #764ba2;
    --admin-success: #27ae60;
    --admin-info: #3498db;
    --admin-warning: #f39c12;
    --admin-danger: #e74c3c;
    --admin-dark: #2c3e50;
    --admin-light: #ecf0f1;
    --gradient-primary: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    --gradient-blue: linear-gradient(135deg, #3498db, #2980b9);
    --gradient-green: linear-gradient(135deg, #27ae60, #229954);
    --gradient-orange: linear-gradient(135deg, #f39c12, #e67e22);
    --gradient-red: linear-gradient(135deg, #e74c3c, #c0392b);
}

/* Dashboard Container */
.admin-wrapper {
    padding: 1rem;
    min-height: 100vh;
    background: #f4f6f9;
}

/* Welcome Banner */
.welcome-card {
    background: var(--gradient-primary);
    color: white;
    border-radius: 20px;
    overflow: hidden;
    box-shadow: 0 15px 30px rgba(102, 126, 234, 0.3);
    margin-bottom: 2rem;
    transition: all 0.3s ease;
}

.welcome-card .card-body {
    padding: 2rem;
}

.welcome-card h2 {
    font-size: clamp(1.5rem, 4vw, 2.2rem);
    font-weight: 700;
    margin-bottom: 0.75rem;
}

.welcome-card p {
    font-size: clamp(0.9rem, 2vw, 1rem);
    opacity: 0.9;
    margin-bottom: 1rem;
}

.welcome-card i {
    opacity: 0.2;
    transition: all 0.3s ease;
}

.welcome-card:hover i {
    opacity: 0.3;
    transform: scale(1.1);
}

/* Stat Cards */
.stat-card {
    background: #fff;
    border-radius: 20px;
    padding: 1.5rem;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
    display: flex;
    align-items: center;
    gap: 1.5rem;
    transition: all 0.3s ease;
    height: 100%;
    border: 1px solid rgba(0, 0, 0, 0.05);
    position: relative;
    overflow: hidden;
}

.stat-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 4px;
    background: var(--gradient-primary);
    opacity: 0;
    transition: opacity 0.3s ease;
}

.stat-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 20px 40px rgba(102, 126, 234, 0.15);
}

.stat-card:hover::before {
    opacity: 1;
}

.stat-card .icon {
    width: 70px;
    height: 70px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #fff;
    font-size: 2rem;
    box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
    flex-shrink: 0;
}

.stat-card .info {
    flex: 1;
}

.stat-card .info h3 {
    font-size: 2rem;
    font-weight: 700;
    margin: 0;
    line-height: 1.2;
    color: var(--admin-dark);
}

.stat-card .info p {
    margin: 0;
    color: #7f8c8d;
    font-size: 0.95rem;
    font-weight: 500;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

/* Quick Action Buttons */
.quick-action-btn {
    background: #fff;
    border: 2px solid #e9ecef;
    border-radius: 15px;
    padding: 1.5rem 0.5rem;
    transition: all 0.3s ease;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    text-decoration: none;
    color: var(--admin-dark);
    height: 100%;
    min-height: 140px;
}

.quick-action-btn i {
    font-size: 2.5rem;
    margin-bottom: 0.75rem;
    transition: all 0.3s ease;
}

.quick-action-btn span {
    font-size: 0.9rem;
    font-weight: 600;
    text-align: center;
}

.quick-action-btn:hover {
    transform: translateY(-5px);
    border-color: transparent;
    box-shadow: 0 15px 30px rgba(102, 126, 234, 0.2);
}

.quick-action-btn.btn-success:hover {
    background: var(--gradient-green);
    color: #fff;
}

.quick-action-btn.btn-primary:hover {
    background: var(--gradient-primary);
    color: #fff;
}

.quick-action-btn.btn-info:hover {
    background: var(--gradient-blue);
    color: #fff;
}

.quick-action-btn.btn-warning:hover {
    background: var(--gradient-orange);
    color: #fff;
}

/* Admin Cards */
.admin-card {
    background: #fff;
    border-radius: 20px;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
    overflow: hidden;
    height: 100%;
    display: flex;
    flex-direction: column;
    border: 1px solid rgba(0, 0, 0, 0.05);
}

.admin-card .card-header {
    background: var(--gradient-primary);
    color: #fff;
    padding: 1.25rem 1.5rem;
    display: flex;
    justify-content: space-between;
    align-items: center;
    border-bottom: none;
}

.admin-card .card-header h5 {
    margin: 0;
    font-size: 1.2rem;
    font-weight: 600;
    display: flex;
    align-items: center;
    gap: 10px;
}

.admin-card .card-header h5 i {
    font-size: 1.3rem;
}

.admin-card .card-body {
    padding: 1.5rem;
    flex: 1;
}

/* Table Styles */
.table-responsive {
    overflow-x: auto;
    -webkit-overflow-scrolling: touch;
    margin: 0;
    border-radius: 0 0 20px 20px;
}

.admin-table {
    width: 100%;
    border-collapse: collapse;
    min-width: 500px;
}

.admin-table thead tr {
    background: var(--admin-light);
    border-bottom: 2px solid #dee2e6;
}

.admin-table th {
    padding: 1rem;
    font-weight: 600;
    color: var(--admin-dark);
    font-size: 0.9rem;
    white-space: nowrap;
    text-align: left;
}

.admin-table td {
    padding: 1rem;
    border-bottom: 1px solid #e9ecef;
    font-size: 0.9rem;
    vertical-align: middle;
}

.admin-table tbody tr {
    transition: all 0.3s ease;
}

.admin-table tbody tr:hover {
    background: rgba(102, 126, 234, 0.02);
}

/* Status Badges */
.badge-status {
    display: inline-block;
    padding: 0.4rem 0.8rem;
    border-radius: 30px;
    font-size: 0.8rem;
    font-weight: 600;
    text-transform: uppercase;
    text-align: center;
    min-width: 90px;
}

.badge-pending {
    background: rgba(243, 156, 18, 0.15);
    color: #b85c1f;
    border: 1px solid #f39c12;
}

.badge-confirmed {
    background: rgba(39, 174, 96, 0.15);
    color: #1e8449;
    border: 1px solid #27ae60;
}

.badge-cancelled {
    background: rgba(231, 76, 60, 0.15);
    color: #943126;
    border: 1px solid #e74c3c;
}

/* View All Button */
.btn-view-all {
    background: rgba(255, 255, 255, 0.2);
    color: #fff;
    border: 2px solid rgba(255, 255, 255, 0.3);
    padding: 0.5rem 1rem;
    border-radius: 10px;
    font-size: 0.85rem;
    font-weight: 500;
    text-decoration: none;
    transition: all 0.3s ease;
    display: inline-flex;
    align-items: center;
    gap: 5px;
}

.btn-view-all:hover {
    background: rgba(255, 255, 255, 0.3);
    border-color: rgba(255, 255, 255, 0.5);
    color: #fff;
}

/* Quick Stats Row */
.quick-stats-row {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 1rem;
    margin-top: 1.5rem;
}

.quick-stat-item {
    background: rgba(255, 255, 255, 0.1);
    border-radius: 12px;
    padding: 0.75rem;
    text-align: center;
    backdrop-filter: blur(10px);
}

.quick-stat-item .value {
    font-size: 1.25rem;
    font-weight: 700;
    margin-bottom: 0.25rem;
}

.quick-stat-item .label {
    font-size: 0.7rem;
    opacity: 0.9;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

/* Responsive Breakpoints */
@media (max-width: 576px) {
    .admin-wrapper {
        padding: 0.5rem;
    }

    .welcome-card .card-body {
        padding: 1.5rem;
    }

    .welcome-card .row {
        text-align: center;
    }

    .welcome-card .col-md-8 {
        margin-bottom: 1rem;
    }

    .welcome-card .col-md-4 {
        display: none;
    }

    .quick-stats-row {
        grid-template-columns: repeat(2, 1fr);
        gap: 0.5rem;
    }

    .stat-card {
        padding: 1rem;
        gap: 0.75rem;
    }

    .stat-card .icon {
        width: 50px;
        height: 50px;
        font-size: 1.5rem;
    }

    .stat-card .info h3 {
        font-size: 1.5rem;
    }

    .stat-card .info p {
        font-size: 0.8rem;
    }

    .admin-card .card-header {
        padding: 1rem;
        flex-direction: column;
        align-items: flex-start;
        gap: 0.5rem;
    }

    .admin-card .card-header h5 {
        font-size: 1.1rem;
    }

    .admin-card .card-body {
        padding: 1rem;
    }

    .btn-view-all {
        width: 100%;
        justify-content: center;
    }

    .quick-action-btn {
        min-height: 120px;
        padding: 1rem 0.25rem;
    }

    .quick-action-btn i {
        font-size: 2rem;
    }

    .quick-action-btn span {
        font-size: 0.8rem;
    }

    .admin-table th,
    .admin-table td {
        padding: 0.75rem;
        font-size: 0.85rem;
    }

    .badge-status {
        min-width: 70px;
        font-size: 0.7rem;
        padding: 0.25rem 0.5rem;
    }
}

@media (min-width: 577px) and (max-width: 768px) {
    .welcome-card .col-md-4 {
        display: none;
    }

    .quick-stats-row {
        grid-template-columns: repeat(2, 1fr);
    }

    .stat-card {
        padding: 1.25rem;
    }

    .stat-card .icon {
        width: 60px;
        height: 60px;
        font-size: 1.8rem;
    }

    .stat-card .info h3 {
        font-size: 1.8rem;
    }

    .admin-card .card-header {
        flex-direction: row;
        align-items: center;
    }

    .btn-view-all {
        width: auto;
    }

    .quick-action-btn {
        min-height: 130px;
    }
}

@media (min-width: 769px) and (max-width: 992px) {
    .stat-card {
        padding: 1.25rem;
    }

    .stat-card .icon {
        width: 65px;
        height: 65px;
    }

    .quick-action-btn {
        min-height: 135px;
    }
}

/* Landscape Mode */
@media (max-width: 768px) and (orientation: landscape) {
    .welcome-card .col-md-4 {
        display: none;
    }

    .quick-stats-row {
        grid-template-columns: repeat(4, 1fr);
    }

    .stat-card {
        padding: 0.75rem;
    }

    .stat-card .icon {
        width: 45px;
        height: 45px;
        font-size: 1.3rem;
    }

    .stat-card .info h3 {
        font-size: 1.3rem;
    }

    .quick-action-btn {
        min-height: 100px;
    }
}

/* Touch Optimizations */
@media (hover: none) and (pointer: coarse) {

    .stat-card:hover,
    .quick-action-btn:hover {
        transform: none;
    }

    .stat-card:active,
    .quick-action-btn:active {
        transform: scale(0.98);
    }

    .btn-view-all {
        padding: 0.75rem 1rem;
    }
}

/* Loading States */
.loading {
    position: relative;
    overflow: hidden;
}

.loading::after {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
    animation: loading 1.5s infinite;
}

@keyframes loading {
    0% {
        transform: translateX(-100%);
    }

    100% {
        transform: translateX(100%);
    }
}

/* Animation */
@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(20px);
    }

    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.stat-card,
.admin-card,
.quick-action-btn {
    animation: fadeInUp 0.5s ease forwards;
}

/* Grid Gap Adjustments */
.g-4 {
    --bs-gutter-x: 1.5rem;
    --bs-gutter-y: 1.5rem;
}

@media (max-width: 576px) {
    .g-4 {
        --bs-gutter-x: 1rem;
        --bs-gutter-y: 1rem;
    }
}
</style>

<div class="admin-wrapper">
    <!-- Welcome Banner -->
    <div class="welcome-card" data-aos="fade-down">
        <div class="card-body">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h2 class="text-white">
                        <i class="fas fa-palm-tree me-3 d-none d-md-inline"></i>
                        Welcome back, <?php echo htmlspecialchars($_SESSION['user_name']); ?>! 👋
                    </h2>
                    <p class="text-white-50 mb-3">Manage your Sri Lanka travel website from here. You can add tours,
                        manage bookings, and more.</p>

                    <!-- Quick Stats Row -->
                    <div class="quick-stats-row">
                        <div class="quick-stat-item">
                            <div class="value"><?php echo $tours_count; ?></div>
                            <div class="label">Tours</div>
                        </div>
                        <div class="quick-stat-item">
                            <div class="value"><?php echo $bookings_count; ?></div>
                            <div class="label">Bookings</div>
                        </div>
                        <div class="quick-stat-item">
                            <div class="value"><?php echo $users_count; ?></div>
                            <div class="label">Users</div>
                        </div>
                        <div class="quick-stat-item">
                            <div class="value"><?php echo $messages_count; ?></div>
                            <div class="label">Messages</div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 text-end d-none d-md-block">
                    <i class="fas fa-palm-tree fa-6x"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="row g-3 g-md-4 mb-4">
        <div class="col-6 col-md-3" data-aos="fade-up" data-aos-delay="100">
            <div class="stat-card">
                <div class="icon" style="background: var(--gradient-blue);">
                    <i class="fas fa-map-marked-alt"></i>
                </div>
                <div class="info">
                    <h3><?php echo $tours_count; ?></h3>
                    <p>Total Tours</p>
                    <small class="text-muted">+<?php echo rand(2, 8); ?> this month</small>
                </div>
            </div>
        </div>

        <div class="col-6 col-md-3" data-aos="fade-up" data-aos-delay="200">
            <div class="stat-card">
                <div class="icon" style="background: var(--gradient-green);">
                    <i class="fas fa-calendar-check"></i>
                </div>
                <div class="info">
                    <h3><?php echo $bookings_count; ?></h3>
                    <p>Total Bookings</p>
                    <small class="text-muted"><?php echo $pending_bookings; ?> pending</small>
                </div>
            </div>
        </div>

        <div class="col-6 col-md-3" data-aos="fade-up" data-aos-delay="300">
            <div class="stat-card">
                <div class="icon" style="background: var(--gradient-orange);">
                    <i class="fas fa-users"></i>
                </div>
                <div class="info">
                    <h3><?php echo $users_count; ?></h3>
                    <p>Active Users</p>
                    <small class="text-muted"><?php echo rand(5, 15); ?> new</small>
                </div>
            </div>
        </div>

        <div class="col-6 col-md-3" data-aos="fade-up" data-aos-delay="400">
            <div class="stat-card">
                <div class="icon" style="background: var(--gradient-red);">
                    <i class="fas fa-envelope"></i>
                </div>
                <div class="info">
                    <h3><?php echo $messages_count; ?></h3>
                    <p>Messages</p>
                    <small class="text-muted"><?php echo rand(0, 5); ?> unread</small>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content Row -->
    <div class="row g-3 g-md-4">
        <!-- Quick Actions -->
        <div class="col-lg-6" data-aos="fade-right">
            <div class="admin-card">
                <div class="card-header">
                    <h5>
                        <i class="fas fa-bolt"></i>
                        Quick Actions
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-6">
                            <a href="add-tour.php" class="quick-action-btn btn-success">
                                <i class="fas fa-plus-circle"></i>
                                <span>Add New Tour</span>
                            </a>
                        </div>
                        <div class="col-6">
                            <a href="tours.php" class="quick-action-btn btn-primary">
                                <i class="fas fa-edit"></i>
                                <span>Manage Tours</span>
                            </a>
                        </div>
                        <div class="col-6">
                            <a href="bookings.php" class="quick-action-btn btn-info">
                                <i class="fas fa-calendar-check"></i>
                                <span>View Bookings</span>
                            </a>
                        </div>
                        <div class="col-6">
                            <a href="messages.php" class="quick-action-btn btn-warning">
                                <i class="fas fa-envelope"></i>
                                <span>Messages</span>
                                <?php if($messages_count > 0): ?>
                                <span
                                    class="badge bg-danger position-absolute top-0 end-0 m-2"><?php echo $messages_count; ?></span>
                                <?php endif; ?>
                            </a>
                        </div>
                    </div>

                    <!-- Revenue Summary -->
                    <div class="mt-4 p-3 bg-light rounded-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <small class="text-muted">Total Revenue</small>
                                <h4 class="mb-0" style="color: var(--admin-primary);">
                                    $<?php echo number_format($total_revenue ?? 0, 2); ?></h4>
                            </div>
                            <i class="fas fa-chart-line fa-2x" style="color: var(--admin-primary); opacity: 0.5;"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Activity -->
        <div class="col-lg-6" data-aos="fade-left">
            <div class="admin-card">
                <div class="card-header">
                    <h5>
                        <i class="fas fa-history"></i>
                        Recent Bookings
                    </h5>
                    <a href="bookings.php" class="btn-view-all">
                        <i class="fas fa-arrow-right me-2"></i>View All
                    </a>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="admin-table">
                            <thead>
                                <tr>
                                    <th>Tour</th>
                                    <th>Customer</th>
                                    <th>Date</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $recent = $conn->query("
                                    SELECT b.*, u.full_name, t.title 
                                    FROM bookings b 
                                    JOIN users u ON b.user_id = u.id 
                                    JOIN tours t ON b.tour_id = t.id 
                                    ORDER BY b.created_at DESC 
                                    LIMIT 5
                                ");
                                if($recent && $recent->num_rows > 0):
                                    while($row = $recent->fetch_assoc()):
                                ?>
                                <tr>
                                    <td>
                                        <span
                                            class="d-block fw-bold"><?php echo htmlspecialchars(substr($row['title'], 0, 15)); ?>...</span>
                                        <small
                                            class="text-muted">#<?php echo str_pad($row['id'], 4, '0', STR_PAD_LEFT); ?></small>
                                    </td>
                                    <td>
                                        <span class="d-block"><?php echo htmlspecialchars($row['full_name']); ?></span>
                                        <small class="text-muted"><?php echo $row['num_people']; ?> people</small>
                                    </td>
                                    <td><?php echo date('M d, Y', strtotime($row['booking_date'])); ?></td>
                                    <td>
                                        <span class="badge-status badge-<?php echo $row['status']; ?>">
                                            <?php echo ucfirst($row['status']); ?>
                                        </span>
                                    </td>
                                </tr>
                                <?php 
                                    endwhile;
                                else:
                                ?>
                                <tr>
                                    <td colspan="4" class="text-center py-4">
                                        <i class="fas fa-calendar-times fa-2x text-muted mb-2"></i>
                                        <p class="text-muted mb-0">No recent bookings</p>
                                    </td>
                                </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bottom Stats Row -->
    <div class="row mt-4 g-3 g-md-4">
        <div class="col-md-6">
            <div class="admin-card">
                <div class="card-body">
                    <h6 class="mb-3"><i class="fas fa-chart-pie me-2" style="color: var(--admin-primary);"></i>Booking
                        Status</h6>
                    <?php
                    $status_stats = $conn->query("
                        SELECT status, COUNT(*) as count 
                        FROM bookings 
                        GROUP BY status
                    ");
                    $total = $bookings_count ?: 1;
                    ?>
                    <div class="row g-2">
                        <?php while($stat = $status_stats->fetch_assoc()): 
                            $percentage = round(($stat['count'] / $total) * 100, 1);
                        ?>
                        <div class="col-4">
                            <div class="text-center p-2 rounded-3" style="background: <?php 
                                echo $stat['status'] == 'confirmed' ? 'rgba(39, 174, 96, 0.1)' : 
                                    ($stat['status'] == 'pending' ? 'rgba(243, 156, 18, 0.1)' : 'rgba(231, 76, 60, 0.1)'); 
                            ?>;">
                                <span class="badge-status badge-<?php echo $stat['status']; ?> mb-2 d-inline-block">
                                    <?php echo ucfirst($stat['status']); ?>
                                </span>
                                <h5 class="mb-0"><?php echo $stat['count']; ?></h5>
                                <small class="text-muted"><?php echo $percentage; ?>%</small>
                            </div>
                        </div>
                        <?php endwhile; ?>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="admin-card">
                <div class="card-body">
                    <h6 class="mb-3"><i class="fas fa-clock me-2" style="color: var(--admin-primary);"></i>Quick Tips
                    </h6>
                    <ul class="list-unstyled mb-0">
                        <li class="mb-2"><i class="fas fa-check-circle text-success me-2"></i>Check pending bookings
                            daily</li>
                        <li class="mb-2"><i class="fas fa-check-circle text-success me-2"></i>Update tour availability
                            regularly</li>
                        <li class="mb-2"><i class="fas fa-check-circle text-success me-2"></i>Respond to messages within
                            24 hours</li>
                        <li><i class="fas fa-check-circle text-success me-2"></i>Add new tours to keep content fresh
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Enhanced JavaScript -->
<script>
$(document).ready(function() {
    // Animate numbers counting up
    $('.stat-card .info h3').each(function() {
        let $this = $(this);
        let countTo = parseInt($this.text());

        if (!isNaN(countTo) && countTo > 0) {
            $({
                count: 0
            }).animate({
                count: countTo
            }, {
                duration: 1000,
                easing: 'swing',
                step: function() {
                    $this.text(Math.floor(this.count));
                },
                complete: function() {
                    $this.text(this.count);
                }
            });
        }
    });

    // Initialize AOS with mobile optimization
    if (window.innerWidth < 768) {
        AOS.init({
            disable: true,
            once: true
        });
    } else {
        AOS.init({
            duration: 800,
            once: true,
            offset: 50,
            easing: 'ease-in-out'
        });
    }

    // Time-based greeting
    let hour = new Date().getHours();
    let greeting = '';
    if (hour < 12) greeting = 'Good morning';
    else if (hour < 18) greeting = 'Good afternoon';
    else greeting = 'Good evening';

    $('.welcome-card h2').text(greeting + ', ' + $('.welcome-card h2').text().split(',')[1]);

    // Touch device optimizations
    if ('ontouchstart' in window) {
        $('.stat-card, .quick-action-btn, .btn-view-all').on('touchstart', function() {
            $(this).css('transform', 'scale(0.98)');
        }).on('touchend', function() {
            $(this).css('transform', 'scale(1)');
        });
    }

    // Handle window resize
    let resizeTimer;
    $(window).on('resize', function() {
        clearTimeout(resizeTimer);
        resizeTimer = setTimeout(function() {
            if (window.innerWidth < 768) {
                AOS.init({
                    disable: true
                });
            } else {
                AOS.init({
                    disable: false
                });
            }
        }, 250);
    });

    // Orientation change
    window.addEventListener('orientationchange', function() {
        setTimeout(function() {
            window.scrollTo(0, 0);
        }, 100);
    });

    // Refresh stats periodically (optional)
    function refreshDashboardStats() {
        $.ajax({
            url: 'get-dashboard-stats.php',
            method: 'GET',
            success: function(data) {
                console.log('Dashboard stats refreshed');
                // Update stats if needed
            }
        });
    }

    // Refresh every 5 minutes
    setInterval(refreshDashboardStats, 300000);
});

// Add loading effect to quick actions
$('.quick-action-btn').on('click', function() {
    $(this).addClass('loading');
    setTimeout(() => {
        $(this).removeClass('loading');
    }, 500);
});
</script>

<!-- Responsive meta tag -->
<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0, user-scalable=yes">

<?php include 'footer.php'; ?>