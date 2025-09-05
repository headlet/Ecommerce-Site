<?php
session_start();

// Unset only admin-specific session variables
unset($_SESSION['email']); // Assuming admin email is stored here
unset($_SESSION['password']); // Assuming admin password is (less securely) stored here
unset($_SESSION['admin_id']); // If used in this context

// Redirect to admin login page
header('location:../adminlogin.php');

?>