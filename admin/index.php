<?php
session_start();
include("../partials/connect.php");

// Check if admin is logged in
if(!isset($_SESSION['admin_id'])) {
    header('location: login.php');
    exit();
}

// Get statistics with error handling
$total_products = 0;
$total_orders = 0;
$total_customers = 0;
$recent_orders = false;

try {
    // Get total products
    $result = $conn->query("SELECT COUNT(*) as count FROM products");
    if ($result) {
        $total_products = $result->fetch_assoc()['count'];
    }

    // Get total orders
    $result = $conn->query("SELECT COUNT(*) as count FROM orders");
    if ($result) {
        $total_orders = $result->fetch_assoc()['count'];
    }

    // Get total customers
    $result = $conn->query("SELECT COUNT(*) as count FROM customers");
    if ($result) {
        $total_customers = $result->fetch_assoc()['count'];
    }

    // Get recent orders with proper error handling
    $recent_orders_query = "SELECT o.*, c.name as customer_name, c.email as customer_email 
                          FROM orders o 
                          LEFT JOIN customers c ON o.customer_id = c.id 
                          ORDER BY o.created_at DESC 
                          LIMIT 5";
    
    $recent_orders = $conn->query($recent_orders_query);
    if (!$recent_orders) {
        echo '<div class="alert alert-danger">SQL Error: ' . $conn->error . '</div>';
    }
} catch (Exception $e) {
    error_log("Error in admin dashboard: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Urban Wearables</title>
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
        .stat-card {
            background: #fff;
            border-radius: 12px;
            padding: 1.5rem;
            box-shadow: 0 4px 12px rgba(0,0,0,0.07);
            margin-bottom: 2rem;
        }
        .stat-icon {
            font-size: 2rem;
            margin-bottom: 0.5rem;
        }
        .recent-orders {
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
    </style>
</head>
<body>
    <div class="sidebar d-flex flex-column">
        <h3 class="text-center mb-4">Admin Panel</h3>
        <nav class="nav flex-column">
            <a class="nav-link active" href="index.php"><i class="fas fa-home me-2"></i>Dashboard</a>
            <a class="nav-link" href="products.php"><i class="fas fa-box me-2"></i>Products</a>
            <a class="nav-link" href="orders.php"><i class="fas fa-shopping-cart me-2"></i>Orders</a>
            <a class="nav-link" href="customers.php"><i class="fas fa-users me-2"></i>Customers</a>
            <a class="nav-link" href="categories.php"><i class="fas fa-tags me-2"></i>Categories</a>
            <a class="nav-link" href="logout.php"><i class="fas fa-sign-out-alt me-2"></i>Logout</a>
        </nav>
    </div>
    <div class="main-content">
        <div class="dashboard-header">
            <h2>Dashboard</h2>
            <a href="products.php" class="btn btn-primary">Manage Products</a>
        </div>
        <div class="row mb-4">
            <div class="col-md-4">
                <div class="stat-card text-center">
                    <div class="stat-icon text-primary"><i class="fas fa-box"></i></div>
                    <h3><?php echo $total_products; ?></h3>
                    <p class="text-muted mb-0">Total Products</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stat-card text-center">
                    <div class="stat-icon text-success"><i class="fas fa-shopping-cart"></i></div>
                    <h3><?php echo $total_orders; ?></h3>
                    <p class="text-muted mb-0">Total Orders</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stat-card text-center">
                    <div class="stat-icon text-info"><i class="fas fa-users"></i></div>
                    <h3><?php echo $total_customers; ?></h3>
                    <p class="text-muted mb-0">Total Customers</p>
                </div>
            </div>
        </div>
        <div class="recent-orders">
            <h4 class="mb-4">Recent Orders</h4>
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Order ID</th>
                            <th>Customer</th>
                            <th>Date</th>
                            <th>Amount</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        if ($recent_orders && $recent_orders->num_rows > 0):
                            while($order = $recent_orders->fetch_assoc()): 
                        ?>
                        <tr>
                            <td>#<?php echo $order['id']; ?></td>
                            <td>
                                <?php echo isset($order['customer_name']) ? htmlspecialchars($order['customer_name']) : 'Customer #' . $order['customer_id']; ?>
                            </td>
                            <td><?php echo isset($order['created_at']) ? date('M d, Y', strtotime($order['created_at'])) : '-'; ?></td>
                            <td>Rs. <?php echo isset($order['total']) ? $order['total'] : '-'; ?></td>
                            <td>
                                <span class="badge bg-<?php 
                                    echo match(isset($order['status']) ? $order['status'] : '') {
                                        'pending' => 'warning',
                                        'processing' => 'info',
                                        'shipped' => 'primary',
                                        'delivered' => 'success',
                                        'cancelled' => 'danger',
                                        default => 'secondary'
                                    };
                                ?>">
                                    <?php echo isset($order['status']) ? ucfirst($order['status']) : 'Pending'; ?>
                                </span>
                            </td>
                            <td>
                                <a href="orders.php?customer_id=<?php echo $order['customer_id']; ?>" class="btn btn-sm btn-outline-primary">
                                    View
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
                                    <i class="fas fa-shopping-cart fa-2x mb-3"></i>
                                    <p class="mb-0">No recent orders found</p>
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