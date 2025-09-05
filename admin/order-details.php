<?php
session_start();
include("../partials/connect.php");

// Check if admin is logged in
if(!isset($_SESSION['admin_id'])) {
    header('location: login.php');
    exit();
}

// Get order ID from URL
$order_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if($order_id <= 0) {
    header('location: orders.php');
    exit();
}

// Get order details with customer information
$order_query = "SELECT o.*, c.name as customer_name, c.email as customer_email, c.phone as customer_phone,
                c.address as customer_address
                FROM orders o 
                LEFT JOIN customers c ON o.customer_id = c.id 
                WHERE o.id = ?";
$stmt = $conn->prepare($order_query);
if (!$stmt) {
    die('Database error: ' . $conn->error);
}
$stmt->bind_param("i", $order_id);
$stmt->execute();
$order = $stmt->get_result()->fetch_assoc();

if(!$order) {
    header('location: orders.php');
    exit();
}

// Get order items
$items_query = "SELECT oi.*, p.name as product_name, p.image as product_image
                FROM order_items oi
                LEFT JOIN products p ON oi.product_id = p.id
                WHERE oi.order_id = ?";
$stmt = $conn->prepare($items_query);
if (!$stmt) {
    die('Database error: ' . $conn->error);
}
$stmt->bind_param("i", $order_id);
$stmt->execute();
$items = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Details - Urban Wearables</title>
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
        .order-details {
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
        .product-image {
            width: 50px;
            height: 50px;
            object-fit: cover;
            border-radius: 4px;
        }
    </style>
</head>
<body>
    <div class="sidebar d-flex flex-column">
        <h3 class="text-center mb-4">Admin Panel</h3>
        <nav class="nav flex-column">
            <a class="nav-link" href="index.php"><i class="fas fa-home me-2"></i>Dashboard</a>
            <a class="nav-link" href="products.php"><i class="fas fa-box me-2"></i>Products</a>
            <a class="nav-link active" href="orders.php"><i class="fas fa-shopping-cart me-2"></i>Orders</a>
            <a class="nav-link" href="customers.php"><i class="fas fa-users me-2"></i>Customers</a>
            <a class="nav-link" href="categories.php"><i class="fas fa-tags me-2"></i>Categories</a>
            <a class="nav-link" href="logout.php"><i class="fas fa-sign-out-alt me-2"></i>Logout</a>
        </nav>
    </div>
    <div class="main-content">
        <div class="dashboard-header">
            <h2>Order Details #<?php echo $order['id']; ?></h2>
            <a href="orders.php" class="btn btn-outline-primary">
                <i class="fas fa-arrow-left me-2"></i>Back to Orders
            </a>
        </div>

        <div class="row">
            <div class="col-md-4">
                <div class="order-details mb-4">
                    <h4 class="mb-3">Customer Information</h4>
                    <p><strong>Name:</strong> <?php echo $order['customer_name']; ?></p>
                    <p><strong>Email:</strong> <?php echo $order['customer_email']; ?></p>
                    <p><strong>Phone:</strong> <?php echo $order['customer_phone']; ?></p>
                    <p><strong>Address:</strong> <?php echo $order['customer_address']; ?></p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="order-details mb-4">
                    <h4 class="mb-3">Order Information</h4>
                    <p><strong>Order Date:</strong> <?php echo date('M d, Y H:i', strtotime($order['order_date'])); ?></p>
                    <p><strong>Status:</strong> 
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
                    </p>
                    <p><strong>Payment Method:</strong> <?php echo ucfirst($order['payment_method']); ?></p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="order-details mb-4">
                    <h4 class="mb-3">Order Summary</h4>
                    <p><strong>Subtotal:</strong> Rs. <?php echo $order['total_amount']; ?></p>
                    <p><strong>Shipping:</strong> Rs. <?php echo $order['shipping_cost']; ?></p>
                    <p><strong>Total:</strong> Rs. <?php echo $order['total_amount'] + $order['shipping_cost']; ?></p>
                </div>
            </div>
        </div>

        <div class="order-details">
            <h4 class="mb-3">Order Items</h4>
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Product</th>
                            <th>Price</th>
                            <th>Quantity</th>
                            <th>Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($item = $items->fetch_assoc()): ?>
                        <tr>
                            <td>
                                <div class="d-flex align-items-center">
                                    <img src="../<?php echo $item['product_image']; ?>" alt="<?php echo $item['product_name']; ?>" class="product-image me-3">
                                    <div><?php echo $item['product_name']; ?></div>
                                </div>
                            </td>
                            <td>Rs. <?php echo $item['price']; ?></td>
                            <td><?php echo $item['quantity']; ?></td>
                            <td>Rs. <?php echo $item['price'] * $item['quantity']; ?></td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html> 