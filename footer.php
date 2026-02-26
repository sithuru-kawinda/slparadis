    <!-- Footer -->
    <footer>
        <div class="container">
            <div class="row g-4">
                <div class="col-md-4" data-aos="fade-up">
                    <h5><i class="fas fa-palm-tree me-2"></i>Sri Lanka Paradise</h5>
                    <p>Experience the magic of Sri Lanka with our carefully crafted tours. From ancient cities to
                        pristine beaches, discover the pearl of the Indian Ocean.</p>
                    <div class="social-icons mt-3">
                        <a href="#"><i class="fab fa-facebook-f"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        <a href="#"><i class="fab fa-youtube"></i></a>
                    </div>
                </div>

                <div class="col-md-2" data-aos="fade-up" data-aos-delay="100">
                    <h5>Quick Links</h5>
                    <ul class="footer-links">
                        <li><a href="index.php"><i class="fas fa-chevron-right me-2"></i>Home</a></li>
                        <li><a href="tours.php"><i class="fas fa-chevron-right me-2"></i>Tours</a></li>
                        <li><a href="about.php"><i class="fas fa-chevron-right me-2"></i>About Us</a></li>
                        <li><a href="contact.php"><i class="fas fa-chevron-right me-2"></i>Contact</a></li>
                        <li><a href="privacy.php"><i class="fas fa-chevron-right me-2"></i>Privacy Policy</a></li>
                    </ul>
                </div>

                <div class="col-md-3" data-aos="fade-up" data-aos-delay="200">
                    <h5>Popular Destinations</h5>
                    <ul class="footer-links">
                        <li><a href="#"><i class="fas fa-chevron-right me-2"></i>Sigiriya Rock</a></li>
                        <li><a href="#"><i class="fas fa-chevron-right me-2"></i>Kandy Temple</a></li>
                        <li><a href="#"><i class="fas fa-chevron-right me-2"></i>Ella Gap</a></li>
                        <li><a href="#"><i class="fas fa-chevron-right me-2"></i>Mirissa Beach</a></li>
                        <li><a href="#"><i class="fas fa-chevron-right me-2"></i>Yala National Park</a></li>
                    </ul>
                </div>

                <div class="col-md-3" data-aos="fade-up" data-aos-delay="300">
                    <h5>Newsletter</h5>
                    <p>Subscribe for travel tips and exclusive offers!</p>
                    <form action="subscribe.php" method="POST" class="newsletter-form">
                        <div class="input-group">
                            <input type="email" name="email" class="form-control" placeholder="Your Email" required>
                            <button class="btn btn-custom btn-primary" type="submit"><i
                                    class="fas fa-paper-plane"></i></button>
                        </div>
                    </form>
                    <div class="mt-3">
                        <p><i class="fas fa-phone me-2"></i>+94 70 34 125</p>
                        <p><i class="fas fa-envelope me-2"></i>info@srilankaparadise.com</p>
                    </div>
                </div>
            </div>

            <hr class="mt-4" style="background: rgba(255,255,255,0.1);">

            <div class="text-center mt-3">
                <p class="mb-0">&copy; <?php echo date('Y'); ?> Sri Lanka Paradise Travel. All rights reserved. |
                    Designed with <i class="fas fa-heart text-danger"></i> for Sri Lanka</p>
            </div>
        </div>
    </footer>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>

    <script>
// Initialize AOS
AOS.init({
    duration: 1000,
    once: true
});

// Navbar scroll effect
window.addEventListener('scroll', function() {
    if (window.scrollY > 50) {
        document.querySelector('.navbar').classList.add('scrolled');
    } else {
        document.querySelector('.navbar').classList.remove('scrolled');
    }
});

// Smooth scroll
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function(e) {
        e.preventDefault();
        document.querySelector(this.getAttribute('href')).scrollIntoView({
            behavior: 'smooth'
        });
    });
});
    </script>
    </body>

    </html>