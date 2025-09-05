<?php
// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include("partials/connect.php");

// Store current page URL for redirect after login/registration
$current_page = $_SERVER['REQUEST_URI'];
if (!isset($_SESSION['customer_id'])) {
    $_SESSION['redirect_after_login'] = $current_page;
}
?>
<!-- Top Bar -->
<div class="bg-light py-1 border-bottom topbar-custom" id="topbar">
    <div class="container d-flex justify-content-between align-items-center">
        <div class="small text-muted" id="welcome-text">Welcome to Urban Wearables</div>
        <div class="d-flex align-items-center">
            <?php if(!empty($_SESSION['email'])): ?>
                <a href="handler/customerlogout.php" class="text-decoration-none me-3" id="logout-link">Log out</a>
            <?php else: ?>
                <a href="customerlogin.php?redirect=<?php echo urlencode($current_page); ?>" class="text-decoration-none me-3" id="login-link">Log in</a>
            <?php endif; ?>
            <a href="admin/login.php" class="text-decoration-none me-3" id="admin-link">Admin</a>
        </div>
    </div>
</div>
<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm" id="main-navbar">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center" href="index.php">
            <img src="images/icons/logo-01.png" alt="Urban Wearables Logo" width="48" height="48" class="me-2">
            <span class="fw-bold d-inline-block brand-text-mobile-hide" id="brand-text" style="display:inline-block;">Urban Wearables</span>
        </a>
        <a href="cart.php" class="btn btn-outline-primary position-relative d-lg-none order-2 order-lg-3 ms-auto" id="cart-btn-mobile">
            <i class="fas fa-shopping-cart"></i>
            <span class="visually-hidden" id="cart-label-mobile">Cart</span>
            <?php if(isset($_SESSION['cart']) && !empty($_SESSION['cart'])): ?>
                <?php 
                $cart_count = 0;
                foreach($_SESSION['cart'] as $item) {
                    $cart_count += $item['quantity'];
                }
                ?>
                <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size: 0.7rem; transform: translate(-50%, -50%);">
                    <?php echo $cart_count; ?>
                </span>
            <?php endif; ?>
        </a>
        <button class="navbar-toggler order-3 order-lg-2" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar" aria-controls="mainNavbar" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="mainNavbar">
            <ul class="navbar-nav ms-auto mb-2 mb-lg-0" id="nav-links">
                <li class="nav-item">
                    <a class="nav-link" href="index.php" id="nav-home">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="products.php" id="nav-shop">Shop</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="about.php" id="nav-about">About</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="contact.php" id="nav-contact">Contact</a>
                </li>
            </ul>
            <a href="cart.php" class="btn btn-outline-primary ms-lg-3 position-relative d-none d-lg-inline-block" id="cart-btn">
                <i class="fas fa-shopping-cart"></i>
                <span class="visually-hidden" id="cart-label">Cart</span>
                <?php if(isset($_SESSION['cart']) && !empty($_SESSION['cart'])): ?>
                    <?php 
                    $cart_count = 0;
                    foreach($_SESSION['cart'] as $item) {
                        $cart_count += $item['quantity'];
                    }
                    ?>
                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size: 0.7rem; transform: translate(-50%, -50%);">
                        <?php echo $cart_count; ?>
                    </span>
                <?php endif; ?>
            </a>
        </div>
    </div>
</nav>
<!-- Bootstrap 5 JS (for navbar toggling) -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
<!-- FontAwesome for icons -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
<style>
    .product-img-fixed {
        width: 300px;
        height: 300px;
        object-fit: cover;
        border-radius: 12px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        background: #fff;
        display: block;
        margin-left: auto;
        margin-right: auto;
    }
    @media (max-width: 500px) {
        .product-img-fixed {
            width: 100%;
            height: 200px;
        }
    }
    @media (max-width: 480px) {
      #brand-text {
        display: none !important;
      }
    }
</style>
<script>
// Dark mode toggle
function setDarkMode(enabled) {
    if (enabled) {
        document.body.classList.add('dark-mode');
        document.documentElement.classList.add('dark-mode');
        localStorage.setItem('darkMode', '1');
    } else {
        document.body.classList.remove('dark-mode');
        document.documentElement.classList.remove('dark-mode');
        localStorage.setItem('darkMode', '0');
    }
}
document.addEventListener('DOMContentLoaded', function() {
    // Dark mode
    const darkModeToggle = document.getElementById('darkModeToggle');
    if (localStorage.getItem('darkMode') === '1') {
        setDarkMode(true);
    }
    darkModeToggle.addEventListener('click', function() {
        setDarkMode(!document.body.classList.contains('dark-mode'));
    });
});
</script>