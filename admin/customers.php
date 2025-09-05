<?php
session_start();
include("../partials/connect.php");

// Check if admin is logged in
if(!isset($_SESSION['admin_id'])) {
    header('location: login.php');
    exit();
}

// Handle customer status updates
if(isset($_POST['update_status'])) {
    $customer_id = $_POST['customer_id'];
    $new_status = $_POST['status'];
    
    $stmt = $conn->prepare("UPDATE customers SET status = ? WHERE id = ?");
    $stmt->bind_param("si", $new_status, $customer_id);
    
    if($stmt->execute()) {
        // Fetch customer email and name
        $info_stmt = $conn->prepare("SELECT name, email FROM customers WHERE id = ?");
        $info_stmt->bind_param("i", $customer_id);
        $info_stmt->execute();
        $info_stmt->bind_result($customer_name, $customer_email);
        $info_stmt->fetch();
        $info_stmt->close();

        // Compose a suitable message
        $subject = "Your Account Status Update";
        if ($new_status == 'active') {
            $body = "Dear $customer_name,\n\nYour account has been activated. You can now log in and shop with us.\n\nThank you!";
        } elseif ($new_status == 'inactive') {
            $body = "Dear $customer_name,\n\nYour account has been set to inactive. Please contact support if you have questions.\n\nThank you!";
        } elseif ($new_status == 'blocked') {
            $body = "Dear $customer_name,\n\nYour account has been blocked. Please contact support for more information.\n\nThank you!";
        } else {
            $body = "Dear $customer_name,\n\nYour account status has been updated to: $new_status.\n\nThank you!";
        }
        mail($customer_email, $subject, $body, "From: phpstore@example.com");

    $_SESSION['success'] = "Customer status updated successfully!";
    } else {
        $_SESSION['error'] = "Error updating customer status!";
    }
    
    header('location: customers.php');
    exit();
}

// Get all customers with their order counts and total spent
try {
    // First check if the tables exist
    $check_tables = "SHOW TABLES LIKE 'customers'";
    $tables_exist = $conn->query($check_tables);
    
    if ($tables_exist->num_rows == 0) {
        throw new Exception("Required tables do not exist. Please check your database setup.");
    }
    
    // Check if the customers table has the required columns
    $check_columns = "SHOW COLUMNS FROM customers LIKE 'status'";
    $columns_exist = $conn->query($check_columns);
    
    if ($columns_exist->num_rows == 0) {
        // Add status column if it doesn't exist
        $add_status = "ALTER TABLE customers ADD COLUMN status VARCHAR(20) DEFAULT 'active'";
        if (!$conn->query($add_status)) {
            throw new Exception("Error adding status column: " . $conn->error);
        }
    }
    
    // Modified query to handle potential NULL values and missing tables
    $customers_query = "SELECT c.*, 
                        COALESCE(COUNT(DISTINCT o.id), 0) as total_orders,
                        COALESCE(SUM(o.total), 0) as total_spent
                        FROM customers c
                        LEFT JOIN orders o ON c.id = o.customer_id
                        GROUP BY c.id
                        ORDER BY c.name ASC";
    
    $customers = $conn->query($customers_query);
    
    if (!$customers) {
        throw new Exception("Error fetching customers: " . $conn->error);
    }
} catch (Exception $e) {
    error_log("Customer loading error: " . $e->getMessage());
    $_SESSION['error'] = "Error loading customers: " . $e->getMessage();
    $customers = false;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Customers - Urban Wearables</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { background: #f4f6f9; }
        .sidebar {
            width: 250px;
            position: fixed;
            top: 0;
            left: 0;
            height: 100vh;
            background: #23272b;
            color: #fff;
            padding-top: 2rem;
        }
        .sidebar .nav-link {
            color: #fff;
            margin-bottom: 1rem;
            border-radius: 8px;
        }
        .sidebar .nav-link.active, .sidebar .nav-link:hover {
            background: #717fe0;
            color: #fff;
        }
        .main-content {
            margin-left: 250px;
            padding: 2rem;
        }
        .customers-table {
            background: #fff;
            border-radius: 12px;
            padding: 1.5rem;
            box-shadow: 0 4px 12px rgba(0,0,0,0.07);
        }
        .dashboard-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
        }
        .customer-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: #717fe0;
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            font-size: 1.2rem;
        }
        .status-badge {
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-size: 0.875rem;
        }
        .alert {
            margin-bottom: 1rem;
        }
    </style>
</head>
<body>
    <div class="sidebar d-flex flex-column">
        <h3 class="text-center mb-4">Admin Panel</h3>
        <nav class="nav flex-column">
            <a class="nav-link" href="index.php"><i class="fas fa-home me-2"></i>Dashboard</a>
            <a class="nav-link" href="products.php"><i class="fas fa-box me-2"></i>Products</a>
            <a class="nav-link" href="orders.php"><i class="fas fa-shopping-cart me-2"></i>Orders</a>
            <a class="nav-link active" href="customers.php"><i class="fas fa-users me-2"></i>Customers</a>
            <a class="nav-link" href="categories.php"><i class="fas fa-tags me-2"></i>Categories</a>
            <a class="nav-link" href="logout.php"><i class="fas fa-sign-out-alt me-2"></i>Logout</a>
        </nav>
    </div>
    <div class="main-content">
        <div class="dashboard-header">
            <h2>Manage Customers</h2>
        </div>
        
        <?php if(isset($_SESSION['success'])): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <?php 
                echo $_SESSION['success'];
                unset($_SESSION['success']);
                ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <?php if(isset($_SESSION['error'])): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <?php 
                echo $_SESSION['error'];
                unset($_SESSION['error']);
                ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <div class="customers-table">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Customer</th>
                            <th>Contact</th>
                            <th>Orders</th>
                            <th>Total Spent</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        if ($customers && $customers->num_rows > 0):
                            while($customer = $customers->fetch_assoc()): 
                                $initial = strtoupper(substr($customer['name'], 0, 1));
                        ?>
                        <tr>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="customer-avatar me-3"><?php echo $initial; ?></div>
                                    <div>
                                        <div class="fw-bold"><?php echo htmlspecialchars($customer['name']); ?></div>
                                        <small class="text-muted">Joined <?php echo date('M Y', strtotime($customer['created_at'])); ?></small>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div><?php echo htmlspecialchars($customer['email']); ?></div>
                                <small class="text-muted"><?php echo htmlspecialchars($customer['phone']); ?></small>
                            </td>
                            <td>
                                <div class="fw-bold"><?php echo $customer['total_orders']; ?></div>
                                <small class="text-muted">orders</small>
                            </td>
                            <td>
                                <div class="fw-bold">Rs. <?php echo number_format($customer['total_spent'], 2); ?></div>
                                <small class="text-muted">total spent</small>
                            </td>
                            <td>
                                <form method="POST" class="d-inline">
                                    <input type="hidden" name="customer_id" value="<?php echo $customer['id']; ?>">
                                    <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
                                        <option value="active" <?php echo $customer['status'] == 'active' ? 'selected' : ''; ?>>Active</option>
                                        <option value="inactive" <?php echo $customer['status'] == 'inactive' ? 'selected' : ''; ?>>Inactive</option>
                                        <option value="blocked" <?php echo $customer['status'] == 'blocked' ? 'selected' : ''; ?>>Blocked</option>
                                    </select>
                                    <input type="hidden" name="update_status" value="1">
                                </form>
                            </td>
                            <td>
                                <a href="customer-details.php?id=<?php echo $customer['id']; ?>" class="btn btn-sm btn-primary">
                                    <i class="fas fa-eye"></i> View
                                </a>
                            </td>
                        </tr>
                        <?php 
                            endwhile;
                        else:
                        ?>
                        <tr>
                            <td colspan="6" class="text-center py-4">
                                <div class="text-muted">
                                    <i class="fas fa-users fa-2x mb-3"></i>
                                    <p class="mb-0">No customers found</p>
                                </div>
                            </td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Auto-hide alerts after 5 seconds
        document.addEventListener('DOMContentLoaded', function() {
            setTimeout(function() {
                const alerts = document.querySelectorAll('.alert');
                alerts.forEach(function(alert) {
                    const bsAlert = new bootstrap.Alert(alert);
                    bsAlert.close();
                });
            }, 5000);
        });
    </script>
</body>
</html> 