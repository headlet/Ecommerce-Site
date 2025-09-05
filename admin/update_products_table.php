<?php
include '../partials/connect.php';

// Add features column if it doesn't exist
$sql = "ALTER TABLE products 
        ADD COLUMN IF NOT EXISTS features TEXT DEFAULT NULL";

if ($conn->query($sql)) {
    echo "Products table updated successfully with features column.";
} else {
    echo "Error updating products table: " . $conn->error;
}

$conn->close();
?> 