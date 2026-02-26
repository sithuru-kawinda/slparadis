<?php
require_once '../config.php';

if (isset($_SESSION['user_id']) && isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin') {
    header("Location: dashboard.php");
    exit();
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    // Static credentials check
    if ($email === 'admin@gmail.com' && $password === 'admin123') {
        $_SESSION['user_id'] = 1;               // ID of the admin user in your database
        $_SESSION['user_name'] = 'Administrator';
        $_SESSION['user_role'] = 'admin';
        header("Location: dashboard.php");
        exit();
    } else {
        $error = "Invalid email or password";
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - <?php echo SITE_NAME; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
    body {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        font-family: 'Segoe UI', sans-serif;
    }

    .login-card {
        background: white;
        border-radius: 15px;
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
        padding: 40px;
        width: 100%;
        max-width: 400px;
    }

    .login-header {
        text-align: center;
        margin-bottom: 30px;
    }

    .login-header h3 {
        color: #333;
        font-weight: 600;
    }

    .form-control {
        height: 45px;
        border-radius: 8px;
        border: 1px solid #ddd;
        padding-left: 40px;
    }

    .input-group-text {
        background: transparent;
        border: none;
        position: absolute;
        left: 10px;
        top: 8px;
        z-index: 10;
        color: #999;
    }

    .btn-login {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border: none;
        height: 45px;
        border-radius: 8px;
        color: white;
        font-weight: 600;
        width: 100%;
        margin-top: 20px;
    }

    .btn-login:hover {
        opacity: 0.9;
        transform: translateY(-2px);
        transition: all 0.3s;
    }

    .alert {
        border-radius: 8px;
        font-size: 14px;
    }

    .back-link {
        text-align: center;
        margin-top: 20px;
    }

    .back-link a {
        color: #666;
        text-decoration: none;
        font-size: 14px;
    }

    .back-link a:hover {
        color: #667eea;
    }
    </style>
</head>

<body>
    <div class="login-card">
        <div class="login-header">
            <i class="fas fa-palm-tree fa-3x" style="color: #667eea;"></i>
            <h3 class="mt-3">Admin Login</h3>
            <p><?php echo SITE_NAME; ?> Management</p>
        </div>

        <?php if ($error): ?>
        <div class="alert alert-danger"><?php echo $error; ?></div>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="mb-3 position-relative">
                <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                <input type="email" name="email" class="form-control" placeholder="Email Address" required>
            </div>
            <div class="mb-3 position-relative">
                <span class="input-group-text"><i class="fas fa-lock"></i></span>
                <input type="password" name="password" class="form-control" placeholder="Password" required>
            </div>
            <button type="submit" class="btn btn-login">Login to Admin Panel</button>
        </form>
        <div class="back-link">
            <a href="../index.php"><i class="fas fa-arrow-left me-2"></i>Back to Website</a>
        </div>
    </div>
</body>

</html>