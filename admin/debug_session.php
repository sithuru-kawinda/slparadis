<?php
require_once '../config.php';

echo "<h2>Session Debug Info</h2>";

echo "<h3>Session Status:</h3>";
echo "Session ID: " . session_id() . "<br>";
echo "Session Name: " . session_name() . "<br>";

echo "<h3>Session Variables:</h3>";
echo "<pre>";
print_r($_SESSION);
echo "</pre>";

echo "<h3>User Check:</h3>";
if(isset($_SESSION['user_id'])) {
    $user_id = $_SESSION['user_id'];
    $query = "SELECT * FROM users WHERE id = $user_id";
    $result = $conn->query($query);
    
    if($result && $result->num_rows > 0) {
        $user = $result->fetch_assoc();
        echo "✅ User found in database:<br>";
        echo "ID: " . $user['id'] . "<br>";
        echo "Name: " . $user['full_name'] . "<br>";
        echo "Email: " . $user['email'] . "<br>";
        echo "Role: " . $user['role'] . "<br>";
        
        if($user['role'] === 'admin') {
            echo "<span style='color:green; font-weight:bold'>✅ User is ADMIN</span><br>";
        } else {
            echo "<span style='color:red; font-weight:bold'>❌ User is NOT admin (role: {$user['role']})</span><br>";
        }
    } else {
        echo "❌ User not found in database!";
    }
} else {
    echo "❌ No user_id in session";
}

echo "<h3>Links:</h3>";
echo "<a href='login.php'>Go to Login</a><br>";
echo "<a href='dashboard.php'>Go to Dashboard</a><br>";
echo "<a href='../logout.php'>Logout</a><br>";
?>