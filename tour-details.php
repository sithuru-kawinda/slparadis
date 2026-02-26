<?php
require_once 'config.php';
$page_title = 'Tour Details';
include 'header.php';

$tour_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Fetch tour details
$tour_query = "SELECT * FROM tours WHERE id = $tour_id";
$tour_result = $conn->query($tour_query);

if($tour_result && $tour_result->num_rows > 0) {
    $tour = $tour_result->fetch_assoc();
} else {
    redirect('tours.php');
}

// Handle booking
if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['book_tour'])) {
    if(!isLoggedIn()) {
        redirect('login.php?redirect=tour-details.php?id=' . $tour_id);
    }
    
    $num_people = (int)$_POST['num_people'];
    $booking_date = sanitize($_POST['booking_date']);
    $special_requests = sanitize($_POST['special_requests']);
    $total_price = $tour['price'] * $num_people;
    
    $booking_query = "INSERT INTO bookings (user_id, tour_id, booking_date, num_people, total_price, special_requests) 
                      VALUES ({$_SESSION['user_id']}, $tour_id, '$booking_date', $num_people, $total_price, '$special_requests')";
    
    if($conn->query($booking_query)) {
        $booking_success = "Your booking has been received! We'll confirm shortly.";
    } else {
        $booking_error = "Booking failed. Please try again.";
    }
}
?>

<!-- Tour Details -->
<section class="py-5">
    <div class="container">
        <div class="row">
            <div class="col-lg-8" data-aos="fade-right">
                <!-- Tour Images -->
                <div class="mb-4">
                    <img src="<?php echo $tour['image_url']; ?>" class="img-fluid rounded-4 shadow"
                        alt="<?php echo $tour['title']; ?>">
                </div>

                <!-- Tour Info -->
                <h1 class="mb-3" style="color: var(--primary-color);"><?php echo $tour['title']; ?></h1>

                <div class="d-flex flex-wrap gap-3 mb-4">
                    <span class="badge bg-primary"><i
                            class="far fa-clock me-1"></i><?php echo $tour['duration']; ?></span>
                    <span class="badge bg-success"><i class="fas fa-users me-1"></i>Max
                        <?php echo $tour['max_people']; ?> people</span>
                    <span class="badge bg-info"><i
                            class="fas fa-map-marker-alt me-1"></i><?php echo $tour['location']; ?></span>
                </div>

                <div class="mb-4">
                    <h3>About This Tour</h3>
                    <p class="lead"><?php echo $tour['description']; ?></p>
                </div>

                <!-- Highlights -->
                <div class="mb-4">
                    <h3>Tour Highlights</h3>
                    <ul class="list-unstyled">
                        <li class="mb-2"><i class="fas fa-check-circle text-success me-2"></i>Expert local guide</li>
                        <li class="mb-2"><i class="fas fa-check-circle text-success me-2"></i>All transportation
                            included</li>
                        <li class="mb-2"><i class="fas fa-check-circle text-success me-2"></i>Hotel pickup and drop-off
                        </li>
                        <li class="mb-2"><i class="fas fa-check-circle text-success me-2"></i>Breakfast and lunch
                            included</li>
                        <li class="mb-2"><i class="fas fa-check-circle text-success me-2"></i>Free cancellation up to 7
                            days before</li>
                    </ul>
                </div>

                <!-- Itinerary -->
                <div class="mb-4">
                    <h3>Itinerary</h3>
                    <div class="accordion" id="itineraryAccordion">
                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#day1">
                                    Day 1: Arrival & Welcome
                                </button>
                            </h2>
                            <div id="day1" class="accordion-collapse collapse show"
                                data-bs-parent="#itineraryAccordion">
                                <div class="accordion-body">
                                    Arrival at airport, transfer to hotel, welcome dinner with cultural show.
                                </div>
                            </div>
                        </div>
                        <!-- Add more days based on tour duration -->
                    </div>
                </div>
            </div>

            <div class="col-lg-4" data-aos="fade-left">
                <!-- Booking Card -->
                <div class="card border-0 shadow-lg sticky-top" style="top: 100px;">
                    <div class="card-body p-4">
                        <div class="text-center mb-4">
                            <h2 class="tour-price">$<?php echo $tour['price']; ?></h2>
                            <p class="text-muted">per person</p>
                        </div>

                        <?php if(isset($booking_success)): ?>
                        <div class="alert alert-success"><?php echo $booking_success; ?></div>
                        <?php endif; ?>

                        <?php if(isset($booking_error)): ?>
                        <div class="alert alert-danger"><?php echo $booking_error; ?></div>
                        <?php endif; ?>

                        <form method="POST" action="">
                            <div class="mb-3">
                                <label class="form-label">Choose Date</label>
                                <input type="date" name="booking_date" class="form-control"
                                    min="<?php echo date('Y-m-d', strtotime('+1 day')); ?>" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Number of People</label>
                                <select name="num_people" class="form-select" required>
                                    <?php for($i = 1; $i <= $tour['max_people']; $i++): ?>
                                    <option value="<?php echo $i; ?>"><?php echo $i; ?>
                                        person<?php echo $i > 1 ? 's' : ''; ?></option>
                                    <?php endfor; ?>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Special Requests</label>
                                <textarea name="special_requests" rows="3" class="form-control"
                                    placeholder="Any dietary requirements or special needs?"></textarea>
                            </div>

                            <div class="mb-3">
                                <div class="d-flex justify-content-between">
                                    <span>Total Price:</span>
                                    <span class="h4" id="totalPrice">$<?php echo $tour['price']; ?></span>
                                </div>
                            </div>

                            <button type="submit" name="book_tour" class="btn btn-custom btn-primary w-100 btn-lg">
                                <?php echo isLoggedIn() ? 'Book Now' : 'Login to Book'; ?>
                                <i class="fas fa-arrow-right ms-2"></i>
                            </button>
                        </form>

                        <hr class="my-4">

                        <div class="text-center">
                            <p class="mb-2"><i class="fas fa-shield-alt text-primary me-2"></i>Secure Booking</p>
                            <p class="mb-0"><i class="fas fa-credit-card text-primary me-2"></i>Pay on Arrival</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Related Tours -->
<section class="py-5" style="background: var(--light-bg);">
    <div class="container">
        <h2 class="text-center mb-5" style="color: var(--primary-color);" data-aos="fade-up">You Might Also Like</h2>

        <div class="row g-4">
            <?php
            $related_query = "SELECT * FROM tours WHERE id != $tour_id AND location LIKE '%{$tour['location']}%' LIMIT 3";
            $related_result = $conn->query($related_query);
            
            if($related_result && $related_result->num_rows > 0):
                while($related = $related_result->fetch_assoc()):
            ?>
            <div class="col-md-4" data-aos="fade-up">
                <div class="tour-card">
                    <img src="<?php echo $related['image_url']; ?>" class="card-img-top"
                        alt="<?php echo $related['title']; ?>">
                    <div class="card-body">
                        <h5 class="card-title"><?php echo $related['title']; ?></h5>
                        <p class="card-text text-muted"><?php echo substr($related['description'], 0, 60); ?>...</p>
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="tour-price">$<?php echo $related['price']; ?></span>
                            <a href="tour-details.php?id=<?php echo $related['id']; ?>"
                                class="btn btn-custom btn-primary">View</a>
                        </div>
                    </div>
                </div>
            </div>
            <?php 
                endwhile;
            endif; 
            ?>
        </div>
    </div>
</section>

<script>
// Update total price when number of people changes
document.querySelector('select[name="num_people"]').addEventListener('change', function() {
    const price = <?php echo $tour['price']; ?>;
    const people = this.value;
    document.getElementById('totalPrice').textContent = '$' + (price * people);
});
</script>

<?php include 'footer.php'; ?>