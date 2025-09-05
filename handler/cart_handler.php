<?php
session_start();
include("../partials/connect.php");

// Enable error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Debug log
error_log("Cart handler accessed");

// Check if user is logged in
if(!isset($_SESSION['customer_id'])) {
    $_SESSION['error'] = "Please login or register to add items to cart";
    $current_page = $_SERVER['HTTP_REFERER'] ?? 'products.php';
    header('Location: ../customerlogin.php?redirect=' . urlencode($current_page));
    exit();
}

if(isset($_POST['add_to_cart'])) {
    error_log("Add to cart POST received: " . print_r($_POST, true));
    
    // Validate and sanitize inputs
    $product_id = isset($_POST['product_id']) ? (int)$_POST['product_id'] : 0;
    $product_name = isset($_POST['product_name']) ? trim($_POST['product_name']) : '';
    $product_price = isset($_POST['product_price']) ? (float)$_POST['product_price'] : 0;
    $product_image = isset($_POST['product_image']) ? trim($_POST['product_image']) : '';
    $quantity = isset($_POST['quantity']) ? (int)$_POST['quantity'] : 1;

    // Log the received product ID
    error_log("Received product ID: " . $product_id);

    // Show visible error if product_id is invalid
    if($product_id <= 0) {
        echo '<div style="color:red;font-weight:bold;text-align:center;">ERROR: Invalid product ID received by cart handler.</div>';
        exit();
    }

    // Verify product exists in database
    $check_sql = "SELECT id, name, price FROM products WHERE id = ?";
    $check_stmt = $conn->prepare($check_sql);
    if (!$check_stmt) {
        error_log("Prepare statement failed: " . $conn->error);
        header('Location: ../products.php?error=Database error');
        exit();
    }
    
    $check_stmt->bind_param("i", $product_id);
    if (!$check_stmt->execute()) {
        error_log("Execute failed: " . $check_stmt->error);
        header('Location: ../products.php?error=Database error');
        exit();
    }
    
    $check_result = $check_stmt->get_result();
    
    if($check_result->num_rows === 0) {
        error_log("Product ID not found in database: " . $product_id);
        echo '<div style="color:red;font-weight:bold;text-align:center;">ERROR: Product ID not found in database.</div>';
        exit();
    }

    // Get product data from database
    $product_data = $check_result->fetch_assoc();
    
    // Verify product data matches
    if($product_data['name'] !== $product_name || $product_data['price'] != $product_price) {
        error_log("Product data mismatch. DB: " . print_r($product_data, true) . " POST: " . print_r($_POST, true));
        echo '<div style="color:red;font-weight:bold;text-align:center;">ERROR: Product data mismatch.</div>';
        exit();
    }

    // Detailed validation
    $errors = array();
    if(empty($product_name)) {
        $errors[] = "Product name is required";
    }
    if($product_price <= 0) {
        $errors[] = "Invalid product price";
    }
    if(empty($product_image)) {
        $errors[] = "Product image is required";
    }
    if($quantity <= 0) {
        $errors[] = "Invalid quantity";
    }

    if(!empty($errors)) {
        error_log("Validation errors: " . implode(", ", $errors));
        header('Location: ../products.php?error=' . urlencode(implode(", ", $errors)));
        exit();
    }

    // Initialize cart if it doesn't exist
    if(!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = array();
        error_log("Cart initialized");
    }

    // Check if product already exists in cart
    $item_exists = false;
    foreach($_SESSION['cart'] as $key => $item) {
        if($item['item_id'] == $product_id) {
            $_SESSION['cart'][$key]['quantity'] += $quantity;
            $item_exists = true;
            error_log("Product quantity updated in cart");
            break;
        }
    }

    // If product doesn't exist in cart, add it
    if(!$item_exists) {
        $_SESSION['cart'][] = array(
            'item_id' => $product_id,
            'item_name' => $product_name,
            'item_price' => $product_price,
            'item_image' => $product_image,
            'quantity' => $quantity
        );
        error_log("New product added to cart");
    }

    // Log the cart contents
    error_log("Cart contents after update: " . print_r($_SESSION['cart'], true));

    // Set success message in session
    $_SESSION['message'] = "Product added to cart successfully";
    
    // Redirect back to products page
    header('Location: ../products.php');
    exit();
} else {
    error_log("No add_to_cart POST data received");
    header('Location: ../products.php?error=Invalid request');
    exit();
}
?> 