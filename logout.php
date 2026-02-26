<?php
// logout.php – Log out the admin user
session_start();
session_destroy();
header("Location: login.php");
exit();
?>