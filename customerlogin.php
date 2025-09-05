<?php
// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include("partials/connect.php");

// Get redirect URL from query parameter or session
$redirect_url = 'index.php';

// If user is already logged in, redirect them BEFORE any output
if (isset($_SESSION['customer_id'])) {
    header('Location: ' . $redirect_url);
    exit();
}

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <title>Customer Login - Urban Wearables</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- CSS Files -->
    <link rel="stylesheet" type="text/css" href="vendor/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" type="text/css" href="fonts/font-awesome-4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" type="text/css" href="fonts/iconic/css/material-design-iconic-font.min.css">
    <link rel="stylesheet" type="text/css" href="fonts/linearicons-v1.0.0/icon-font.min.css">
    <link rel="stylesheet" type="text/css" href="vendor/animate/animate.css">
    <link rel="stylesheet" type="text/css" href="vendor/css-hamburgers/hamburgers.min.css">
    <link rel="stylesheet" type="text/css" href="vendor/animsition/css/animsition.min.css">
    <link rel="stylesheet" type="text/css" href="vendor/select2/select2.min.css">
    <link rel="stylesheet" type="text/css" href="vendor/perfect-scrollbar/perfect-scrollbar.css">
    <link rel="stylesheet" type="text/css" href="css/util.css">
    <link rel="stylesheet" type="text/css" href="css/main.css">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>

<body class="animsition">
    <!-- Loading animation -->

    <div class="loading">
        <div class="loading-spinner"></div>
    </div>

    <?php include("partials/header.php"); ?>

    <section class="bg-img1 txt-center p-lr-15 p-tb-92" style="background-image: url('images/bg-01.jpg');">
        <h2 class="ltext-105 cl0 txt-center">Customer Login</h2>
    </section>

    <section class="bg0 p-t-104 p-b-116" style="min-height:60vh;display:flex;align-items:center;justify-content:center;">

        <div class="container" style="display:flex;justify-content:center;align-items:center;min-height:50vh;">
            <div class="flex-w flex-tr" style="width:100%;justify-content:center;">
                <div class="size-210 bor10 p-lr-70 p-t-55 p-b-70 p-lr-15-lg w-full-md" style="margin:auto;max-width:400px;">
                    <form action="handler/customerlogin.php?redirect=<?php echo urlencode($redirect_url); ?>" method="POST">
                        <h4 class="mtext-105 cl2 txt-center p-b-30">Log in</h4>
                        
                        <?php
                        if (isset($_SESSION['error'])) {
                            echo "<div class='alert alert-danger' style='margin-bottom:15px;'>"
                                . htmlspecialchars($_SESSION['error']) .
                                "</div>";
                            unset($_SESSION['error']); 
                        }
                        if (isset($_SESSION['error'])): ?>
                            <div class="alert alert-danger text-center">
                                <?= htmlspecialchars($_SESSION['error']); ?>
                            </div>
                            <?php unset($_SESSION['error']); ?>
                        <?php endif; ?>

                        <div class="bor8 m-b-20 how-pos4-parent">
                            <input class="stext-111 cl2 plh3 size-116 p-l-62 p-r-30" type="text" name="email" placeholder="Your Email Address">
                            <img class="how-pos4 pointer-none" src="images/icons/icon-email.png" alt="ICON">
                        </div>
                        <div class="bor8 m-b-30">
                            <input class="stext-111 cl2 plh3 size-116 p-l-62 p-r-30" type="password" name="password" placeholder="Password">
                        </div>
                        <button class="flex-c-m stext-101 cl0 size-121 bg3 bor1 hov-btn3 p-lr-15 trans-04 pointer" name="signin">Sign in</button>
                    </form>
                    <div style="margin-top:20px;text-align:center;">
                        <a href="customersignup.php?redirect=<?php echo urlencode($redirect_url); ?>">Don't have an account? Register</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <?php include("partials/footer.php"); ?>

    <!-- Back to top -->
    <div class="btn-back-to-top" id="myBtn">
        <span class="symbol-btn-back-to-top">
            <i class="zmdi zmdi-chevron-up"></i>
        </span>
    </div>

    <?php include("partials/scripts.php"); ?>
</body>

</html>