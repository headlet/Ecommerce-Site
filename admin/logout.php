<?php
session_start();

// Unset only admin-specific session variables
unset($_SESSION['admin_id']);
unset($_SESSION['admin_username']);

// Redirect to admin login page
header('location: login.php');
exit();
?> 