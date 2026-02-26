<?php
require_once 'auth.php';
$page_title = 'Add New Tour';
include 'header.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = sanitize($_POST['title']);
    $slug = sanitize(strtolower(str_replace(' ', '-', $title)));
    $description = sanitize($_POST['description']);
    $duration = sanitize($_POST['duration']);
    $price = (float)$_POST['price'];
    $max_people = (int)$_POST['max_people'];
    $location = sanitize($_POST['location']);
    $image_url = sanitize($_POST['image_url']);
    $featured = isset($_POST['featured']) ? 1 : 0;

    $insert = "INSERT INTO tours (title, slug, description, duration, price, max_people, location, image_url, featured)
               VALUES ('$title', '$slug', '$description', '$duration', $price, $max_people, '$location', '$image_url', $featured)";
    if ($conn->query($insert)) {
        $tour_id = $conn->insert_id;
        if (!empty($_POST['gallery_images'])) {
            foreach ($_POST['gallery_images'] as $i => $img) {
                if (!empty($img)) {
                    $img = sanitize($img);
                    $cap = sanitize($_POST['gallery_caption'][$i] ?? '');
                    $conn->query("INSERT INTO tour_images (tour_id, image_url, caption) VALUES ($tour_id, '$img', '$cap')");
                }
            }
        }
        $_SESSION['success'] = "Tour added successfully!";
        header("Location: tours.php");
        exit();
    } else {
        $error = "Error: " . $conn->error;
    }
}
?>

<div class="admin-card">
    <div class="card-header">
        <h5>Add New Tour</h5>
        <a href="tours.php" class="btn btn-admin btn-admin-secondary"><i class="fas fa-arrow-left me-2"></i>Back</a>
    </div>
    <div class="card-body">
        <?php if (isset($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>
        <form method="POST" class="admin-form">
            <div class="row">
                <div class="col-md-8">
                    <div class="mb-3"><label class="form-label">Title *</label><input type="text" name="title"
                            class="form-control" required></div>
                    <div class="mb-3"><label class="form-label">Description *</label><textarea name="description"
                            id="summernote" class="form-control" rows="10" required></textarea></div>
                    <div class="row">
                        <div class="col-md-6 mb-3"><label class="form-label">Duration *</label><input type="text"
                                name="duration" class="form-control" placeholder="e.g., 5 Days" required></div>
                        <div class="col-md-6 mb-3"><label class="form-label">Price ($) *</label><input type="number"
                                step="0.01" name="price" class="form-control" required></div>
                        <div class="col-md-6 mb-3"><label class="form-label">Max People *</label><input type="number"
                                name="max_people" class="form-control" required></div>
                        <div class="col-md-6 mb-3"><label class="form-label">Location *</label><input type="text"
                                name="location" class="form-control" required></div>
                    </div>
                    <div class="mb-3"><label class="form-label">Featured Image URL *</label><input type="url"
                            name="image_url" id="featuredImage" class="form-control" required>
                        <div class="image-preview mt-2" id="imagePreview" style="display:none;"><img src=""
                                alt="Preview"><button type="button" class="remove-image"
                                onclick="$('#featuredImage').val('');$('#imagePreview').hide();"><i
                                    class="fas fa-times"></i></button></div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card mb-3">
                        <div class="card-header bg-light">
                            <h6 class="mb-0">Settings</h6>
                        </div>
                        <div class="card-body">
                            <div class="form-check"><input type="checkbox" name="featured" class="form-check-input"
                                    id="featured"><label class="form-check-label" for="featured">Mark as
                                    Featured</label></div>
                        </div>
                    </div>
                    <div class="card">
                        <div class="card-header bg-light">
                            <h6 class="mb-0">Gallery Images</h6>
                        </div>
                        <div class="card-body">
                            <div id="galleryContainer"></div>
                            <button type="button" class="btn btn-sm btn-outline-primary w-100" onclick="addGallery()"><i
                                    class="fas fa-plus me-2"></i>Add Image</button>
                        </div>
                    </div>
                </div>
            </div>
            <hr>
            <div class="text-end"><button type="reset" class="btn btn-secondary me-2">Reset</button><button
                    type="submit" class="btn btn-admin btn-admin-success"><i class="fas fa-save me-2"></i>Save
                    Tour</button></div>
        </form>
    </div>
</div>

<script>
$(document).ready(function() {
    $('#summernote').summernote({
        height: 300
    });
    $('#featuredImage').on('input', function() {
        let url = $(this).val();
        if (url) {
            $('#imagePreview img').attr('src', url);
            $('#imagePreview').show();
        } else $('#imagePreview').hide();
    });
});
let galleryCount = 0;

function addGallery() {
    galleryCount++;
    let html = `<div class="gallery-item mb-3" id="gallery-${galleryCount}">
        <div class="input-group">
            <input type="url" name="gallery_images[]" class="form-control form-control-sm" placeholder="Image URL" required>
            <button type="button" class="btn btn-sm btn-danger" onclick="$('#gallery-${galleryCount}').remove()"><i class="fas fa-times"></i></button>
        </div>
        <input type="text" name="gallery_caption[]" class="form-control form-control-sm mt-1" placeholder="Caption (optional)">
    </div>`;
    $('#galleryContainer').append(html);
}
</script>

<?php include 'footer.php'; ?>