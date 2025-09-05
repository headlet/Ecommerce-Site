<?php
include("adminpartials/session.php");
include("../partials/connect.php");

// Fetch categories for the dropdown
$categories = $conn->query("SELECT * FROM categories ORDER BY name ASC");

// Handle messages
$message = '';
$messageType = '';

if (isset($_GET['error'])) {
    $message = $_GET['error'];
    $messageType = 'danger';
} elseif (isset($_GET['success'])) {
    $message = $_GET['success'];
    $messageType = 'success';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Product | Admin - Urban Wearables</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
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
        .form-section {
            max-width: 600px;
            margin: 0 auto;
        }
    </style>
</head>
<body>
    <div class="sidebar d-flex flex-column">
        <h3 class="text-center mb-4">Admin Panel</h3>
        <nav class="nav flex-column">
            <a class="nav-link" href="index.php"><i class="fas fa-home me-2"></i>Dashboard</a>
            <a class="nav-link active" href="products.php"><i class="fas fa-box me-2"></i>Products</a>
            <a class="nav-link" href="orders.php"><i class="fas fa-shopping-cart me-2"></i>Orders</a>
            <a class="nav-link" href="customers.php"><i class="fas fa-users me-2"></i>Customers</a>
            <a class="nav-link" href="categories.php"><i class="fas fa-tags me-2"></i>Categories</a>
            <a class="nav-link" href="logout.php"><i class="fas fa-sign-out-alt me-2"></i>Logout</a>
        </nav>
    </div>
    <div class="main-content">
        <div class="form-section">
            <h2 class="mb-4">Add New Product</h2>
            
            <?php if ($message): ?>
                <div class="alert alert-<?php echo $messageType; ?> alert-dismissible fade show" role="alert">
                    <?php echo htmlspecialchars($message); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <form action="../handler/producthandler.php" method="POST" enctype="multipart/form-data">
                <div class="mb-3">
                    <label for="name" class="form-label">Product Name</label>
                    <input type="text" class="form-control" id="name" name="name" required>
                </div>
                <div class="mb-3">
                    <label for="price" class="form-label">Price</label>
                    <input type="number" class="form-control" id="price" name="price" step="0.01" min="0" required>
                </div>
                <div class="mb-3">
                    <label for="category_id" class="form-label">Category</label>
                    <select class="form-control" id="category_id" name="category_id" required>
                        <?php
                        while($cat = $categories->fetch_assoc()) {
                            echo "<option value='" . $cat['id'] . "'>" . htmlspecialchars($cat['name']) . "</option>";
                        }
                        ?>
                    </select>
                </div>
                <div class="mb-3">
                    <label for="description" class="form-label">Description</label>
                    <textarea class="form-control" id="description" name="description" rows="3" required></textarea>
                </div>
                <div class="mb-3">
                    <label for="file" class="form-label">Product Image</label>
                    <input type="file" class="form-control" id="file" name="file" accept="image/*" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Product Features</label>
                    <div id="features-container">
                        <div class="feature-row mb-2">
                            <div class="row">
                                <div class="col">
                                    <input type="text" class="form-control" name="features[name][]" placeholder="Feature Name" required>
                                </div>
                                <div class="col">
                                    <input type="text" class="form-control" name="features[value][]" placeholder="Feature Value" required>
                                </div>
                                <div class="col-auto">
                                    <button type="button" class="btn btn-danger remove-feature"><i class="fas fa-times"></i></button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <button type="button" class="btn btn-secondary mt-2" id="add-feature">Add Another Feature</button>
                </div>
                <button type="submit" class="btn btn-success">Add Product</button>
                <a href="products.php" class="btn btn-secondary ms-2">Cancel</a>
            </form>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.getElementById('add-feature').addEventListener('click', function() {
            const container = document.getElementById('features-container');
            const newRow = document.createElement('div');
            newRow.className = 'feature-row mb-2';
            newRow.innerHTML = `
                <div class="row">
                    <div class="col">
                        <input type="text" class="form-control" name="features[name][]" placeholder="Feature Name" required>
                    </div>
                    <div class="col">
                        <input type="text" class="form-control" name="features[value][]" placeholder="Feature Value" required>
                    </div>
                    <div class="col-auto">
                        <button type="button" class="btn btn-danger remove-feature"><i class="fas fa-times"></i></button>
                    </div>
                </div>
            `;
            container.appendChild(newRow);
        });

        document.addEventListener('click', function(e) {
            if (e.target.classList.contains('remove-feature') || e.target.parentElement.classList.contains('remove-feature')) {
                const button = e.target.classList.contains('remove-feature') ? e.target : e.target.parentElement;
                button.closest('.feature-row').remove();
            }
        });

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