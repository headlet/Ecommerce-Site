<?php
include '../partials/connect.php';

// Create product_features table
$sql = "CREATE TABLE IF NOT EXISTS product_features (
    id INT AUTO_INCREMENT PRIMARY KEY,
    product_id INT NOT NULL,
    feature_name VARCHAR(255) NOT NULL,
    feature_value TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
)";

if ($conn->query($sql)) {
    echo "Product features table created successfully.";
} else {
    echo "Error creating product features table: " . $conn->error;
}

$conn->close();
?> 