<?php
require_once 'config.php';
$page_title = 'Contact Us';
include 'header.php';

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = sanitize($_POST['name']);
    $email = sanitize($_POST['email']);
    $phone = sanitize($_POST['phone']);
    $country = sanitize($_POST['country']);
    $message = sanitize($_POST['message']);
    
    $insert_query = "INSERT INTO contact_messages (name, email, phone, country, message) 
                     VALUES ('$name', '$email', '$phone', '$country', '$message')";
    
    if($conn->query($insert_query)) {
        $success = "Thank you for contacting us! We'll get back to you soon.";
    } else {
        $error = "Something went wrong. Please try again.";
    }
}
?>

<!-- Page Header -->
<section class="py-5"
    style="background: linear-gradient(135deg, var(--primary-color), var(--secondary-color)); color: #fff;">
    <div class="container text-center">
        <h1 class="display-4" data-aos="fade-down">Contact Us</h1>
        <p class="lead" data-aos="fade-up">We'd love to hear from you</p>
    </div>
</section>

<!-- Contact Section -->
<section class="py-5">
    <div class="container">
        <div class="row g-5">
            <!-- Contact Information -->
            <div class="col-lg-4" data-aos="fade-right">
                <h2 class="mb-4" style="color: var(--primary-color);">Get in Touch</h2>
                <p class="lead mb-4">Have questions about our tours? Need help planning your trip? We're here to help!
                </p>

                <div class="d-flex mb-4">
                    <div class="flex-shrink-0">
                        <div class="feature-icon" style="width: 50px; height: 50px; line-height: 50px;">
                            <i class="fas fa-map-marker-alt"></i>
                        </div>
                    </div>
                    <div class="flex-grow-1 ms-3">
                        <h5>Visit Us</h5>
                        <p class="text-muted">123 Galle Road, Colombo 03, Sri Lanka</p>
                    </div>
                </div>

                <div class="d-flex mb-4">
                    <div class="flex-shrink-0">
                        <div class="feature-icon" style="width: 50px; height: 50px; line-height: 50px;">
                            <i class="fas fa-phone"></i>
                        </div>
                    </div>
                    <div class="flex-grow-1 ms-3">
                        <h5>Call Us</h5>
                        <p class="text-muted">+94 70 347 4125<br>+94 77 123 4567 (24/7)</p>
                    </div>
                </div>

                <div class="d-flex mb-4">
                    <div class="flex-shrink-0">
                        <div class="feature-icon" style="width: 50px; height: 50px; line-height: 50px;">
                            <i class="fas fa-envelope"></i>
                        </div>
                    </div>
                    <div class="flex-grow-1 ms-3">
                        <h5>Email Us</h5>
                        <p class="text-muted">info@srilankaparadise.com<br>support@srilankaparadise.com</p>
                    </div>
                </div>

                <div class="d-flex">
                    <div class="flex-shrink-0">
                        <div class="feature-icon" style="width: 50px; height: 50px; line-height: 50px;">
                            <i class="fas fa-clock"></i>
                        </div>
                    </div>
                    <div class="flex-grow-1 ms-3">
                        <h5>Office Hours</h5>
                        <p class="text-muted">Monday - Friday: 9:00 AM - 6:00 PM<br>Saturday: 9:00 AM - 1:00 PM</p>
                    </div>
                </div>
            </div>

            <!-- Contact Form -->
            <div class="col-lg-8" data-aos="fade-left">
                <div class="card border-0 shadow-lg">
                    <div class="card-body p-5">
                        <h3 class="mb-4" style="color: var(--primary-color);">Send us a Message</h3>

                        <?php if(isset($success)): ?>
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="fas fa-check-circle me-2"></i><?php echo $success; ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                        <?php endif; ?>

                        <?php if(isset($error)): ?>
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="fas fa-exclamation-circle me-2"></i><?php echo $error; ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                        <?php endif; ?>

                        <form method="POST" action="">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label">Your Name *</label>
                                    <input type="text" name="name" class="form-control" required>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">Your Email *</label>
                                    <input type="email" name="email" class="form-control" required>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">Phone Number</label>
                                    <input type="tel" name="phone" class="form-control">
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">Country</label>
                                    <select name="country" class="form-select">
                                        <option value="">Select Country</option>
                                        <option value="USA">United States</option>
                                        <option value="UK">United Kingdom</option>
                                        <option value="Canada">Canada</option>
                                        <option value="Australia">Australia</option>
                                        <option value="Germany">Germany</option>
                                        <option value="France">France</option>
                                        <option value="Other">Other</option>
                                    </select>
                                </div>

                                <div class="col-12">
                                    <label class="form-label">Your Message *</label>
                                    <textarea name="message" rows="5" class="form-control" required></textarea>
                                </div>

                                <div class="col-12">
                                    <button type="submit" class="btn btn-custom btn-primary btn-lg">
                                        <i class="fas fa-paper-plane me-2"></i>Send Message
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Map Section -->
<section class="py-5" style="background: var(--light-bg);">
    <div class="container">
        <div class="text-center mb-4" data-aos="fade-up">
            <h2 style="color: var(--primary-color);">Find Us Here</h2>
        </div>
        <div class="ratio ratio-21x9" data-aos="fade-up">
            <iframe
                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d126743.58515032227!2d79.84808055!3d6.92707845!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3ae25b1d8b8b1b1b%3A0x8b8b1b1b8b8b1b1b!2sColombo%2C%20Sri%20Lanka!5e0!3m2!1sen!2sus!4v1620000000000!5m2!1sen!2sus"
                style="border:0;" allowfullscreen="" loading="lazy"></iframe>
        </div>
    </div>
</section>

<?php include 'footer.php'; ?>