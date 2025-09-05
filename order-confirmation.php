<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include("partials/head.php");
include("partials/connect.php");
?>
<body class="animsition">
	<!-- Header -->
	<?php include("partials/header.php"); ?>

	<div class="container p-t-100 p-b-100" style="min-height: 100vh; display: flex; align-items: center; justify-content: center;">
		<div class="row justify-content-center w-100">
			<div class="col-md-8 col-lg-6 text-center">
				<div class="p-b-30">
					<?php
					$message = '';
					$messageType = 'info';
					
					if (isset($_SESSION['order_success'])) {
						$message = htmlspecialchars($_SESSION['order_success']);
						$messageType = 'success';
						unset($_SESSION['order_success']);
					} elseif (isset($_GET['success'])) {
						$message = htmlspecialchars($_GET['success']);
						$messageType = 'success';
					} elseif (isset($_GET['error'])) {
						$message = htmlspecialchars($_GET['error']);
						$messageType = 'danger';
					} else {
						$message = 'Thank you for your order!'; // Default message
						$messageType = 'success'; // Default success type
					}
					?>
					
					<?php if ($message): ?>
						<div class="alert alert-<?php echo $messageType; ?> alert-dismissible fade show" role="alert" style="font-size: 1.2rem;">
							<?php echo $message; ?>
							<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
						</div>
					<?php endif; ?>
				</div>
				
				<a href="index.php" class="btn btn-primary">Continue Shopping</a>
			</div>
		</div>
	</div>

	<!-- Footer -->
	<?php include("partials/footer.php"); ?>

	<!-- Back to top -->
	<div class="btn-back-to-top" id="myBtn">
		<span class="symbol-btn-back-to-top">
			<i class="zmdi zmdi-chevron-up"></i>
		</span>
	</div>

	<!-- Scripts -->
	<script src="vendor/jquery/jquery-3.2.1.min.js"></script>
	<script src="vendor/animsition/js/animsition.min.js"></script>
	<script src="vendor/bootstrap/js/popper.js"></script>
	<script src="vendor/bootstrap/js/bootstrap.min.js"></script>
	<script src="vendor/select2/select2.min.js"></script>
	<script src="js/main.js"></script>
</body>
</html> 