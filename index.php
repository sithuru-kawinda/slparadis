<?php
require_once 'config.php';
$page_title = 'Home';
include 'header.php';

// Fetch featured tours
$featured_query = "SELECT * FROM tours WHERE featured = TRUE LIMIT 6";
$featured_result = $conn->query($featured_query);
?>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<link rel="icon" href="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQr-iKilWBC3Icd_Zpc7XKHbmA8jaxfgEALMQ&s"
    type="image/png">
<!-- Enhanced Responsive Styles -->
<style>
/* Base Styles */
:root {
    --primary-color: #8B4513;
    --secondary-color: #DAA520;
    --light-bg: #f8f9fa;
    --dark-bg: #343a40;
}

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: 'Poppins', sans-serif;
    overflow-x: hidden;
    width: 100%;
}

/* Hero Section - Fully Responsive */
.hero-section {
    position: relative;
    background: linear-gradient(rgba(0, 0, 0, 0.5), rgba(0, 0, 0, 0.5)),
        url('photos/main.png') no-repeat center center/cover;
    min-height: 100vh;
    display: flex;
    align-items: center;
    color: #fff;
    margin-top: -76px;
    padding-top: 76px;
    width: 100%;
    overflow: hidden;
}

.hero-content {
    max-width: 900px;
    margin: 0 auto;
    text-align: center;
    padding: 20px;
}

.hero-content h1 {
    font-size: clamp(2rem, 5vw, 3.5rem);
    font-weight: 700;
    margin-bottom: 1.5rem;
    line-height: 1.2;
    text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3);
}

.hero-content p {
    font-size: clamp(1rem, 2.5vw, 1.25rem);
    margin-bottom: 2rem;
    opacity: 0.95;
    line-height: 1.6;
}

/* Feature Box */
.feature-box {
    background: #fff;
    border-radius: 15px;
    box-shadow: 0 5px 20px rgba(0, 0, 0, 0.05);
    transition: all 0.3s ease;
    height: 100%;
}

.feature-box:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 30px rgba(139, 69, 19, 0.15);
}

.feature-icon {
    width: 70px;
    height: 70px;
    background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 1rem;
    transition: all 0.3s ease;
}

.feature-icon i {
    font-size: 2rem;
    color: #fff;
}

.feature-box:hover .feature-icon {
    transform: rotate(360deg);
}

.feature-box h5 {
    font-size: 1rem;
    font-weight: 600;
    margin-bottom: 0;
    color: var(--primary-color);
}

/* Tour Cards */
.tour-card {
    background: #fff;
    border-radius: 20px;
    overflow: hidden;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
    transition: all 0.3s ease;
    height: 100%;
    display: flex;
    flex-direction: column;
}

.tour-card:hover {
    transform: translateY(-10px);
    box-shadow: 0 20px 40px rgba(139, 69, 19, 0.2);
}

.tour-card img {
    width: 100%;
    height: 250px;
    object-fit: cover;
    transition: transform 0.5s ease;
}

.tour-card:hover img {
    transform: scale(1.1);
}

.tour-card .card-body {
    padding: 1.5rem;
    flex-grow: 1;
    display: flex;
    flex-direction: column;
}

.tour-card .card-title {
    font-size: 1.25rem;
    font-weight: 600;
    color: var(--primary-color);
    margin-bottom: 0.5rem;
}

.tour-card .card-text {
    font-size: 0.95rem;
    color: #666;
    margin-bottom: 1rem;
    flex-grow: 1;
}

.tour-duration {
    background: var(--light-bg);
    padding: 5px 10px;
    border-radius: 20px;
    font-size: 0.85rem;
    color: var(--primary-color);
}

/* Testimonial Cards */
.testimonial-card {
    background: #fff;
    border-radius: 20px;
    padding: 2rem;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
    transition: all 0.3s ease;
    height: 100%;
    display: flex;
    flex-direction: column;
}

.testimonial-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 15px 40px rgba(139, 69, 19, 0.1);
}

.testimonial-card .stars {
    color: #ffc107;
    font-size: 1rem;
    margin-bottom: 1rem;
}

.testimonial-card p {
    font-size: 0.95rem;
    line-height: 1.6;
    color: #555;
    flex-grow: 1;
    margin-bottom: 1.5rem;
    font-style: italic;
}

.testimonial-author {
    display: flex;
    align-items: center;
    gap: 1rem;
}

.author-icon {
    width: 50px;
    height: 50px;
    background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #fff;
    font-size: 1.5rem;
}

/* Custom Buttons */
.btn-custom {
    padding: 12px 30px;
    border-radius: 50px;
    font-weight: 500;
    transition: all 0.3s ease;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    font-size: 0.9rem;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
}

.btn-custom.btn-primary {
    background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
    border: none;
    color: #fff;
}

.btn-custom.btn-primary:hover {
    background: linear-gradient(135deg, var(--secondary-color), var(--primary-color));
    transform: translateY(-2px);
    box-shadow: 0 10px 25px rgba(139, 69, 19, 0.3);
}

.btn-custom.btn-outline {
    background: transparent;
    border: 2px solid #fff;
    color: #fff;
}

.btn-custom.btn-outline:hover {
    background: #fff;
    color: var(--primary-color);
    transform: translateY(-2px);
}

.btn-custom.btn-outline-primary {
    background: transparent;
    border: 2px solid var(--primary-color);
    color: var(--primary-color);
}

.btn-custom.btn-outline-primary:hover {
    background: var(--primary-color);
    color: #fff;
}

/* Why Choose Us Section */
.why-choose-section {
    background: linear-gradient(135deg, #8B4513, #DAA520);
    color: #fff;
    padding: 5rem 0;
}

.why-choose-card {
    text-align: center;
    padding: 2rem;
    background: rgba(255, 255, 255, 0.1);
    border-radius: 20px;
    backdrop-filter: blur(10px);
    transition: all 0.3s ease;
    height: 100%;
}

.why-choose-card:hover {
    background: rgba(255, 255, 255, 0.2);
    transform: translateY(-5px);
}

.why-choose-card i {
    font-size: 3rem;
    margin-bottom: 1rem;
    color: #fff;
}

.why-choose-card h5 {
    font-size: 1.25rem;
    font-weight: 600;
    margin-bottom: 0.5rem;
}

.why-choose-card p {
    font-size: 0.9rem;
    opacity: 0.9;
    margin-bottom: 0;
}

/* Mobile Responsive Styles */
@media (max-width: 576px) {
    .hero-section {
        min-height: 90vh;
    }

    .hero-content {
        padding: 15px;
    }

    .hero-content h1 {
        font-size: 1.8rem;
        margin-bottom: 1rem;
    }

    .hero-content p {
        font-size: 0.95rem;
        margin-bottom: 1.5rem;
    }

    .hero-content .btn-custom {
        display: block;
        width: 100%;
        margin: 10px 0 !important;
        padding: 12px 20px;
    }

    .feature-box {
        padding: 1rem !important;
    }

    .feature-icon {
        width: 50px;
        height: 50px;
    }

    .feature-icon i {
        font-size: 1.5rem;
    }

    .feature-box h5 {
        font-size: 0.9rem;
    }

    .tour-card img {
        height: 200px;
    }

    .tour-card .card-body {
        padding: 1.2rem;
    }

    .tour-card .card-title {
        font-size: 1.1rem;
    }

    .tour-card .card-text {
        font-size: 0.85rem;
    }

    .why-choose-card {
        padding: 1.5rem;
    }

    .why-choose-card i {
        font-size: 2.5rem;
    }

    .why-choose-card h5 {
        font-size: 1.1rem;
    }

    .testimonial-card {
        padding: 1.5rem;
    }

    h2 {
        font-size: 1.5rem;
    }

    .lead {
        font-size: 1rem;
    }
}

@media (min-width: 577px) and (max-width: 768px) {
    .hero-section {
        min-height: 80vh;
    }

    .hero-content h1 {
        font-size: 2.2rem;
    }

    .hero-content p {
        font-size: 1rem;
    }

    .hero-content .btn-custom {
        padding: 10px 20px;
        font-size: 0.85rem;
    }

    .feature-box {
        padding: 1rem !important;
    }

    .feature-icon {
        width: 60px;
        height: 60px;
    }

    .feature-icon i {
        font-size: 1.8rem;
    }

    .tour-card img {
        height: 220px;
    }

    .why-choose-card {
        padding: 1.5rem;
    }
}

@media (min-width: 769px) and (max-width: 992px) {
    .hero-section {
        min-height: 85vh;
    }

    .hero-content h1 {
        font-size: 2.8rem;
    }

    .tour-card img {
        height: 200px;
    }

    .feature-icon {
        width: 65px;
        height: 65px;
    }
}

@media (max-width: 768px) {
    .container {
        padding-left: 20px;
        padding-right: 20px;
    }

    .row.g-4 {
        --bs-gutter-y: 1rem;
    }

    section {
        padding: 3rem 0 !important;
    }

    .text-center.mb-5 {
        margin-bottom: 2rem !important;
    }

    .mt-5 {
        margin-top: 2rem !important;
    }
}

/* Landscape Mode */
@media (max-width: 768px) and (orientation: landscape) {
    .hero-section {
        min-height: 120vh;
    }

    .hero-content {
        padding: 40px 15px;
    }

    .hero-content .btn-custom {
        width: auto;
        display: inline-block;
        margin: 0 5px !important;
    }
}

/* Tablet Landscape */
@media (min-width: 992px) and (max-width: 1200px) {
    .tour-card img {
        height: 220px;
    }
}

/* High Resolution */
@media (min-width: 1400px) {
    .container {
        max-width: 1300px;
    }

    .hero-content h1 {
        font-size: 4rem;
    }

    .tour-card img {
        height: 280px;
    }
}

/* Animation Optimizations */
@media (prefers-reduced-motion: reduce) {

    .hero-content *,
    .feature-box,
    .feature-icon,
    .tour-card,
    .tour-card img,
    .why-choose-card,
    .testimonial-card,
    .btn-custom {
        transition: none;
    }

    .feature-box:hover,
    .tour-card:hover,
    .why-choose-card:hover,
    .testimonial-card:hover {
        transform: none;
    }
}

/* Loading States */
.tour-card img {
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

/* Touch Optimizations */
@media (hover: none) and (pointer: coarse) {

    .feature-box:hover,
    .tour-card:hover,
    .why-choose-card:hover,
    .testimonial-card:hover {
        transform: none;
    }

    .btn-custom {
        padding: 14px 30px;
    }
}
</style>

<!-- Hero Section -->
<section class="hero-section">
    <div class="container">
        <div class="hero-content">
            <h1 data-aos="fade-down" data-aos-duration="1000">Discover the Pearl of the Indian Ocean - Sri Lanka</h1>
            <p data-aos="fade-up" data-aos-delay="200" data-aos-duration="1000">Experience the magic of Sri Lanka -
                ancient cities, pristine
                beaches, wildlife, and warm hospitality</p>
            <div class="d-flex flex-column flex-sm-row justify-content-center gap-2 gap-sm-3" data-aos="fade-up"
                data-aos-delay="400" data-aos-duration="1000">
                <a href="tours.php" class="btn btn-custom btn-primary">
                    <i class="fas fa-search me-2"></i>Explore Tours
                </a>
                <a href="contact.php" class="btn btn-custom btn-outline">
                    <i class="fas fa-phone-alt me-2"></i>Contact Us
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Welcome Section -->
<section class="py-5" style="background: var(--light-bg);">
    <div class="container">
        <div class="row align-items-center g-4 g-lg-5">
            <div class="col-lg-6" data-aos="fade-right" data-aos-duration="1000">
                <div class="position-relative">
                    <img src="photos/hero.jpeg" alt="Sri Lanka" class="img-fluid rounded-4 shadow" loading="lazy">
                    <div class="position-absolute bottom-0 end-0 bg-white p-3 rounded-4 shadow m-3 d-none d-lg-block">
                        <i class="fas fa-medal fa-2x" style="color: var(--primary-color);"></i>
                        <p class="mb-0 small fw-bold">Award Winning</p>
                        <p class="mb-0 small">Tour Operator</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-6" data-aos="fade-left" data-aos-duration="1000">
                <h2 class="mb-4" style="color: var(--primary-color);">Welcome to Sri Lanka Paradise</h2>
                <p class="lead mb-4">Discover a land like no other, where ancient traditions meet modern luxury, and
                    pristine nature awaits at every turn.</p>
                <p class="mb-4">Sri Lanka, often called the "Pearl of the Indian Ocean," is a tropical paradise with
                    golden beaches,
                    misty mountains, ancient ruins, and incredible wildlife. Our carefully curated tours will help you
                    experience the best of what our beautiful island has to offer.</p>

                <div class="row g-3 g-md-4 mt-4">
                    <div class="col-6 col-md-3">
                        <div class="feature-box text-center p-2 p-md-3">
                            <div class="feature-icon mx-auto">
                                <i class="fas fa-umbrella-beach"></i>
                            </div>
                            <h5 class="mt-2">Pristine Beaches</h5>
                        </div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="feature-box text-center p-2 p-md-3">
                            <div class="feature-icon mx-auto">
                                <i class="fas fa-mountain"></i>
                            </div>
                            <h5 class="mt-2">Misty Mountains</h5>
                        </div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="feature-box text-center p-2 p-md-3">
                            <div class="feature-icon mx-auto">
                                <i class="fas fa-chess-board"></i>
                            </div>
                            <h5 class="mt-2">Ancient Cities</h5>
                        </div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="feature-box text-center p-2 p-md-3">
                            <div class="feature-icon mx-auto">
                                <i class="fas fa-paw"></i>
                            </div>
                            <h5 class="mt-2">Wildlife Safari</h5>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Featured Tours -->
<section class="py-5">
    <div class="container">
        <div class="text-center mb-4 mb-lg-5" data-aos="fade-up" data-aos-duration="1000">
            <h2 class="display-5 fw-bold" style="color: var(--primary-color);">Popular Tours</h2>
            <p class="lead">Hand-picked experiences for unforgettable memories</p>
        </div>

        <div class="row g-3 g-md-4">
            <?php if($featured_result && $featured_result->num_rows > 0): ?>
            <?php while($tour = $featured_result->fetch_assoc()): ?>
            <div class="col-sm-6 col-lg-4" data-aos="fade-up" data-aos-delay="<?php echo $tour['id'] * 50; ?>"
                data-aos-duration="1000">
                <div class="tour-card">
                    <div class="position-relative overflow-hidden">
                        <img src="<?php echo htmlspecialchars($tour['image_url']); ?>" class="card-img-top"
                            alt="<?php echo htmlspecialchars($tour['title']); ?>" loading="lazy"
                            onerror="this.src='assets/images/default-tour.jpg'">
                        <span
                            class="position-absolute top-0 end-0 bg-primary text-white px-2 px-md-3 py-1 py-md-2 m-2 m-md-3 rounded-pill small">
                            <i class="fas fa-tag me-1"></i>$<?php echo number_format($tour['price'], 2); ?>
                        </span>
                    </div>
                    <div class="card-body">
                        <h5 class="card-title"><?php echo htmlspecialchars($tour['title']); ?></h5>
                        <p class="card-text"><?php echo htmlspecialchars(substr($tour['description'], 0, 80)); ?>...</p>
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="tour-duration">
                                <i class="far fa-clock me-1"></i><?php echo htmlspecialchars($tour['duration']); ?>
                            </span>
                            <span class="small">
                                <i class="fas fa-users me-1"></i>Max <?php echo $tour['max_people']; ?>
                            </span>
                        </div>
                        <a href="tour-details.php?id=<?php echo $tour['id']; ?>"
                            class="btn btn-custom btn-primary w-100">View Details</a>
                    </div>
                </div>
            </div>
            <?php endwhile; ?>
            <?php else: ?>
            <div class="col-12 text-center py-5">
                <p class="text-muted">No featured tours available at the moment.</p>
            </div>
            <?php endif; ?>
        </div>

        <div class="text-center mt-4 mt-lg-5" data-aos="fade-up" data-aos-duration="1000">
            <a href="tours.php" class="btn btn-custom btn-outline-primary">
                View All Tours <i class="fas fa-arrow-right ms-2"></i>
            </a>
        </div>
    </div>
</section>

<!-- Why Choose Us -->
<section class="why-choose-section">
    <div class="container">
        <div class="text-center mb-4 mb-lg-5" data-aos="fade-up" data-aos-duration="1000">
            <h2 class="display-5 fw-bold">Why Choose Us?</h2>
            <p class="lead">Experience the best of Sri Lanka with our expert guides</p>
        </div>

        <div class="row g-3 g-md-4">
            <div class="col-6 col-md-3" data-aos="fade-up" data-aos-delay="100" data-aos-duration="1000">
                <div class="why-choose-card">
                    <i class="fas fa-check-circle"></i>
                    <h5>Expert Local Guides</h5>
                    <p class="d-none d-md-block">Knowledgeable guides who know every hidden gem</p>
                    <p class="d-block d-md-none small">Knowledgeable local guides</p>
                </div>
            </div>
            <div class="col-6 col-md-3" data-aos="fade-up" data-aos-delay="200" data-aos-duration="1000">
                <div class="why-choose-card">
                    <i class="fas fa-clock"></i>
                    <h5>24/7 Support</h5>
                    <p class="d-none d-md-block">Round-the-clock assistance during your tour</p>
                    <p class="d-block d-md-none small">Round-the-clock assistance</p>
                </div>
            </div>
            <div class="col-6 col-md-3" data-aos="fade-up" data-aos-delay="300" data-aos-duration="1000">
                <div class="why-choose-card">
                    <i class="fas fa-shield-alt"></i>
                    <h5>Best Price Guarantee</h5>
                    <p class="d-none d-md-block">Competitive prices with no hidden costs</p>
                    <p class="d-block d-md-none small">Best price guaranteed</p>
                </div>
            </div>
            <div class="col-6 col-md-3" data-aos="fade-up" data-aos-delay="400" data-aos-duration="1000">
                <div class="why-choose-card">
                    <i class="fas fa-heart"></i>
                    <h5>Customized Tours</h5>
                    <p class="d-none d-md-block">Flexible itineraries tailored to your preferences</p>
                    <p class="d-block d-md-none small">Flexible itineraries</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Testimonials -->
<section class="py-5">
    <div class="container">
        <div class="text-center mb-4 mb-lg-5" data-aos="fade-up" data-aos-duration="1000">
            <h2 class="display-5 fw-bold" style="color: var(--primary-color);">What Our Travelers Say</h2>
            <p class="lead">Real experiences from happy travelers</p>
        </div>

        <div class="row g-3 g-md-4">
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="100" data-aos-duration="1000">
                <div class="testimonial-card">
                    <div class="stars">
                        <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                        <i class="fas fa-star"></i><i class="fas fa-star"></i>
                    </div>
                    <p>"Amazing experience! The team took care of everything. Sigiriya was breathtaking and the wildlife
                        safari was unforgettable."</p>
                    <div class="testimonial-author">
                        <div class="author-icon">
                            <i class="fas fa-user"></i>
                        </div>
                        <div>
                            <h6 class="mb-0 fw-bold">John Smith</h6>
                            <small class="text-muted">United Kingdom</small>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4" data-aos="fade-up" data-aos-delay="200" data-aos-duration="1000">
                <div class="testimonial-card">
                    <div class="stars">
                        <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                        <i class="fas fa-star"></i><i class="fas fa-star"></i>
                    </div>
                    <p>"The hill country tour was magical! Train ride through tea plantations, cool climate, and
                        friendly people. Will definitely come back!"</p>
                    <div class="testimonial-author">
                        <div class="author-icon">
                            <i class="fas fa-user"></i>
                        </div>
                        <div>
                            <h6 class="mb-0 fw-bold">Sarah Johnson</h6>
                            <small class="text-muted">Australia</small>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4" data-aos="fade-up" data-aos-delay="300" data-aos-duration="1000">
                <div class="testimonial-card">
                    <div class="stars">
                        <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                        <i class="fas fa-star"></i><i class="fas fa-star"></i>
                    </div>
                    <p>"Beach tour was perfect! Mirissa and Unawatuna are paradise. Whale watching was the highlight of
                        our trip. Highly recommended!"</p>
                    <div class="testimonial-author">
                        <div class="author-icon">
                            <i class="fas fa-user"></i>
                        </div>
                        <div>
                            <h6 class="mb-0 fw-bold">Michael Chen</h6>
                            <small class="text-muted">Canada</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Call to Action -->
<section class="py-5" style="background: var(--light-bg);">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8 text-center" data-aos="zoom-in" data-aos-duration="1000">
                <h2 class="display-5 fw-bold mb-4" style="color: var(--primary-color);">Ready for Your Sri Lankan
                    Adventure?</h2>
                <p class="lead mb-4">Book your dream tour today and create memories that last a lifetime</p>
                <a href="contact.php" class="btn btn-custom btn-primary btn-lg px-5 py-3">
                    <i class="fas fa-calendar-check me-2"></i>Start Planning Now
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Optimized Scripts -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Remove loading animation after images load
    const images = document.querySelectorAll('.tour-card img');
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
            once: true,
            duration: 800
        });
    } else {
        AOS.init({
            duration: 1000,
            once: true,
            offset: 100,
            easing: 'ease-in-out'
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

// Smooth scroll for anchor links
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function(e) {
        e.preventDefault();
        const target = document.querySelector(this.getAttribute('href'));
        if (target) {
            target.scrollIntoView({
                behavior: 'smooth',
                block: 'start'
            });
        }
    });
});
</script>

<?php include 'footer.php'; ?>