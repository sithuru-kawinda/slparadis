<?php
require_once 'auth.php';
$page_title = 'Profile';
include 'header.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $full_name = sanitize($_POST['full_name']);
    $email = sanitize($_POST['email']);
    $conn->query("UPDATE users SET full_name='$full_name', email='$email' WHERE id={$admin['id']}");
    $_SESSION['success'] = "Profile updated";
    header("Location: profile.php");
    exit();
}
?>
<div class="admin-card">
    <div class="card-header">
        <h5>My Profile</h5>
    </div>
    <div class="card-body">
        <form method="POST" class="admin-form">
            <div class="mb-3"><label>Full Name</label><input type="text" name="full_name" class="form-control"
                    value="<?php echo $admin['full_name']; ?>" required></div>
            <div class="mb-3"><label>Email</label><input type="email" name="email" class="form-control"
                    value="<?php echo $admin['email']; ?>" required></div>
            <div class="mb-3"><label>Username</label><input type="text" class="form-control"
                    value="<?php echo $admin['username']; ?>" disabled></div>
            <div class="mb-3"><label>Role</label><input type="text" class="form-control"
                    value="<?php echo $admin['role']; ?>" disabled></div>
            <button type="submit" class="btn btn-admin btn-admin-primary">Update Profile</button>
        </form>
        <hr>
        <p>
    </div>
</div>
<?php include 'footer.php'; ?>