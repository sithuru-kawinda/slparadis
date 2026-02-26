<?php
require_once 'auth.php';
$page_title = 'View Tour';
include 'header.php';

$id = (int)$_GET['id'];
$tour = $conn->query("SELECT t.*, (SELECT COUNT(*) FROM bookings WHERE tour_id=t.id) as total_bookings,
                      (SELECT SUM(num_people) FROM bookings WHERE tour_id=t.id) as total_people
                      FROM tours t WHERE t.id=$id")->fetch_assoc();
if (!$tour) { $_SESSION['error'] = "Tour not found"; header("Location: tours.php"); exit(); }

$gallery = $conn->query("SELECT * FROM tour_images WHERE tour_id=$id");
$bookings = $conn->query("SELECT b.*, u.full_name, u.email, u.country FROM bookings b JOIN users u ON b.user_id=u.id WHERE b.tour_id=$id ORDER BY b.created_at DESC LIMIT 10");
?>

<div class="row">
    <div class="col-md-8">
        <div class="admin-card">
            <div class="card-header">
                <h5><?php echo $tour['title']; ?></h5>
                <div><a href="edit-tour.php?id=<?php echo $id; ?>" class="btn btn-sm btn-info text-white"><i
                            class="fas fa-edit me-2"></i>Edit</a><a href="tours.php"
                        class="btn btn-sm btn-secondary ms-2"><i class="fas fa-arrow-left me-2"></i>Back</a></div>
            </div>
            <div class="card-body">
                <div class="text-center mb-4"><img src="<?php echo $tour['image_url']; ?>" class="img-fluid rounded"
                        style="max-height:400px;"></div>
                <div class="row g-3 mb-4">
                    <div class="col-md-3">
                        <div class="p-3 bg-light rounded text-center"><i class="fas fa-clock text-primary mb-2"></i>
                            <h6>Duration</h6>
                            <p class="fw-bold"><?php echo $tour['duration']; ?></p>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="p-3 bg-light rounded text-center"><i class="fas fa-tag text-success mb-2"></i>
                            <h6>Price</h6>
                            <p class="fw-bold">$<?php echo number_format($tour['price'],2); ?></p>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="p-3 bg-light rounded text-center"><i class="fas fa-users text-info mb-2"></i>
                            <h6>Max People</h6>
                            <p class="fw-bold"><?php echo $tour['max_people']; ?></p>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="p-3 bg-light rounded text-center"><i
                                class="fas fa-map-marker-alt text-danger mb-2"></i>
                            <h6>Location</h6>
                            <p class="fw-bold"><?php echo $tour['location']; ?></p>
                        </div>
                    </div>
                </div>
                <h6 class="fw-bold mb-3">Description</h6>
                <div class="mb-4"><?php echo nl2br($tour['description']); ?></div>
                <?php if ($gallery->num_rows): ?>
                <h6 class="fw-bold mb-3">Gallery</h6>
                <div class="row g-3"><?php while($g = $gallery->fetch_assoc()): ?><div class="col-md-3"><img
                            src="<?php echo $g['image_url']; ?>"
                            class="img-fluid rounded"><?php if($g['caption']) echo "<p class='small text-muted mt-1'>{$g['caption']}</p>"; ?>
                    </div><?php endwhile; ?></div>
                <?php endif; ?>
            </div>
        </div>
        <div class="admin-card mt-4">
            <div class="card-header">
                <h5>Recent Bookings</h5><a href="bookings.php?tour=<?php echo $id; ?>"
                    class="btn btn-sm btn-primary">View All</a>
            </div>
            <div class="card-body p-0">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>Customer</th>
                            <th>Email</th>
                            <th>Country</th>
                            <th>Date</th>
                            <th>People</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($b = $bookings->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo $b['full_name']; ?></td>
                            <td><?php echo $b['email']; ?></td>
                            <td><?php echo $b['country']; ?></td>
                            <td><?php echo date('M d, Y', strtotime($b['booking_date'])); ?></td>
                            <td><?php echo $b['num_people']; ?></td>
                            <td><span
                                    class="badge-status badge-<?php echo $b['status']; ?>"><?php echo ucfirst($b['status']); ?></span>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="admin-card">
            <div class="card-header">
                <h5>Statistics</h5>
            </div>
            <div class="card-body">
                <div class="mb-3"><label class="text-muted">Total Bookings</label>
                    <h3><?php echo $tour['total_bookings']??0; ?></h3>
                </div>
                <div class="mb-3"><label class="text-muted">Total Travelers</label>
                    <h3><?php echo $tour['total_people']??0; ?></h3>
                </div>
                <div class="mb-3"><label class="text-muted">Added</label>
                    <p><?php echo date('F d, Y', strtotime($tour['created_at'])); ?></p>
                </div>
            </div>
        </div>
        <div class="admin-card mt-4">
            <div class="card-header">
                <h5>Quick Actions</h5>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2"><a href="edit-tour.php?id=<?php echo $id; ?>"
                        class="btn btn-info text-white"><i class="fas fa-edit me-2"></i>Edit Tour</a><a
                        href="bookings.php?tour=<?php echo $id; ?>" class="btn btn-primary"><i
                            class="fas fa-calendar-check me-2"></i>View Bookings</a><a href="?delete=<?php echo $id; ?>"
                        class="btn btn-danger" onclick="return confirm('Delete this tour?')"><i
                            class="fas fa-trash me-2"></i>Delete</a></div>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>