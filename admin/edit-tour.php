<?php
require_once 'auth.php';
$page_title = 'Edit Tour';
include 'header.php';

$id = (int)$_GET['id'];
$tour = $conn->query("SELECT * FROM tours WHERE id = $id")->fetch_assoc();
if (!$tour) { 
    $_SESSION['error'] = "Tour not found"; 
    header("Location: tours.php"); 
    exit(); 
}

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

    $update = "UPDATE tours SET title='$title', slug='$slug', description='$description', duration='$duration',
               price=$price, max_people=$max_people, location='$location', image_url='$image_url', featured=$featured WHERE id=$id";
    if ($conn->query($update)) {
        $conn->query("DELETE FROM tour_images WHERE tour_id = $id");
        if (!empty($_POST['gallery_images'])) {
            foreach ($_POST['gallery_images'] as $i => $img) {
                if (!empty($img)) {
                    $img = sanitize($img);
                    $cap = sanitize($_POST['gallery_caption'][$i] ?? '');
                    $conn->query("INSERT INTO tour_images (tour_id, image_url, caption) VALUES ($id, '$img', '$cap')");
                }
            }
        }
        $_SESSION['success'] = "Tour updated successfully!";
        header("Location: tours.php");
        exit();
    } else {
        $error = "Error: " . $conn->error;
    }
}

$gallery = $conn->query("SELECT * FROM tour_images WHERE tour_id = $id");
?>

<!-- Enhanced Responsive Admin Styles -->
<style>
:root {
    --admin-primary: #8B4513;
    --admin-secondary: #DAA520;
    --admin-success: #27ae60;
    --admin-info: #3498db;
    --admin-warning: #f39c12;
    --admin-danger: #e74c3c;
    --admin-dark: #2c3e50;
    --admin-light: #f8f9fa;
    --gradient-primary: linear-gradient(135deg, #8B4513, #DAA520);
}

/* Admin Container */
.admin-wrapper {
    padding: 1rem;
    min-height: 100vh;
    background: #f4f6f9;
}

.admin-card {
    background: #fff;
    border-radius: 20px;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
    overflow: hidden;
    margin-bottom: 2rem;
    width: 100%;
    border: 1px solid rgba(0, 0, 0, 0.05);
}

.admin-card .card-header {
    background: var(--gradient-primary);
    color: #fff;
    padding: 1.25rem 1.5rem;
    display: flex;
    flex-direction: column;
    gap: 1rem;
    align-items: flex-start;
    border-bottom: none;
}

.admin-card .card-header h5 {
    margin: 0;
    font-size: 1.5rem;
    font-weight: 600;
    display: flex;
    align-items: center;
    gap: 10px;
    word-break: break-word;
}

.admin-card .card-header h5 i {
    font-size: 1.8rem;
    flex-shrink: 0;
}

.admin-card .card-body {
    padding: 1.5rem;
}

/* Form Styles */
.admin-form {
    width: 100%;
}

.admin-form .form-label {
    font-weight: 600;
    color: var(--admin-dark);
    margin-bottom: 0.5rem;
    font-size: 0.95rem;
    display: flex;
    align-items: center;
    gap: 5px;
}

.admin-form .form-label i {
    color: var(--admin-primary);
    font-size: 1rem;
}

.admin-form .form-control {
    border: 2px solid #e9ecef;
    border-radius: 12px;
    padding: 0.75rem 1rem;
    font-size: 1rem;
    transition: all 0.3s ease;
    width: 100%;
    background: #fff;
}

.admin-form .form-control:focus {
    border-color: var(--admin-primary);
    box-shadow: 0 0 0 0.2rem rgba(139, 69, 19, 0.25);
    outline: none;
}

.admin-form .form-control::placeholder {
    color: #adb5bd;
    font-size: 0.95rem;
}

/* Image Preview */
.image-preview {
    position: relative;
    margin-top: 1rem;
    border-radius: 12px;
    overflow: hidden;
    border: 3px solid #e9ecef;
    max-width: 100%;
    height: auto;
    background: #f8f9fa;
}

.image-preview img {
    width: 100%;
    height: auto;
    max-height: 250px;
    object-fit: contain;
    display: block;
    background: #f8f9fa;
}

.image-preview .remove-image {
    position: absolute;
    top: 10px;
    right: 10px;
    background: rgba(220, 53, 69, 0.9);
    color: #fff;
    border: none;
    border-radius: 50%;
    width: 40px;
    height: 40px;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: all 0.3s ease;
    backdrop-filter: blur(5px);
    border: 2px solid #fff;
    padding: 0;
    font-size: 1rem;
    z-index: 10;
}

.image-preview .remove-image:hover {
    background: var(--admin-danger);
    transform: scale(1.1);
}

/* Gallery Items */
.gallery-item {
    background: #f8f9fa;
    padding: 1rem;
    border-radius: 12px;
    margin-bottom: 1rem;
    border: 1px solid #e9ecef;
    transition: all 0.3s ease;
}

.gallery-item:hover {
    border-color: var(--admin-primary);
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
}

.gallery-item .input-group {
    display: flex;
    gap: 8px;
    width: 100%;
}

.gallery-item .input-group .form-control {
    flex: 1;
    border-radius: 10px;
    font-size: 0.95rem;
    padding: 0.6rem 0.8rem;
}

.gallery-item .input-group .btn {
    width: 45px;
    height: 45px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 10px;
    background: var(--admin-danger);
    color: #fff;
    border: none;
    transition: all 0.3s ease;
    flex-shrink: 0;
}

.gallery-item .input-group .btn:hover {
    background: #c82333;
    transform: scale(1.05);
}

.gallery-item .form-control.mt-1 {
    margin-top: 0.75rem !important;
    font-size: 0.95rem;
}

/* Buttons */
.btn-admin {
    padding: 0.75rem 1.5rem;
    border-radius: 12px;
    font-weight: 600;
    font-size: 1rem;
    transition: all 0.3s ease;
    border: none;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    cursor: pointer;
    text-decoration: none;
    min-height: 48px;
    color: #fff;
}

.btn-admin i {
    font-size: 1.1rem;
}

.btn-admin:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
    color: #fff;
}

.btn-admin:active {
    transform: translateY(0);
}

.btn-admin-success {
    background: linear-gradient(135deg, var(--admin-success), #218838);
}

.btn-admin-secondary {
    background: var(--admin-light);
    color: var(--admin-dark);
    border: 2px solid #dee2e6;
}

.btn-admin-secondary:hover {
    background: #e2e6ea;
    border-color: #c8cbcf;
    color: var(--admin-dark);
}

.btn-secondary {
    background: #6c757d;
    color: #fff;
    border: none;
    padding: 0.75rem 1.5rem;
    border-radius: 12px;
    font-weight: 600;
    transition: all 0.3s ease;
    min-height: 48px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
}

.btn-outline-primary {
    background: transparent;
    border: 2px solid var(--admin-primary);
    color: var(--admin-primary);
    padding: 0.75rem 1rem;
    border-radius: 12px;
    font-weight: 600;
    transition: all 0.3s ease;
    width: 100%;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    min-height: 48px;
}

.btn-outline-primary:hover {
    background: var(--gradient-primary);
    color: #fff;
    border-color: transparent;
}

/* Cards */
.card {
    background: #fff;
    border-radius: 15px;
    border: 1px solid #e9ecef;
    overflow: hidden;
    margin-bottom: 1.5rem;
    height: fit-content;
}

.card-header {
    background: #f8f9fa;
    padding: 1rem 1.25rem;
    border-bottom: 1px solid #e9ecef;
}

.card-header h6 {
    margin: 0;
    font-size: 1.1rem;
    font-weight: 600;
    color: var(--admin-dark);
    display: flex;
    align-items: center;
    gap: 8px;
}

.card-body {
    padding: 1.25rem;
}

/* Form Check */
.form-check {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 0;
    margin: 0;
}

.form-check-input {
    width: 20px;
    height: 20px;
    margin: 0;
    cursor: pointer;
    border: 2px solid #dee2e6;
    border-radius: 5px;
    transition: all 0.3s ease;
    flex-shrink: 0;
}

.form-check-input:checked {
    background-color: var(--admin-primary);
    border-color: var(--admin-primary);
}

.form-check-label {
    font-size: 1rem;
    color: var(--admin-dark);
    cursor: pointer;
    user-select: none;
    line-height: 1.4;
}

/* Alert */
.alert {
    padding: 1rem 1.25rem;
    border-radius: 12px;
    margin-bottom: 1.5rem;
    border: none;
    font-weight: 500;
    display: flex;
    align-items: center;
    gap: 10px;
    border-left: 5px solid transparent;
}

.alert-danger {
    background: #f8d7da;
    color: #721c24;
    border-left-color: var(--admin-danger);
}

/* Summernote Customization */
.note-editor {
    border-radius: 12px !important;
    border: 2px solid #e9ecef !important;
    overflow: hidden;
    width: 100% !important;
}

.note-editor .note-toolbar {
    background: #f8f9fa !important;
    padding: 10px !important;
    border-bottom: 1px solid #e9ecef !important;
    flex-wrap: wrap !important;
}

.note-editor .note-editable {
    min-height: 300px !important;
    padding: 1rem !important;
    font-size: 1rem !important;
    background: #fff !important;
}

/* Responsive Breakpoints */
@media (max-width: 576px) {
    .admin-wrapper {
        padding: 0.5rem;
    }

    .admin-card .card-header {
        padding: 1rem;
        flex-direction: column;
        align-items: stretch;
    }

    .admin-card .card-header h5 {
        font-size: 1.2rem;
    }

    .admin-card .card-header h5 i {
        font-size: 1.4rem;
    }

    .admin-card .card-body {
        padding: 1rem;
    }

    .admin-form .form-label {
        font-size: 0.9rem;
    }

    .admin-form .form-control {
        padding: 0.6rem 0.8rem;
        font-size: 0.95rem;
    }

    .btn-admin,
    .btn-secondary {
        padding: 0.6rem 1rem;
        font-size: 0.95rem;
        min-height: 44px;
        width: 100%;
    }

    .card-header h6 {
        font-size: 1rem;
    }

    .card-body {
        padding: 1rem;
    }

    .gallery-item {
        padding: 0.75rem;
    }

    .gallery-item .input-group {
        flex-direction: column;
    }

    .gallery-item .input-group .btn {
        width: 100%;
        height: 44px;
        margin-top: 5px;
    }

    .image-preview .remove-image {
        width: 35px;
        height: 35px;
        font-size: 0.9rem;
    }

    .note-editor .note-toolbar {
        padding: 5px !important;
    }

    .note-editor .note-btn {
        padding: 6px 10px !important;
        font-size: 0.85rem !important;
    }

    .note-editor .note-editable {
        min-height: 200px !important;
    }

    .text-end {
        text-align: center !important;
    }

    .text-end .btn {
        margin: 5px 0;
    }

    .row {
        --bs-gutter-x: 0.75rem;
    }
}

@media (min-width: 577px) and (max-width: 768px) {
    .admin-card .card-header {
        flex-direction: row;
        justify-content: space-between;
        align-items: center;
    }

    .admin-card .card-header h5 {
        font-size: 1.3rem;
    }

    .btn-admin,
    .btn-secondary {
        width: auto;
        min-width: 120px;
    }

    .gallery-item .input-group {
        flex-direction: row;
    }

    .gallery-item .input-group .btn {
        width: 45px;
        margin-top: 0;
    }

    .text-end {
        text-align: right;
    }

    .text-end .btn {
        width: auto;
        margin: 0 0 0 10px;
    }
}

@media (min-width: 769px) and (max-width: 992px) {
    .admin-card .card-header {
        flex-direction: row;
        justify-content: space-between;
        align-items: center;
    }

    .btn-admin,
    .btn-secondary {
        width: auto;
    }
}

@media (min-width: 993px) {
    .admin-card .card-header {
        flex-direction: row;
        justify-content: space-between;
        align-items: center;
    }

    .btn-admin,
    .btn-secondary {
        width: auto;
    }

    .text-end {
        text-align: right;
    }
}

/* Landscape Mode */
@media (max-width: 768px) and (orientation: landscape) {
    .admin-wrapper {
        padding: 1rem;
    }

    .note-editor .note-editable {
        min-height: 200px !important;
    }

    .gallery-item .input-group {
        flex-direction: row;
    }

    .gallery-item .input-group .btn {
        width: 45px;
        margin-top: 0;
    }
}

/* Touch Optimizations */
@media (hover: none) and (pointer: coarse) {

    .btn-admin:hover,
    .btn-outline-primary:hover,
    .gallery-item .input-group .btn:hover,
    .image-preview .remove-image:hover {
        transform: none;
    }

    .btn-admin:active,
    .btn-outline-primary:active,
    .btn-secondary:active {
        transform: scale(0.98);
    }

    .form-check-input {
        width: 24px;
        height: 24px;
    }

    .form-check-label {
        font-size: 1rem;
        padding: 5px 0;
    }
}

/* Loading States */
.btn-admin:disabled {
    opacity: 0.6;
    cursor: not-allowed;
}

/* Additional Utilities */
hr {
    margin: 1.5rem 0;
    border: 0;
    border-top: 2px solid #e9ecef;
}

.text-muted {
    color: #6c757d !important;
    font-size: 0.85rem;
    margin-top: 0.5rem;
    display: block;
}

/* Validation Styles */
.form-control.is-invalid {
    border-color: var(--admin-danger);
    background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 12 12' width='12' height='12' fill='none' stroke='%23dc3545'%3e%3ccircle cx='6' cy='6' r='4.5'/%3e%3cpath stroke-linejoin='round' d='M5.8 3.6h.4L6 6.5z'/%3e%3ccircle cx='6' cy='8.2' r='.6' fill='%23dc3545' stroke='none'/%3e%3c/svg%3e");
    background-repeat: no-repeat;
    background-position: right calc(0.375em + 0.1875rem) center;
    background-size: calc(0.75em + 0.375rem) calc(0.75em + 0.375rem);
}
</style>

<div class="admin-wrapper">
    <div class="admin-card">
        <div class="card-header">
            <h5>
                <i class="fas fa-edit"></i>
                Edit Tour: <span class="text-truncate"><?php echo htmlspecialchars($tour['title']); ?></span>
            </h5>
            <a href="tours.php" class="btn-admin btn-admin-secondary">
                <i class="fas fa-arrow-left me-2"></i>
                <span class="d-none d-sm-inline">Back to Tours</span>
                <span class="d-sm-none">Back</span>
            </a>
        </div>
        <div class="card-body">
            <?php if (isset($error)): ?>
            <div class="alert alert-danger">
                <i class="fas fa-exclamation-circle me-2"></i>
                <?php echo $error; ?>
            </div>
            <?php endif; ?>

            <form method="POST" class="admin-form" id="editTourForm">
                <div class="row g-3 g-lg-4">
                    <!-- Main Content Column -->
                    <div class="col-lg-8">
                        <div class="mb-3">
                            <label class="form-label">
                                <i class="fas fa-heading"></i>
                                Tour Title <span class="text-danger">*</span>
                            </label>
                            <input type="text" name="title" class="form-control"
                                value="<?php echo htmlspecialchars($tour['title']); ?>"
                                placeholder="e.g., Cultural Triangle Expedition" required>
                            <small class="text-muted">The title will be used to generate the URL slug</small>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">
                                <i class="fas fa-align-left"></i>
                                Description <span class="text-danger">*</span>
                            </label>
                            <textarea name="description" id="summernote" class="form-control" rows="10"
                                required><?php echo htmlspecialchars($tour['description']); ?></textarea>
                        </div>

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">
                                    <i class="far fa-clock"></i>
                                    Duration <span class="text-danger">*</span>
                                </label>
                                <input type="text" name="duration" class="form-control"
                                    value="<?php echo htmlspecialchars($tour['duration']); ?>"
                                    placeholder="e.g., 5 Days / 4 Nights" required>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">
                                    <i class="fas fa-tag"></i>
                                    Price ($) <span class="text-danger">*</span>
                                </label>
                                <input type="number" step="0.01" name="price" class="form-control"
                                    value="<?php echo $tour['price']; ?>" placeholder="0.00" required>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">
                                    <i class="fas fa-users"></i>
                                    Max People <span class="text-danger">*</span>
                                </label>
                                <input type="number" name="max_people" class="form-control"
                                    value="<?php echo $tour['max_people']; ?>" placeholder="e.g., 15" required>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">
                                    <i class="fas fa-map-marker-alt"></i>
                                    Location <span class="text-danger">*</span>
                                </label>
                                <input type="text" name="location" class="form-control"
                                    value="<?php echo htmlspecialchars($tour['location']); ?>"
                                    placeholder="e.g., Kandy, Sri Lanka" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">
                                <i class="fas fa-image"></i>
                                Featured Image URL <span class="text-danger">*</span>
                            </label>
                            <input type="url" name="image_url" id="featuredImage" class="form-control"
                                value="<?php echo htmlspecialchars($tour['image_url']); ?>"
                                placeholder="https://example.com/image.jpg" required>
                            <?php if(!empty($tour['image_url'])): ?>
                            <div class="image-preview mt-2" id="imagePreview">
                                <img src="<?php echo htmlspecialchars($tour['image_url']); ?>" alt="Preview"
                                    onerror="this.src='assets/images/placeholder.jpg'">
                                <button type="button" class="remove-image"
                                    onclick="$('#featuredImage').val('');$('#imagePreview').fadeOut();">
                                    <i class="fas fa-times"></i>
                                </button>
                            </div>
                            <?php endif; ?>
                            <small class="text-muted">
                                <i class="fas fa-info-circle me-1"></i>
                                Enter a valid image URL (JPG, PNG, GIF). Recommended size: 1200x800px
                            </small>
                        </div>
                    </div>

                    <!-- Sidebar Column -->
                    <div class="col-lg-4">
                        <!-- Settings Card -->
                        <div class="card mb-3">
                            <div class="card-header">
                                <h6>
                                    <i class="fas fa-cog"></i>
                                    Settings
                                </h6>
                            </div>
                            <div class="card-body">
                                <div class="form-check">
                                    <input type="checkbox" name="featured" class="form-check-input" id="featured"
                                        <?php echo $tour['featured'] ? 'checked' : ''; ?>>
                                    <label class="form-check-label" for="featured">
                                        <i class="fas fa-star text-warning me-2"></i>
                                        Mark as Featured Tour
                                    </label>
                                </div>
                                <p class="text-muted small mt-3 mb-0">
                                    <i class="fas fa-info-circle me-1"></i>
                                    Featured tours appear on the homepage and in promotional sections.
                                </p>
                            </div>
                        </div>

                        <!-- Gallery Images Card -->
                        <div class="card">
                            <div class="card-header">
                                <h6>
                                    <i class="fas fa-images"></i>
                                    Gallery Images
                                </h6>
                            </div>
                            <div class="card-body">
                                <div id="galleryContainer">
                                    <?php if($gallery && $gallery->num_rows > 0): ?>
                                    <?php while($g = $gallery->fetch_assoc()): ?>
                                    <div class="gallery-item">
                                        <div class="input-group">
                                            <input type="url" name="gallery_images[]"
                                                class="form-control form-control-sm"
                                                value="<?php echo htmlspecialchars($g['image_url']); ?>"
                                                placeholder="Image URL" required>
                                            <button type="button" class="btn" onclick="removeGalleryItem(this)">
                                                <i class="fas fa-times"></i>
                                            </button>
                                        </div>
                                        <input type="text" name="gallery_caption[]"
                                            class="form-control form-control-sm mt-1"
                                            value="<?php echo htmlspecialchars($g['caption']); ?>"
                                            placeholder="Caption (optional)">
                                    </div>
                                    <?php endwhile; ?>
                                    <?php endif; ?>
                                </div>
                                <button type="button" class="btn-outline-primary mt-2" onclick="addGalleryItem()">
                                    <i class="fas fa-plus me-2"></i>
                                    Add Gallery Image
                                </button>
                                <p class="text-muted small mt-3 mb-0">
                                    <i class="fas fa-info-circle me-1"></i>
                                    Add multiple images to create a tour gallery. First image will be used as thumbnail.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <hr>

                <!-- Form Actions -->
                <div class="d-flex flex-column flex-sm-row justify-content-end gap-2 gap-sm-3">
                    <a href="tours.php" class="btn-secondary">
                        <i class="fas fa-times me-2"></i>
                        Cancel
                    </a>
                    <button type="submit" class="btn-admin btn-admin-success">
                        <i class="fas fa-save me-2"></i>
                        Update Tour
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Enhanced JavaScript -->
<script>
$(document).ready(function() {
    // Initialize Summernote with responsive options
    let editorHeight = window.innerWidth < 768 ? 200 : 300;

    $('#summernote').summernote({
        height: editorHeight,
        minHeight: editorHeight,
        maxHeight: null,
        focus: true,
        toolbar: [
            ['style', ['style']],
            ['font', ['bold', 'underline', 'italic', 'clear']],
            ['fontname', ['fontname']],
            ['color', ['color']],
            ['para', ['ul', 'ol', 'paragraph']],
            ['table', ['table']],
            ['insert', ['link', 'picture', 'video']],
            ['view', ['fullscreen', 'codeview', 'help']]
        ],
        popover: {
            image: [
                ['imagesize', ['imageSize100', 'imageSize50', 'imageSize25']],
                ['float', ['floatLeft', 'floatRight', 'floatNone']],
                ['remove', ['removeMedia']]
            ]
        },
        dialogsInBody: true,
        dialogsFade: true,
        disableDragAndDrop: false,
        followingToolbar: true,
        tooltip: true
    });

    // Image preview functionality
    $('#featuredImage').on('input', function() {
        let url = $(this).val().trim();
        let preview = $('#imagePreview');

        if (url) {
            if (preview.length === 0) {
                $(this).after(`
                    <div class="image-preview mt-2" id="imagePreview">
                        <img src="${url}" alt="Preview">
                        <button type="button" class="remove-image" onclick="$('#featuredImage').val('');$('#imagePreview').fadeOut();">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                `);
            } else {
                preview.find('img').attr('src', url);
                preview.fadeIn();
            }

            // Handle image load error
            $('#imagePreview img').on('error', function() {
                $(this).attr('src', 'assets/images/placeholder.jpg');
                showNotification('Image could not be loaded. Please check the URL.', 'warning');
            });
        } else {
            preview.fadeOut();
        }
    });

    // Form validation
    $('#editTourForm').on('submit', function(e) {
        let isValid = true;
        let firstInvalid = null;

        // Basic validation
        $(this).find('[required]').each(function() {
            if (!$(this).val().trim()) {
                $(this).addClass('is-invalid');
                isValid = false;
                if (!firstInvalid) firstInvalid = $(this);
            } else {
                $(this).removeClass('is-invalid');
            }
        });

        // Price validation
        let price = $('input[name="price"]').val();
        if (price <= 0) {
            $('input[name="price"]').addClass('is-invalid');
            isValid = false;
            if (!firstInvalid) firstInvalid = $('input[name="price"]');
        }

        // Max people validation
        let maxPeople = $('input[name="max_people"]').val();
        if (maxPeople <= 0) {
            $('input[name="max_people"]').addClass('is-invalid');
            isValid = false;
            if (!firstInvalid) firstInvalid = $('input[name="max_people"]');
        }

        if (!isValid) {
            e.preventDefault();
            showNotification('Please fill in all required fields correctly.', 'error');
            if (firstInvalid) {
                firstInvalid.focus();
                $('html, body').animate({
                    scrollTop: firstInvalid.offset().top - 100
                }, 500);
            }
        }
    });

    // Responsive Summernote height on window resize
    $(window).on('resize', function() {
        clearTimeout(window.resizedFinished);
        window.resizedFinished = setTimeout(function() {
            if ($('#summernote').data('summernote')) {
                let newHeight = window.innerWidth < 768 ? 200 : 300;
                $('#summernote').summernote('destroy');
                $('#summernote').summernote({
                    height: newHeight,
                    minHeight: newHeight
                });
            }
        }, 250);
    });

    // Show notification function
    function showNotification(message, type) {
        let alertClass = type === 'error' ? 'alert-danger' : 'alert-warning';
        let icon = type === 'error' ? 'exclamation-circle' : 'info-circle';

        let notification = `
            <div class="alert ${alertClass} alert-dismissible fade show" role="alert">
                <i class="fas fa-${icon} me-2"></i>${message}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        `;

        $('.admin-card .card-body').prepend(notification);

        // Auto dismiss after 5 seconds
        setTimeout(function() {
            $('.alert').fadeOut('slow', function() {
                $(this).remove();
            });
        }, 5000);
    }

    // Touch device optimizations
    if ('ontouchstart' in window) {
        $('input, textarea, select').on('focus', function() {
            setTimeout(function() {
                window.scrollTo(0, 0);
            }, 300);
        });
    }
});

// Gallery management
let galleryCounter = <?php echo $gallery ? $gallery->num_rows : 0; ?>;

function addGalleryItem() {
    galleryCounter++;
    let html = `
        <div class="gallery-item">
            <div class="input-group">
                <input type="url" name="gallery_images[]" class="form-control form-control-sm" 
                       placeholder="Image URL (e.g., https://...)" required>
                <button type="button" class="btn" onclick="removeGalleryItem(this)">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <input type="text" name="gallery_caption[]" class="form-control form-control-sm mt-1" 
                   placeholder="Caption (optional)">
        </div>
    `;

    $('#galleryContainer').append(html);

    // Scroll to the new item
    $('html, body').animate({
        scrollTop: $('#galleryContainer .gallery-item:last').offset().top - 100
    }, 500);
}

function removeGalleryItem(button) {
    $(button).closest('.gallery-item').fadeOut(300, function() {
        $(this).remove();
    });
}

// Cancel button confirmation
$('.btn-secondary').on('click', function(e) {
    if (!confirm('Are you sure you want to cancel? Any unsaved changes will be lost.')) {
        e.preventDefault();
    }
});

// Prevent zoom on input focus for iOS
if (/iPad|iPhone|iPod/.test(navigator.userAgent)) {
    $('input, select, textarea').css('font-size', '16px');
}

// Handle orientation change
window.addEventListener('orientationchange', function() {
    setTimeout(function() {
        if ($('#summernote').data('summernote')) {
            let newHeight = window.innerWidth < 768 ? 200 : 300;
            $('#summernote').summernote('destroy');
            $('#summernote').summernote({
                height: newHeight,
                minHeight: newHeight
            });
        }
    }, 200);
});

// Auto-save functionality (optional)
let autoSaveTimer;
$('#editTourForm').on('input', function() {
    clearTimeout(autoSaveTimer);
    autoSaveTimer = setTimeout(function() {
        // Auto-save logic can be implemented here
        console.log('Auto-save triggered');
    }, 5000);
});
</script>

<!-- Responsive meta tag -->
<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0, user-scalable=yes">

<?php include 'footer.php'; ?>