<?php
session_start();
include("../partials/connect.php");

// Check if admin is logged in
if(!isset($_SESSION['admin_id'])) {
    header('location: login.php');
    exit();
}

// Get customer ID from URL
$customer_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if($customer_id <= 0) {
    header('location: customers.php');
    exit();
}

// Get customer details
$customer_query = "SELECT * FROM customers WHERE id = ?";
$cust_stmt = $conn->prepare($customer_query);
$cust_stmt->bind_param("i", $customer_id);
$cust_stmt->execute();
$customer = $cust_stmt->get_result()->fetch_assoc();
$cust_stmt->close();

if(!$customer) {
    header('location: customers.php');
    exit();
}

// Get customer's orders
$orders_query = "SELECT * FROM orders WHERE customer_id = ? ORDER BY created_at DESC";
$order_stmt = $conn->prepare($orders_query);
$order_stmt->bind_param("i", $customer_id);
$order_stmt->execute();
$orders = $order_stmt->get_result();
$order_stmt->close();

// Get customer's total spent
$total_query = "SELECT COALESCE(SUM(total), 0) as total_spent FROM orders WHERE customer_id = ?";
$total_stmt = $conn->prepare($total_query);
$total_stmt->bind_param("i", $customer_id);
$total_stmt->execute();
$total_spent = $total_stmt->get_result()->fetch_assoc()['total_spent'];
$total_stmt->close();

// Get customer's order count
$count_query = "SELECT COUNT(*) as order_count FROM orders WHERE customer_id = ?";
$count_stmt = $conn->prepare($count_query);
$count_stmt->bind_param("i", $customer_id);
$count_stmt->execute();
$order_count = $count_stmt->get_result()->fetch_assoc()['order_count'];
$count_stmt->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer Details - Urban Wearables</title>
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
        .customer-details {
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
            width: 100px;
            height: 100px;
            border-radius: 50%;
            background: #717fe0;
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            font-size: 2.5rem;
            margin: 0 auto 1rem;
        }
        .stat-card {
            background: #fff;
            border-radius: 12px;
            padding: 1.5rem;
            box-shadow: 0 4px 12px rgba(0,0,0,0.07);
            text-align: center;
        }
        .stat-icon {
            font-size: 2rem;
            margin-bottom: 0.5rem;
            color: #717fe0;
        }
        .orders-table th,
        .orders-table td {
            width: 25%;
            text-align: center;
            vertical-align: middle;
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
            <h2>Customer Details</h2>
            <a href="customers.php" class="btn btn-outline-primary">
                <i class="fas fa-arrow-left me-2"></i>Back to Customers
            </a>
        </div>

        <div class="row mb-4">
            <div class="col-md-4">
                <div class="customer-details text-center">
                    <div class="customer-avatar">
                        <?php echo strtoupper(substr($customer['name'], 0, 1)); ?>
                    </div>
                    <h4><?php echo $customer['name']; ?></h4>
                    <p class="text-muted mb-0">Customer since <?php echo date('M Y', strtotime($customer['created_at'])); ?></p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-shopping-cart"></i>
                    </div>
                    <h3><?php echo $order_count; ?></h3>
                    <p class="text-muted mb-0">Total Orders</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-rupee-sign"></i>
                    </div>
                    <h3>Rs. <?php echo number_format($total_spent, 2); ?></h3>
                    <p class="text-muted mb-0">Total Spent</p>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-6">
                <div class="customer-details mb-4">
                    <h4 class="mb-3">Contact Information</h4>
                    <p><strong>Email:</strong> <?php echo $customer['email']; ?></p>
                    <p><strong>Phone:</strong> <?php echo $customer['phone']; ?></p>
                    <p><strong>Address:</strong> <?php echo $customer['address']; ?></p>
                    <p><strong>Status:</strong> 
                        <span class="badge bg-<?php 
                            echo match($customer['status']) {
                                'active' => 'success',
                                'inactive' => 'warning',
                                'blocked' => 'danger',
                                default => 'secondary'
                            };
                        ?>">
                            <?php echo ucfirst($customer['status']); ?>
                        </span>
                    </p>
                </div>
            </div>
            <div class="col-md-6">
                <div class="customer-details mb-4">
                    <h4 class="mb-3">Account Information</h4>
                    <p><strong>Member Since:</strong> <?php echo date('F d, Y', strtotime($customer['created_at'])); ?></p>
                    <p><strong>Last Login:</strong> <?php echo $customer['last_login'] ? date('F d, Y H:i', strtotime($customer['last_login'])) : 'Never'; ?></p>
                    <p><strong>Account Status:</strong> <?php echo ucfirst($customer['status']); ?></p>
                </div>
            </div>
        </div>

        <div class="orders-table">
            <div class="table-responsive">
                <table class="table table-hover align-middle text-center">
                    <thead class="table-light">
                        <tr>
                            <th>Order ID</th>
                            <th>Date</th>
                            <th>Amount</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        if ($orders && $orders->num_rows > 0):
                            while($order = $orders->fetch_assoc()): 
                        ?>
                        <tr>
                            <td>#<?php echo $order['id']; ?></td>
                            <td><?php echo date('M d, Y', strtotime($order['created_at'])); ?></td>
                            <td>Rs. <?php echo $order['total']; ?></td>
                            <td>
                                <span class="badge bg-<?php 
                                    echo match($order['status']) {
                                        'pending' => 'warning',
                                        'processing' => 'info',
                                        'shipped' => 'primary',
                                        'delivered' => 'success',
                                        'cancelled' => 'danger',
                                        default => 'secondary'
                                    };
                                ?>">
                                    <?php echo ucfirst($order['status']); ?>
                                </span>
                            </td>
                        </tr>
                        <?php 
                            endwhile;
                        else:
                        ?>
                        <tr>
                            <td colspan="4" class="text-center py-4">
                                <div class="text-muted">
                                    <i class="fas fa-shopping-cart fa-2x mb-3"></i>
                                    <p class="mb-0">No orders found</p>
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
</body>
</html> 