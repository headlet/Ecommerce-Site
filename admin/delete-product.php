<?php
include("adminpartials/session.php");
include("../partials/connect.php");

if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit();
}

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header('Location: products.php?error=Invalid product ID');
    exit();
}

$product_id = intval($_GET['id']);

// Delete product features first (if any)
$stmt = $conn->prepare("DELETE FROM product_features WHERE product_id = ?");
$stmt->bind_param("i", $product_id);
$stmt->execute();

// Delete the product
$stmt = $conn->prepare("DELETE FROM products WHERE id = ?");
$stmt->bind_param("i", $product_id);
if ($stmt->execute()) {
    header('Location: products.php?success=Product deleted successfully');
    exit();
} else {
    header('Location: products.php?error=Failed to delete product');
    exit();
} 