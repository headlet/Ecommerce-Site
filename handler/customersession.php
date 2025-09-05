<?php

// Start session if it hasn't been started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Check if customer_id is NOT set in the session
if(!isset($_SESSION['customer_id'])){
    // Set an error message in session for the redirect page
    $_SESSION['error'] = 'Please log in first';
    // Redirect to the customer forms page
    header('Location: ../customerlogin.php');
    exit();
}

?>