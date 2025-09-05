<!DOCTYPE html>
<html lang="en">
<?php
session_start();
include("partials/connect.php");

// Check if user is logged in
if(!isset($_SESSION['customer_id'])) {
    $_SESSION['error'] = "Please login or register to view your cart";
    header('Location: customerlogin.php');
    exit();
}

// Recommendations removed

include("partials/head.php");
?>
<body class="animsition">
<?php
if (isset($_SESSION['order_success'])) {
    echo '<div style="max-width:600px;margin:30px auto 0;" class="alert alert-success alert-dismissible fade show text-center" role="alert">'
        . htmlspecialchars($_SESSION['order_success']) .
        '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>';
    unset($_SESSION['order_success']);
}
?>
	
	<!-- Header -->
	<?php
	include("partials/header.php");
	?>

	<!-- Cart -->
	<div class="wrap-header-cart js-panel-cart">
		<div class="s-full js-hide-cart"></div>

		<div class="header-cart flex-col-l p-l-65 p-r-25">
			<div class="header-cart-title flex-w flex-sb-m p-b-8">
				<span class="mtext-103 cl2">
					Your Cart
				</span>

				<div class="fs-35 lh-10 cl2 p-lr-5 pointer hov-cl1 trans-04 js-hide-cart">
					<i class="zmdi zmdi-close"></i>
				</div>
			</div>
			
			<div class="header-cart-content flex-w js-pscroll">
				<ul class="header-cart-wrapitem w-full">
					<li class="header-cart-item flex-w flex-t m-b-12">
						<div class="header-cart-item-img">
							<img src="images/item-cart-01.jpg" alt="IMG">
						</div>

						<div class="header-cart-item-txt p-t-8">
							<a href="#" class="header-cart-item-name m-b-18 hov-cl1 trans-04">
								White Shirt Pleat
							</a>

							<span class="header-cart-item-info">
								1 x $19.00
							</span>
						</div>
					</li>

					<li class="header-cart-item flex-w flex-t m-b-12">
						<div class="header-cart-item-img">
							<img src="images/item-cart-02.jpg" alt="IMG">
						</div>

						<div class="header-cart-item-txt p-t-8">
							<a href="#" class="header-cart-item-name m-b-18 hov-cl1 trans-04">
								Converse All Star
							</a>

							<span class="header-cart-item-info">
								1 x $39.00
							</span>
						</div>
					</li>

					<li class="header-cart-item flex-w flex-t m-b-12">
						<div class="header-cart-item-img">
							<img src="images/item-cart-03.jpg" alt="IMG">
						</div>

						<div class="header-cart-item-txt p-t-8">
							<a href="#" class="header-cart-item-name m-b-18 hov-cl1 trans-04">
								Nixon Porter Leather
							</a>

							<span class="header-cart-item-info">
								1 x $17.00
							</span>
						</div>
					</li>
				</ul>
				
				<div class="w-full">
					<div class="header-cart-total w-full p-tb-40">
						Total: $75.00
					</div>

					<div class="header-cart-buttons flex-w w-full">
						<a href="shoping-cart.html" class="flex-c-m stext-101 cl0 size-107 bg3 bor2 hov-btn3 p-lr-15 trans-04 m-r-8 m-b-10">
							View Cart
						</a>

						<a href="shoping-cart.html" class="flex-c-m stext-101 cl0 size-107 bg3 bor2 hov-btn3 p-lr-15 trans-04 m-b-10">
							Check Out
						</a>
					</div>
				</div>
			</div>
		</div>
	</div>


	<!-- breadcrumb -->
	<br><br><br>
	<div class="container">
		<div class="bread-crumb flex-w p-l-25 p-r-15 p-t-30 p-lr-0-lg">
			<a href="index.php" class="stext-109 cl8 hov-cl1 trans-04">
				Home
				<i class="fa fa-angle-right m-l-9 m-r-10" aria-hidden="true"></i>
			</a>

			<span class="stext-109 cl4">
				Shoping Cart
			</span>
		</div>
	</div>
		

	<!-- Shoping Cart -->
	<div class="bg0 p-t-75 p-b-85">
		<div class="container">
			<div class="row" style="width:112%;">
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

								<?php
								include("partials/connect.php");
								
								if(isset($_SESSION['cart'])){
									$total=0;
									foreach($_SESSION['cart'] as $key=>$value){
										$total=$total+$value['item_price']*$value['quantity'];
									$temp_id=$value['item_id'];
									$sql = "Select * from products where id = $temp_id";
									$result=$conn->query($sql);
									$final=$result->fetch_assoc();
								?>

								<tr class="table_row">
									<td class="column-1">
										<div class="how-itemcart1">
											<img src="<?php echo str_replace('../', '', $final['picture']); ?>" alt="IMG">
										</div>
									</td>
									<td class="column-2"><?php echo $value['item_name']?></td>
									<td class="column-3">Rs. <?php echo $value['item_price']*$value['quantity']?></td>
									<td class="column-4">
										<form action="handler/cart_update.php" method="POST">	
										<div class="wrap-num-product flex-w m-l-auto m-r-0">
											<div class="btn-num-product-down cl8 hov-btn3 trans-04 flex-c-m">
												<i class="fs-16 zmdi zmdi-minus"></i>
											</div>

											<input name='quantity' class="mtext-104 cl3 txt-center num-product" type="number" name="num-product1" value="<?php echo $value['quantity']?>">
											<div class="btn-num-product-up cl8 hov-btn3 trans-04 flex-c-m">
												<i class="fs-16 zmdi zmdi-plus"></i>
											</div>
										</div>
										
									</td>
									
									<td class="column-5">
										<button class="btn btn-sm btn-outline-danger" name="update">Update
										</button>
											<input type="hidden" name="item_name" value="<?php echo $value['item_name']?>">
										</form>
									</td>

									<td class="column-6">
										<form action="handler/cart_remove.php" method="POST">
											<button class="btn btn-sm btn-outline-danger" name="remove">Remove</button>
											<input type="hidden" name="item_name" value="<?php echo $value['item_name']?>">
										</form>
									</td>
									
								</tr>
								<?php
								}
							}
						?>
						</table>
						</div>
						<!--
						<div class="flex-w flex-sb-m bor15 p-t-18 p-b-15 p-lr-40 p-lr-15-sm">
							<div class="flex-w flex-m m-r-20 m-tb-5">
							</div>

							<div class="flex-c-m stext-101 cl2 size-119 bg8 bor13 hov-btn3 p-lr-15 trans-04 pointer m-tb-10">
								Update Cart
							</div>
						</div>
						-->
					</div>
				</div>
				
				
				<div class="col-sm-10 col-lg-7 col-xl-5 m-lr-auto m-b-50"  style="position:relative;left:10px; ">
					<div class="bor10 p-lr-40 p-t-30 p-b-40 m-l-63 m-r-40 m-lr-0-xl p-lr-15-sm">
						<h4 class="mtext-109 cl2 p-b-30">
							Cart Totals
						</h4>

						<div class="flex-w flex-t p-b-13">
							<div class="size-208">
								<span class="stext-110 cl2">
									Subtotal:
								</span>
							</div>

							<div class="size-209">
								<span class="mtext-110 cl2">
									Rs. <?php 
									if(isset($_SESSION['cart'])){
									echo $total;}
									else{
										echo "0";
									}
									?>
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
								<span class="mtext-110 cl2">
									Rs. <?php 
									if(isset($_SESSION['cart'])){
									echo $total;}
									else{
										echo "0";
									}
									?>
								</span>
							</div>
						</div>

						<?php if(isset($_SESSION['cart']) && !empty($_SESSION['cart'])): ?>
							<a href="checkout.php" class="flex-c-m stext-101 cl0 size-116 bg3 bor14 hov-btn3 p-lr-15 trans-04 pointer d-flex justify-content-center align-items-center" style="text-decoration: none; display: inline-block; width: 100%; text-align: center;">
								Proceed to Checkout
							</a>
						<?php else: ?>
							<button class="flex-c-m stext-101 cl0 size-116 bg3 bor14 p-lr-15 d-flex justify-content-center align-items-center" style="opacity: 0.5; cursor: not-allowed; width: 100%; text-align: center;" disabled>
								Cart is Empty
							</button>
						<?php endif; ?>
					</div>
				</div>
			
			</div>
		</div>
	</div>
		
	
		

	<!-- Recommended Products removed -->

	<!-- Footer -->
	<?php include("partials/footer.php"); ?>


	<!-- Back to top -->
	<div class="btn-back-to-top" id="myBtn">
		<span class="symbol-btn-back-to-top">
			<i class="zmdi zmdi-chevron-up"></i>
		</span>
	</div>

<!--===============================================================================================-->	
	<script src="vendor/jquery/jquery-3.2.1.min.js"></script>
<!--===============================================================================================-->
	<script src="vendor/animsition/js/animsition.min.js"></script>
<!--===============================================================================================-->
	<script src="vendor/bootstrap/js/popper.js"></script>
	<script src="vendor/bootstrap/js/bootstrap.min.js"></script>
<!--===============================================================================================-->
	<script src="vendor/select2/select2.min.js"></script>
	<script>
		$(".js-select2").each(function(){
			$(this).select2({
				minimumResultsForSearch: 20,
				dropdownParent: $(this).next('.dropDownSelect2')
			});
		})
	</script>
<!--===============================================================================================-->
	<script src="vendor/MagnificPopup/jquery.magnific-popup.min.js"></script>
<!--===============================================================================================-->
	<script src="vendor/perfect-scrollbar/perfect-scrollbar.min.js"></script>
	<script>
		$('.js-pscroll').each(function(){
			$(this).css('position','relative');
			$(this).css('overflow','hidden');
			var ps = new PerfectScrollbar(this, {
				wheelSpeed: 1,
				scrollingThreshold: 1000,
				wheelPropagation: false,
			});

			$(window).on('resize', function(){
				ps.update();
			})
		});
	</script>
<!--===============================================================================================-->
	<script src="js/main.js"></script>

</body>
</html>