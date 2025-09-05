<?php
include(__DIR__ . "/../partials/connect.php");

// Create customers table if it doesn't exist
$sql = "CREATE TABLE IF NOT EXISTS customers (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    phone VARCHAR(20),
    address TEXT,
    password VARCHAR(255) NOT NULL,
    status ENUM('active', 'inactive', 'blocked') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    last_login TIMESTAMP NULL,
    UNIQUE KEY unique_email (email)
)";

if ($conn->query($sql) === TRUE) {
    echo "Customers table created successfully or already exists\n";
} else {
    echo "Error creating customers table: " . $conn->error . "\n";
}

// Add some sample customers if the table is empty
$check_empty = "SELECT COUNT(*) as count FROM customers";
$result = $conn->query($check_empty);
$row = $result->fetch_assoc();

if ($row['count'] == 0) {
    $sample_customers = [
        [
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'phone' => '1234567890',
            'address' => '123 Main St, City',
            'password' => password_hash('password123', PASSWORD_DEFAULT),
            'status' => 'active'
        ],
        [
            'name' => 'Jane Smith',
            'email' => 'jane@example.com',
            'phone' => '0987654321',
            'address' => '456 Oak St, Town',
            'password' => password_hash('password123', PASSWORD_DEFAULT),
            'status' => 'active'
        ]
    ];

    $stmt = $conn->prepare("INSERT INTO customers (name, email, phone, address, password, status) VALUES (?, ?, ?, ?, ?, ?)");
    
    foreach ($sample_customers as $customer) {
        $stmt->bind_param("ssssss", 
            $customer['name'],
            $customer['email'],
            $customer['phone'],
            $customer['address'],
            $customer['password'],
            $customer['status']
        );
        
        if ($stmt->execute()) {
            echo "Added sample customer: " . $customer['name'] . "\n";
        } else {
            echo "Error adding sample customer: " . $stmt->error . "\n";
        }
    }
    
    echo "Sample customers added successfully\n";
} else {
    echo "Customers table already has data, skipping sample data insertion\n";
}

$conn->close();
?> 