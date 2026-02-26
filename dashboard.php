<?php
require_once 'config.php';
$page_title = 'Dashboard';

if (!isLoggedIn()) {
    redirect('login.php');
}

$user_id = $_SESSION['user_id'];

// Fetch user bookings
$bookings_query = "SELECT b.*, t.title as tour_title, t.image_url 
                   FROM bookings b 
                   JOIN tours t ON b.tour_id = t.id 
                   WHERE b.user_id = $user_id 
                   ORDER BY b.created_at DESC";
$bookings_result = $conn->query($bookings_query);

include 'header.php';
?>

<!-- Enhanced responsive styles -->
<style>
/* Base responsive styles */
:root {
    --primary-color: #8B4513;
    --secondary-color: #D2691E;
}

.dashboard-card {
    border: none;
    box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
    border-radius: 20px;
    overflow: hidden;
    height: 100%;
    transition: all 0.3s ease;
}

.dashboard-card:hover {
    box-shadow: 0 10px 30px rgba(139, 69, 19, 0.15);
}

.profile-image {
    width: 90px;
    height: 90px;
    background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
    color: #fff;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 2.5rem;
    margin: 0 auto 1.2rem;
    border: 4px solid rgba(255, 255, 255, 0.2);
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
}

.booking-card {
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    border-radius: 15px !important;
    overflow: hidden;
}

.booking-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 15px 30px rgba(0, 0, 0, 0.15) !important;
}

.booking-card .card-body {
    padding: 1.25rem;
}

.booking-card img {
    transition: transform 0.5s ease;
    min-height: 200px;
    object-fit: cover;
    width: 100%;
}

.booking-card:hover img {
    transform: scale(1.05);
}

.quick-links li a {
    padding: 10px 15px;
    border-radius: 10px;
    transition: all 0.3s ease;
    color: #333;
}

.quick-links li a:hover {
    background: rgba(139, 69, 19, 0.1);
    transform: translateX(5px);
}

.quick-links li a i {
    font-size: 1.1rem;
    transition: transform 0.3s ease;
}

.quick-links li a:hover i {
    transform: scale(1.1);
}

.status-badge {
    padding: 6px 12px;
    border-radius: 30px;
    font-size: 0.85rem;
    font-weight: 500;
    letter-spacing: 0.5px;
}

/* Mobile-first responsive design */
@media (max-width: 576px) {
    .profile-image {
        width: 70px;
        height: 70px;
        font-size: 2rem;
        border-width: 3px;
    }

    .dashboard-card .card-body {
        padding: 1.2rem !important;
    }

    .booking-card .row {
        flex-direction: column;
    }

    .booking-card .col-md-4 {
        width: 100%;
    }

    .booking-card img {
        height: 200px !important;
        border-radius: 15px 15px 0 0 !important;
    }

    .booking-card .card-body {
        padding: 1.5rem !important;
    }

    .booking-card .col-6 p {
        font-size: 0.9rem;
    }

    .btn-custom {
        width: 100%;
        justify-content: center;
    }

    h3 {
        font-size: 1.5rem;
    }

    h4 {
        font-size: 1.2rem;
    }
}

@media (min-width: 577px) and (max-width: 768px) {
    .profile-image {
        width: 80px;
        height: 80px;
        font-size: 2.2rem;
    }

    .booking-card .row {
        flex-direction: row;
    }

    .booking-card .col-md-4 {
        width: 40%;
    }

    .booking-card .col-md-8 {
        width: 60%;
    }

    .booking-card img {
        height: 100% !important;
        min-height: 220px;
        border-radius: 15px 0 0 15px !important;
    }

    .booking-card .card-body {
        padding: 1rem !important;
    }

    .booking-card .col-6 p {
        font-size: 0.85rem;
    }
}

@media (min-width: 769px) and (max-width: 992px) {
    .booking-card img {
        height: 100% !important;
        min-height: 200px;
    }
}

@media (max-width: 768px) {
    .container {
        padding-left: 20px;
        padding-right: 20px;
    }

    .row.g-4 {
        --bs-gutter-y: 1.5rem;
    }

    .text-muted.small {
        font-size: 0.85rem;
    }
}

/* Touch-friendly improvements for mobile */
@media (hover: none) and (pointer: coarse) {
    .booking-card:hover {
        transform: none;
    }

    .quick-links li a {
        padding: 12px 15px;
    }

    .quick-links li a:active {
        background: rgba(139, 69, 19, 0.1);
    }
}

/* Landscape mode */
@media (max-width: 768px) and (orientation: landscape) {
    .booking-card img {
        height: 180px !important;
    }

    .profile-image {
        width: 60px;
        height: 60px;
        font-size: 1.8rem;
    }
}

/* High-resolution screens */
@media (min-width: 1400px) {
    .container {
        max-width: 1300px;
    }

    .profile-image {
        width: 100px;
        height: 100px;
        font-size: 3rem;
    }
}

/* Animation optimizations for mobile */
@media (prefers-reduced-motion: reduce) {

    .booking-card,
    .booking-card img,
    .quick-links li a,
    .quick-links li a i {
        transition: none;
    }
}

/* Loading state for images */
.booking-card img {
    background: linear-gradient(90deg, #f0f0f0 25%, #e0e0e0 50%, #f0f0f0 75%);
    background-size: 200% 100%;
    animation: loading 1.5s infinite;
}

@keyframes loading {
    0% {
        background-position: 200% 0;
    }

    100% {
        background-position: -200% 0;
    }
}

/* Custom button styles */
.btn-custom {
    background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
    color: white;
    border: none;
    padding: 10px 25px;
    border-radius: 30px;
    font-weight: 500;
    transition: all 0.3s ease;
    display: inline-flex;
    align-items: center;
    gap: 8px;
}

.btn-custom:hover {
    background: linear-gradient(135deg, var(--secondary-color), var(--primary-color));
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(139, 69, 19, 0.3);
    color: white;
}

.btn-custom:active {
    transform: translateY(0);
}
</style>

<section class="py-4 py-md-5">
    <div class="container">
        <div class="row g-3 g-md-4 g-lg-5">
            <!-- Left column: Profile & Quick Links -->
            <div class="col-lg-4 col-md-5" data-aos="fade-right" data-aos-duration="800">
                <!-- Profile Card -->
                <div class="dashboard-card mb-3 mb-md-4">
                    <div class="card-body text-center p-3 p-md-4 p-lg-5">
                        <div class="profile-image mx-auto">
                            <i class="fas fa-user"></i>
                        </div>
                        <h4 class="mb-2"><?php echo htmlspecialchars($_SESSION['user_name']); ?></h4>
                        <p class="text-muted small mb-0">
                            <i class="far fa-calendar-alt me-2"></i>Member since
                            <?php echo date('M Y', strtotime($_SESSION['registered_at'] ?? 'now')); ?>
                        </p>
                        <p class="text-muted small">
                            <i
                                class="far fa-envelope me-2"></i><?php echo htmlspecialchars($_SESSION['user_email'] ?? ''); ?>
                        </p>
                    </div>
                </div>

                <!-- Quick Links Card -->
                <div class="dashboard-card">
                    <div class="card-body p-3 p-md-4">
                        <h5 class="mb-3 mb-md-4 d-flex align-items-center">
                            <i class="fas fa-link me-2" style="color: var(--primary-color);"></i>
                            Quick Links
                        </h5>
                        <ul class="list-unstyled quick-links">
                            <li class="mb-2">
                                <a href="tours.php" class="text-decoration-none d-flex align-items-center">
                                    <i class="fas fa-search me-3" style="color: var(--primary-color); width: 20px;"></i>
                                    <span class="flex-grow-1">Browse Tours</span>
                                    <i class="fas fa-chevron-right text-muted" style="font-size: 0.8rem;"></i>
                                </a>
                            </li>
                            <li class="mb-2">
                                <a href="my-reviews.php" class="text-decoration-none d-flex align-items-center">
                                    <i class="fas fa-star me-3" style="color: var(--primary-color); width: 20px;"></i>
                                    <span class="flex-grow-1">My Reviews</span>
                                    <i class="fas fa-chevron-right text-muted" style="font-size: 0.8rem;"></i>
                                </a>
                            </li>
                            <li class="mb-2">
                                <a href="wishlist.php" class="text-decoration-none d-flex align-items-center">
                                    <i class="fas fa-heart me-3" style="color: var(--primary-color); width: 20px;"></i>
                                    <span class="flex-grow-1">Wishlist</span>
                                    <i class="fas fa-chevron-right text-muted" style="font-size: 0.8rem;"></i>
                                </a>
                            </li>
                            <li class="mb-2">
                                <a href="profile.php" class="text-decoration-none d-flex align-items-center">
                                    <i class="fas fa-user-cog me-3"
                                        style="color: var(--primary-color); width: 20px;"></i>
                                    <span class="flex-grow-1">Profile Settings</span>
                                    <i class="fas fa-chevron-right text-muted" style="font-size: 0.8rem;"></i>
                                </a>
                            </li>
                            <li class="mb-2">
                                <a href="contact.php" class="text-decoration-none d-flex align-items-center">
                                    <i class="fas fa-headset me-3"
                                        style="color: var(--primary-color); width: 20px;"></i>
                                    <span class="flex-grow-1">Need Help?</span>
                                    <i class="fas fa-chevron-right text-muted" style="font-size: 0.8rem;"></i>
                                </a>
                            </li>
                            <li class="mt-3 pt-2 border-top">
                                <a href="logout.php" class="text-decoration-none d-flex align-items-center text-danger">
                                    <i class="fas fa-sign-out-alt me-3" style="width: 20px;"></i>
                                    <span class="flex-grow-1">Logout</span>
                                    <i class="fas fa-chevron-right"></i>
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Right column: Bookings -->
            <div class="col-lg-8 col-md-7" data-aos="fade-left" data-aos-duration="800">
                <div class="dashboard-card">
                    <div
                        class="card-header bg-transparent p-3 p-md-4 border-0 d-flex flex-column flex-sm-row align-items-start align-items-sm-center justify-content-between gap-3">
                        <h3 class="mb-0 d-flex align-items-center" style="color: var(--primary-color);">
                            <i class="fas fa-calendar-check me-2"></i>
                            My Bookings
                        </h3>
                        <span class="badge bg-light text-dark px-3 py-2">
                            <?php echo $bookings_result ? $bookings_result->num_rows : 0; ?> Booking(s)
                        </span>
                    </div>
                    <div class="card-body p-3 p-md-4 pt-0">
                        <?php if ($bookings_result && $bookings_result->num_rows > 0): ?>
                        <div class="bookings-list">
                            <?php while ($booking = $bookings_result->fetch_assoc()): ?>
                            <div class="booking-card card mb-3 border-0 shadow-sm">
                                <div class="row g-0">
                                    <div class="col-md-4">
                                        <img src="<?php echo htmlspecialchars($booking['image_url'] ?: 'assets/images/default-tour.jpg'); ?>"
                                            class="img-fluid rounded-start h-100 w-100"
                                            style="object-fit: cover; min-height: 200px;"
                                            alt="<?php echo htmlspecialchars($booking['tour_title']); ?>" loading="lazy"
                                            onerror="this.src='assets/images/placeholder.jpg'">
                                    </div>
                                    <div class="col-md-8">
                                        <div class="card-body">
                                            <div
                                                class="d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center mb-2">
                                                <h5 class="card-title mb-2 mb-sm-0">
                                                    <?php echo htmlspecialchars($booking['tour_title']); ?></h5>
                                                <span class="status-badge bg-<?php 
                                                            echo $booking['status'] == 'confirmed' ? 'success' : 
                                                                ($booking['status'] == 'pending' ? 'warning' : 'danger'); 
                                                        ?> text-white">
                                                    <i class="fas fa-circle me-1" style="font-size: 0.5rem;"></i>
                                                    <?php echo ucfirst($booking['status']); ?>
                                                </span>
                                            </div>

                                            <div class="row mt-3">
                                                <div class="col-6 col-md-6 mb-2">
                                                    <p class="mb-1 small text-muted">Date</p>
                                                    <p class="mb-0 fw-medium">
                                                        <i class="far fa-calendar me-2 text-primary"></i>
                                                        <?php echo date('M d, Y', strtotime($booking['booking_date'])); ?>
                                                    </p>
                                                </div>
                                                <div class="col-6 col-md-6 mb-2">
                                                    <p class="mb-1 small text-muted">Travelers</p>
                                                    <p class="mb-0 fw-medium">
                                                        <i class="fas fa-users me-2 text-primary"></i>
                                                        <?php echo $booking['num_people']; ?>
                                                        <?php echo $booking['num_people'] > 1 ? 'people' : 'person'; ?>
                                                    </p>
                                                </div>
                                                <div class="col-6 col-md-6">
                                                    <p class="mb-1 small text-muted">Total Price</p>
                                                    <p class="mb-0 fw-bold" style="color: var(--primary-color);">
                                                        <i class="fas fa-tag me-2"></i>
                                                        LKR <?php echo number_format($booking['total_price'], 2); ?>
                                                    </p>
                                                </div>
                                                <div class="col-6 col-md-6">
                                                    <p class="mb-1 small text-muted">Booking ID</p>
                                                    <p class="mb-0 small">
                                                        <i class="fas fa-hashtag me-2 text-primary"></i>
                                                        #<?php echo str_pad($booking['id'], 6, '0', STR_PAD_LEFT); ?>
                                                    </p>
                                                </div>
                                            </div>

                                            <?php if (!empty($booking['special_requests'])): ?>
                                            <div class="mt-3 p-2 bg-light rounded">
                                                <p class="small text-muted mb-1">
                                                    <i class="fas fa-comment me-2"></i>Special Requests:
                                                </p>
                                                <p class="mb-0 small">
                                                    <?php echo nl2br(htmlspecialchars(substr($booking['special_requests'], 0, 100))); ?><?php echo strlen($booking['special_requests']) > 100 ? '...' : ''; ?>
                                                </p>
                                            </div>
                                            <?php endif; ?>

                                            <div class="mt-3 d-flex flex-wrap gap-2 justify-content-end">
                                                <a href="booking-details.php?id=<?php echo $booking['id']; ?>"
                                                    class="btn btn-sm btn-outline-primary">
                                                    <i class="fas fa-eye me-1"></i> View Details
                                                </a>
                                                <?php if ($booking['status'] == 'confirmed'): ?>
                                                <a href="review.php?booking_id=<?php echo $booking['id']; ?>"
                                                    class="btn btn-sm btn-outline-success">
                                                    <i class="fas fa-star me-1"></i> Write Review
                                                </a>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <?php endwhile; ?>
                        </div>
                        <?php else: ?>
                        <div class="text-center py-4 py-md-5 px-3">
                            <div class="mb-4">
                                <i class="fas fa-suitcase-rolling fa-4x text-muted opacity-50"></i>
                            </div>
                            <h4 class="mb-3">No Bookings Yet</h4>
                            <p class="text-muted mb-4">Start planning your Sri Lankan adventure today! Explore our
                                amazing tours and create unforgettable memories.</p>
                            <a href="tours.php" class="btn btn-custom">
                                <i class="fas fa-search me-2"></i>Browse Tours
                                <i class="fas fa-arrow-right ms-2"></i>
                            </a>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Loading states and optimizations -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Remove loading animation after images load
    const images = document.querySelectorAll('.booking-card img');
    images.forEach(img => {
        if (img.complete) {
            img.style.animation = 'none';
        } else {
            img.addEventListener('load', function() {
                this.style.animation = 'none';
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
            offset: 50
        });
    }

    // Handle orientation change
    window.addEventListener('orientationchange', function() {
        setTimeout(function() {
            window.scrollTo(0, 0);
        }, 100);
    });
});

// Lazy loading for images
if ('loading' in HTMLImageElement.prototype) {
    const images = document.querySelectorAll('img[loading="lazy"]');
    images.forEach(img => {
        img.loading = 'lazy';
    });
}
</script>

<!-- Responsive meta tag -->
<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0, user-scalable=yes">

<?php include 'footer.php'; ?>