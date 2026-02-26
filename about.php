<?php
require_once 'config.php';
$page_title = 'About Us';
include 'header.php';
?>

<!-- Page Header -->
<section class="py-5"
    style="background: linear-gradient(135deg, var(--primary-color), var(--secondary-color)); color: #fff;">
    <div class="container text-center">
        <h1 class="display-4" data-aos="fade-down">About Sri Lanka Paradise</h1>
        <p class="lead" data-aos="fade-up">Your trusted partner for unforgettable Sri Lankan experiences</p>
    </div>
</section>

<!-- Our Story -->
<section class="py-5">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6" data-aos="fade-right">
                <h2 class="mb-4" style="color: var(--primary-color);">Our Story</h2>
                <p class="lead">Founded in 2010, Sri Lanka Paradise Travel has been dedicated to showcasing the beauty
                    and culture of our island nation to the world.</p>
                <p>What started as a small group of passionate local guides has grown into a premier travel company,
                    trusted by thousands of travelers from around the globe. Our deep-rooted love for Sri Lanka and its
                    rich heritage drives us to create authentic experiences that go beyond typical tourist attractions.
                </p>
                <p>We believe in sustainable tourism that benefits local communities while preserving our natural and
                    cultural treasures for future generations.</p>

                <div class="row mt-4">
                    <div class="col-6">
                        <div class="text-center p-3 bg-light rounded-3">
                            <h3 class="text-primary">5000+</h3>
                            <p>Happy Travelers</p>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="text-center p-3 bg-light rounded-3">
                            <h3 class="text-primary">50+</h3>
                            <p>Expert Guides</p>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="text-center p-3 bg-light rounded-3">
                            <h3 class="text-primary">100+</h3>
                            <p>Tours Completed</p>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="text-center p-3 bg-light rounded-3">
                            <h3 class="text-primary">15+</h3>
                            <p>Years Experience</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6" data-aos="fade-left">
                <img src="photos/about.png" alt="About Sri Lanka" class="img-fluid rounded-4 shadow">
            </div>
        </div>
    </div>
</section>

<!-- Our Values -->
<section class="py-5" style="background: var(--light-bg);">
    <div class="container">
        <div class="text-center mb-5" data-aos="fade-up">
            <h2 style="color: var(--primary-color);">Our Core Values</h2>
            <p class="lead">What makes us different</p>
        </div>

        <div class="row g-4">
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="100">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-body text-center p-4">
                        <div class="feature-icon mx-auto mb-3">
                            <i class="fas fa-heart"></i>
                        </div>
                        <h4>Passion</h4>
                        <p class="text-muted">We're passionate about sharing the beauty of Sri Lanka and creating
                            memorable experiences for our guests.</p>
                    </div>
                </div>
            </div>

            <div class="col-md-4" data-aos="fade-up" data-aos-delay="200">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-body text-center p-4">
                        <div class="feature-icon mx-auto mb-3">
                            <i class="fas fa-hand-holding-heart"></i>
                        </div>
                        <h4>Authenticity</h4>
                        <p class="text-muted">We provide genuine experiences that connect travelers with local culture,
                            traditions, and people.</p>
                    </div>
                </div>
            </div>

            <div class="col-md-4" data-aos="fade-up" data-aos-delay="300">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-body text-center p-4">
                        <div class="feature-icon mx-auto mb-3">
                            <i class="fas fa-leaf"></i>
                        </div>
                        <h4>Sustainability</h4>
                        <p class="text-muted">We're committed to responsible tourism that protects our environment and
                            supports local communities.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Our Team -->
<section class="py-5">
    <div class="container">
        <div class="text-center mb-5" data-aos="fade-up">
            <h2 style="color: var(--primary-color);">Meet Our Team</h2>
            <p class="lead">Dedicated professionals ready to serve you</p>
        </div>

        <div class="row g-4">
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="100">
                <div class="card border-0 shadow-sm text-center">
                    <img src="data:image/jpeg;base64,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"
                        class="card-img-top rounded-circle mx-auto mt-4"
                        style="width: 150px; height: 150px; object-fit: cover;" alt="Team Member">
                    <div class="card-body">
                        <h5>Nuwan Perera</h5>
                        <p class="text-primary">Founder & CEO</p>
                        <p class="text-muted">With over 15 years of experience in tourism, Nuwan leads our team with
                            passion and expertise.</p>
                        <div class="social-icons">
                            <a href="#"><i class="fab fa-linkedin-in"></i></a>
                            <a href="#"><i class="fab fa-twitter"></i></a>
                            <a href="#"><i class="fab fa-facebook-f"></i></a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4" data-aos="fade-up" data-aos-delay="200">
                <div class="card border-0 shadow-sm text-center">
                    <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSosv87M3KqkCvbORojbz2aRna4ImFPsyVTgzbPnyMicA&s"
                        class="card-img-top rounded-circle mx-auto mt-4"
                        style="width: 150px; height: 150px; object-fit: cover;" alt="Team Member">
                    <div class="card-body">
                        <h5>Kamala Silva</h5>
                        <p class="text-primary">Head of Operations</p>
                        <p class="text-muted">Kamala ensures every tour runs smoothly and exceeds our guests'
                            expectations.</p>
                        <div class="social-icons">
                            <a href="#"><i class="fab fa-linkedin-in"></i></a>
                            <a href="#"><i class="fab fa-twitter"></i></a>
                            <a href="#"><i class="fab fa-facebook-f"></i></a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4" data-aos="fade-up" data-aos-delay="300">
                <div class="card border-0 shadow-sm text-center">
                    <img src="https://dineshan.com/wp-content/uploads/2020/06/Dineshan-image.jpg"
                        class="card-img-top rounded-circle mx-auto mt-4"
                        style="width: 150px; height: 150px; object-fit: cover;" alt="Team Member">
                    <div class="card-body">
                        <h5>Ruwan Fernando</h5>
                        <p class="text-primary">Senior Tour Guide</p>
                        <p class="text-muted">Ruwan's knowledge of Sri Lankan history and culture makes every tour
                            educational and fun.</p>
                        <div class="social-icons">
                            <a href="#"><i class="fab fa-linkedin-in"></i></a>
                            <a href="#"><i class="fab fa-twitter"></i></a>
                            <a href="#"><i class="fab fa-facebook-f"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'footer.php'; ?>