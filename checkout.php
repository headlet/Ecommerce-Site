<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include("partials/connect.php");

// eSewa integration: handle eSewa payment request
if(isset($_POST['place_order']) && isset($_POST['payment']) && $_POST['payment'] === 'esewa') {
    // Instead of using ESewaPayment class, POST to esewa/initiate.php
    $_SESSION['pending_order'] = [
        'customer_id' => $_SESSION['customer_id'],
        'total' => $_POST['total'],
        'location' => $_POST['location'],
        'contact' => $_POST['contact'],
        'payment_method' => $_POST['payment'],
        'items' => isset($_SESSION['cart']) ? array_map(function($item) {
            return [
                'product_id' => $item['item_id'],
                'quantity' => $item['quantity'],
                'price' => $item['item_price']
            ];
        }, $_SESSION['cart']) : (
            isset($_POST['product_id']) ? [
                [
                    'product_id' => $_POST['product_id'],
                    'quantity' => $_POST['quantity'],
                    'price' => $_POST['total']
                ]
            ] : []
        ),
        'timestamp' => time()
    ];
    // Redirect to esewa/initiate.php to handle payment initiation
    header('Location: esewa/initiate.php');
    exit();
}

// Check if user is logged in
if(!isset($_SESSION['customer_id'])) {
    $_SESSION['error'] = "Please login or register to proceed with checkout";
    header('Location: customerlogin.php');
    exit();
}

include("partials/head.php");

// Get product details if product_id is provided
$product = null;
if(isset($_GET['product_id'])) {
    $product_id = $_GET['product_id'];
    $sql = "SELECT * FROM products WHERE id = $product_id";
    $result = $conn->query($sql);
    if($result->num_rows > 0) {
        $product = $result->fetch_assoc();
    }
}

// Calculate cart total once
$cart_total = 0;
if(isset($_SESSION['cart']) && !empty($_SESSION['cart'])) {
    foreach($_SESSION['cart'] as $item) {
        $cart_total += $item['item_price'] * $item['quantity'];
    }
} elseif($product) {
    $cart_total = $product['price'];
}
?>
<body class="animsition">
    <!-- Header -->
    <?php include("partials/header.php"); ?>

    <!-- breadcrumb -->
    <div class="container">
        <div class="bread-crumb flex-w p-l-25 p-r-15 p-t-30 p-lr-0-lg">
            <a href="index.php" class="stext-109 cl8 hov-cl1 trans-04">
                Home
                <i class="fa fa-angle-right m-l-9 m-r-10" aria-hidden="true"></i>
            </a>
            <span class="stext-109 cl4">
                Checkout
            </span>
        </div>
    </div>

    <!-- Checkout -->
    <div class="bg0 p-t-75 p-b-85">
        <div class="container">
            <div class="row">
                <div class="col-lg-10 col-xl-7 m-lr-auto m-b-50">
                    <div class="m-l-25 m-r--38 m-lr-0-xl">
                        <div class="wrap-table-shopping-cart">
                            <table class="table-shopping-cart">
                                <tr class="table_head">
                                    <th class="column-1">Product</th>
                                    <th class="column-2"></th>
                                    <th class="column-3">Price</th>
                                    <th class="column-4">Quantity</th>
                                    <th class="column-5">Update</th>
                                    <th class="column-6">Action</th>
                                </tr>

                                <?php if(isset($_SESSION['cart']) && !empty($_SESSION['cart'])): ?>
                                    <!-- Display cart items -->
                                    <?php foreach($_SESSION['cart'] as $item): ?>
                                    <tr class="table_row">
                                        <td class="column-1">
                                            <div class="how-itemcart1">
                                                <img src="<?php echo str_replace('../', '', $item['item_image']); ?>" alt="IMG">
                                            </div>
                                        </td>
                                        <td class="column-2"><?php echo $item['item_name']; ?></td>
                                        <td class="column-3">Rs. <?php echo $item['item_price'] * $item['quantity']; ?></td>
                                        <td class="column-4">
                                            <form action="handler/cart_update.php" method="POST">	
                                                <div class="wrap-num-product flex-w m-l-auto m-r-0">
                                                    <div class="btn-num-product-down cl8 hov-btn3 trans-04 flex-c-m">
                                                        <i class="fs-16 zmdi zmdi-minus"></i>
                                                    </div>

                                                    <input name='quantity' class="mtext-104 cl3 txt-center num-product" type="number" value="<?php echo $item['quantity']?>">
                                                    <div class="btn-num-product-up cl8 hov-btn3 trans-04 flex-c-m">
                                                        <i class="fs-16 zmdi zmdi-plus"></i>
                                                    </div>
                                                </div>
                                        </td>
                                        
                                        <td class="column-5">
                                            <button class="btn btn-sm btn-outline-danger" name="update">Update</button>
                                            <input type="hidden" name="item_name" value="<?php echo $item['item_name']?>">
                                            <input type="hidden" name="source" value="checkout">
                                            </form>
                                        </td>

                                        <td class="column-6">
                                            <form action="handler/cart_remove.php" method="POST">
                                                <button class="btn btn-sm btn-outline-danger" name="remove">Remove</button>
                                                <input type="hidden" name="item_name" value="<?php echo $item['item_name']?>">
                                                <input type="hidden" name="source" value="checkout">
                                            </form>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                <?php elseif($product): ?>
                                    <!-- Display single product -->
                                    <tr class="table_row">
                                        <td class="column-1">
                                            <div class="how-itemcart1">
                                                <img src="<?php echo str_replace('../', '', $product['picture']); ?>" alt="IMG">
                                            </div>
                                        </td>
                                        <td class="column-2"><?php echo $product['name']; ?></td>
                                        <td class="column-3">Rs. <?php echo $product['price']; ?></td>
                                        <td class="column-4">
                                            <form action="handler/cart_update.php<?php echo isset($_GET['product_id']) ? '?product_id=' . $_GET['product_id'] : ''; ?>" method="POST">	
                                                <div class="wrap-num-product flex-w m-l-auto m-r-0">
                                                    <div class="btn-num-product-down cl8 hov-btn3 trans-04 flex-c-m">
                                                        <i class="fs-16 zmdi zmdi-minus"></i>
                                                    </div>

                                                    <input name='quantity' class="mtext-104 cl3 txt-center num-product" type="number" value="1">
                                                    <div class="btn-num-product-up cl8 hov-btn3 trans-04 flex-c-m">
                                                        <i class="fs-16 zmdi zmdi-plus"></i>
                                                    </div>
                                                </div>
                                        </td>
                                        
                                        <td class="column-5">
                                            <button class="btn btn-sm btn-outline-danger" name="update">Update</button>
                                            <input type="hidden" name="item_name" value="<?php echo $product['name']?>">
                                            <input type="hidden" name="source" value="checkout">
                                            </form>
                                        </td>

                                        <td class="column-6">
                                            <form action="handler/cart_remove.php<?php echo isset($_GET['product_id']) ? '?product_id=' . $_GET['product_id'] : ''; ?>" method="POST">
                                                <button class="btn btn-sm btn-outline-danger" name="remove">Remove</button>
                                                <input type="hidden" name="item_name" value="<?php echo $product['name']?>">
                                                <input type="hidden" name="source" value="checkout">
                                            </form>
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="col-sm-10 col-lg-7 col-xl-5 m-lr-auto m-b-50">
                    <div class="bor10 p-lr-40 p-t-30 p-b-40 m-l-63 m-r-40 m-lr-0-xl p-lr-15-sm">
                        <h4 class="mtext-109 cl2 p-b-30">
                            Order Summary
                        </h4>

                        <div class="flex-w flex-t bor12 p-b-13">
                            <div class="size-208">
                                <span class="stext-110 cl2">
                                    Subtotal:
                                </span>
                            </div>

                            <div class="size-209">
                                <span class="mtext-110 cl2" id="subtotal">
                                    Rs. <?php echo $cart_total; ?>
                                </span>
                            </div>
                        </div>

                        <div class="flex-w flex-t p-t-27 p-b-33">
                            <div class="size-208">
                                <span class="mtext-101 cl2">
                                    Total:
                                </span>
                            </div>

                            <div class="size-209 p-t-1">
                                <span class="mtext-110 cl2" id="total">
                                    Rs. <?php echo $cart_total; ?>
                                </span>
                            </div>
                        </div>

                        <form id="checkoutForm" action="<?php echo $_SERVER['PHP_SELF'] . (isset($_GET['product_id']) ? '?product_id=' . $_GET['product_id'] : ''); ?>" method="POST">
                            <?php if($product): ?>
                                <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                                <input type="hidden" name="quantity" value="1">
                            <?php endif; ?>
                            <input type="hidden" name="total" id="total_price" value="<?php echo $cart_total; ?>">
                            
                            <div class="mb-3">
                                <label for="payment" class="form-label fw-bold mb-2">Payment Method</label>
                                <select class="form-select" name="payment" id="payment" required>
                                    <option value="">Select payment method...</option>
                                    <option value="cod">Cash on Delivery</option>
                                    <option value="esewa">eSewa</option>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label for="location" class="form-label fw-bold mb-2">Shipping Address</label>
                                <input class="form-control" type="text" name="location" id="location" placeholder="Enter your address" required>
                            </div>
                            
                            <div class="mb-4">
                                <label for="contact" class="form-label fw-bold mb-2">Phone Number</label>
                                <input class="form-control" type="tel" name="contact" id="contact" placeholder="Enter your phone number" required>
                            </div>
                            
                            <button type="submit" name="place_order" class="btn btn-primary w-100 py-3 fw-bold">
                                Place Order
                            </button>
                        </form>
                    </div>
                </div>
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

    <?php include("partials/scripts.php"); ?>

    <script>
        $(document).ready(function() {
            var originalPrices = <?php 
                if(isset($_SESSION['cart']) && !empty($_SESSION['cart'])) {
                    echo json_encode(array_map(function($item) { return $item['item_price']; }, $_SESSION['cart']));
                } else {
                    echo '[]';
                }
            ?>;
            var singleProductPrice = <?php echo $product ? $product['price'] : 0; ?>;

            function updateTotals() {
                var total = 0;
                
                if (originalPrices.length > 0) {
                    $('.num-product').each(function(index) {
                        var quantity = parseInt($(this).val()) || 1;
                        var price = originalPrices[index] * quantity;
                        $(this).closest('tr').find('.column-3').text('Rs. ' + price);
                        total += price;
                    });
                } else if (singleProductPrice > 0) {
                    var quantity = parseInt($('.num-product').val()) || 1;
                    total = singleProductPrice * quantity;
                }
                
                $('#subtotal, #total').text('Rs. ' + total);
                $('#total_price').val(total);
            }

            $('.btn-num-product-up').on('click', function() {
                $(this).next('.num-product').val(parseInt($(this).next('.num-product').val()) + 1);
                updateTotals();
            });

            $('.btn-num-product-down').on('click', function() {
                var input = $(this).prev('.num-product');
                var val = parseInt(input.val());
                if (val > 1) {
                    input.val(val - 1);
                    updateTotals();
                }
            });

            $('.num-product').on('change', function() {
                if (parseInt($(this).val()) < 1) $(this).val(1);
                updateTotals();
            });

            $('#payment').on('change', function() {
                var button = $('button[name="place_order"]');
                var form = $('#checkoutForm');
                var defaultAction = '<?php echo $_SERVER['PHP_SELF'] . (isset($_GET['product_id']) ? '?product_id=' . $_GET['product_id'] : ''); ?>';
                
                if (this.value === 'esewa') {
                    button.text('Pay with eSewa').css('backgroundColor', '#60c843');
                    form.attr('action', defaultAction);
                } else if (this.value === 'cod') {
                    button.text('Place Order').css('backgroundColor', '#717fe0');
                    form.attr('action', 'handler/orderhandler.php');
                } else {
                    form.attr('action', defaultAction);
                }
            });
        });
    </script>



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
					
					// Debug: Check GET parameters
					// echo '<pre>' . print_r($_GET, true) . '</pre>';
					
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
</body>
</html> 
