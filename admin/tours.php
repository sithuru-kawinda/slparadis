<?php
require_once 'auth.php';
$page_title = 'Tours Management';
include 'header.php';

// Handle deletion via GET
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $conn->query("DELETE FROM tour_images WHERE tour_id = $id");
    if ($conn->query("DELETE FROM tours WHERE id = $id")) {
        $_SESSION['success'] = "Tour deleted successfully";
    } else {
        $_SESSION['error'] = "Failed to delete tour";
    }
    header("Location: tours.php");
    exit();
}

$tours = $conn->query("SELECT * FROM tours ORDER BY created_at DESC");
?>

<div class="admin-card">
    <div class="card-header">
        <h5>All Tours</h5>
        <a href="add-tour.php" class="btn btn-admin btn-admin-success"><i class="fas fa-plus me-2"></i>Add New Tour</a>
    </div>
    <div class="card-body p-0">
        <table class="admin-table" id="toursTable">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Image</th>
                    <th>Title</th>
                    <th>Duration</th>
                    <th>Price ($)</th>
                    <th>Location</th>
                    <th>Featured</th>
                    <th>Created</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while($t = $tours->fetch_assoc()): ?>
                <tr>
                    <td>#<?php echo $t['id']; ?></td>
                    <td><img src="<?php echo $t['image_url']; ?>" alt="<?php echo $t['title']; ?>"></td>
                    <td><?php echo $t['title']; ?></td>
                    <td><?php echo $t['duration']; ?></td>
                    <td>$<?php echo number_format($t['price'],2); ?></td>
                    <td><?php echo $t['location']; ?></td>
                    <td><?php echo $t['featured'] ? '<span class="badge bg-success">Yes</span>' : '<span class="badge bg-secondary">No</span>'; ?>
                    </td>
                    <td><?php echo date('M d, Y', strtotime($t['created_at'])); ?></td>
                    <td>
                        <div class="btn-group">
                            <a href="edit-tour.php?id=<?php echo $t['id']; ?>" class="btn btn-sm btn-info text-white"
                                title="Edit"><i class="fas fa-edit"></i></a>
                            <a href="view-tour.php?id=<?php echo $t['id']; ?>" class="btn btn-sm btn-success"
                                title="View"><i class="fas fa-eye"></i></a>
                            <a href="?delete=<?php echo $t['id']; ?>" class="btn btn-sm btn-danger" title="Delete"
                                onclick="return confirm('Delete this tour?')"><i class="fas fa-trash"></i></a>
                        </div>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
$(document).ready(function() {
    $('#toursTable').DataTable({
        order: [
            [0, 'desc']
        ],
        pageLength: 25
    });
});
</script>

<?php include 'footer.php'; ?>