<?php
require_once 'config.php';
$page_title = 'Tours';
include 'header.php';

// Pagination
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$limit = 9;
$offset = ($page - 1) * $limit;

// Get total tours
$total_query = "SELECT COUNT(*) as count FROM tours";
$total_result = $conn->query($total_query);
$total_tours = $total_result->fetch_assoc()['count'];
$total_pages = ceil($total_tours / $limit);

// Fetch tours
$tours_query = "SELECT * FROM tours ORDER BY featured DESC, created_at DESC LIMIT $limit OFFSET $offset";
$tours_result = $conn->query($tours_query);
?>

<!-- Page Header -->
<section class="py-5"
    style="background: linear-gradient(135deg, var(--primary-color), var(--secondary-color)); color: #fff;">
    <div class="container text-center">
        <h1 class="display-4" data-aos="fade-down">Our Tours</h1>
        <p class="lead" data-aos="fade-up">Discover the best experiences Sri Lanka has to offer</p>
    </div>
</section>

<!-- Tours Grid -->
<section class="py-5">
    <div class="container">
        <!-- Filters -->
        <div class="row mb-4" data-aos="fade-up">
            <div class="col-md-12">
                <div class="card p-3">
                    <form method="GET" class="row g-3">
                        <div class="col-md-4">
                            <input type="text" name="search" class="form-control" placeholder="Search tours..."
                                value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>">
                        </div>
                        <div class="col-md-3">
                            <select name="duration" class="form-select">
                                <option value="">Any Duration</option>
                                <option value="1-3">1-3 Days</option>
                                <option value="4-6">4-6 Days</option>
                                <option value="7+">7+ Days</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <select name="sort" class="form-select">
                                <option value="newest">Newest First</option>
                                <option value="price_low">Price: Low to High</option>
                                <option value="price_high">Price: High to Low</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <button type="submit" class="btn btn-custom btn-primary w-100">
                                <i class="fas fa-search"></i> Filter
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Tours -->
        <div class="row g-4">
            <?php if($tours_result && $tours_result->num_rows > 0): ?>
            <?php while($tour = $tours_result->fetch_assoc()): ?>
            <div class="col-md-6 col-lg-4" data-aos="fade-up">
                <div class="tour-card">
                    <div class="position-relative overflow-hidden">
                        <img src="<?php echo $tour['image_url']; ?>" class="card-img-top"
                            alt="<?php echo $tour['title']; ?>">
                        <?php if($tour['featured']): ?>
                        <span class="position-absolute top-0 start-0 bg-warning text-dark px-3 py-2 m-3 rounded-pill">
                            <i class="fas fa-star me-1"></i>Featured
                        </span>
                        <?php endif; ?>
                        <span class="position-absolute top-0 end-0 bg-primary text-white px-3 py-2 m-3 rounded-pill">
                            $<?php echo $tour['price']; ?>
                        </span>
                    </div>
                    <div class="card-body">
                        <h5 class="card-title"><?php echo $tour['title']; ?></h5>
                        <p class="card-text text-muted"><?php echo substr($tour['description'], 0, 100); ?>...</p>
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="tour-duration">
                                <i class="far fa-clock me-1"></i><?php echo $tour['duration']; ?>
                            </span>
                            <span>
                                <i class="fas fa-users me-1"></i>Max <?php echo $tour['max_people']; ?>
                            </span>
                            <span>
                                <i class="fas fa-map-marker-alt me-1"></i><?php echo $tour['location']; ?>
                            </span>
                        </div>
                        <a href="tour-details.php?id=<?php echo $tour['id']; ?>"
                            class="btn btn-custom btn-primary w-100">
                            View Details <i class="fas fa-arrow-right ms-2"></i>
                        </a>
                    </div>
                </div>
            </div>
            <?php endwhile; ?>
            <?php else: ?>
            <div class="col-12 text-center py-5">
                <i class="fas fa-search fa-4x text-muted mb-3"></i>
                <h3>No tours found</h3>
                <p>Try adjusting your search filters</p>
            </div>
            <?php endif; ?>
        </div>

        <!-- Pagination -->
        <?php if($total_pages > 1): ?>
        <nav class="mt-5" data-aos="fade-up">
            <ul class="pagination justify-content-center">
                <li class="page-item <?php echo $page <= 1 ? 'disabled' : ''; ?>">
                    <a class="page-link" href="?page=<?php echo $page-1; ?>" tabindex="-1">Previous</a>
                </li>

                <?php for($i = 1; $i <= $total_pages; $i++): ?>
                <li class="page-item <?php echo $i == $page ? 'active' : ''; ?>">
                    <a class="page-link" href="?page=<?php echo $i; ?>"><?php echo $i; ?></a>
                </li>
                <?php endfor; ?>

                <li class="page-item <?php echo $page >= $total_pages ? 'disabled' : ''; ?>">
                    <a class="page-link" href="?page=<?php echo $page+1; ?>">Next</a>
                </li>
            </ul>
        </nav>
        <?php endif; ?>
    </div>
</section>

<?php include 'footer.php'; ?>