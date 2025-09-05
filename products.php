<!DOCTYPE html>
<html lang="en">
<?php
include("partials/head.php");
include("partials/connect.php");
//filtering by category
if (isset($_GET['category_id']) && ctype_digit($_GET['category_id'])) {
                    $catId = (int)$_GET['category_id'];
                    $sql = "SELECT * FROM products WHERE category_id = $catId";
                } else {
                    $sql = "SELECT * FROM products";
                }
                $results = $conn->query($sql);
?>
<head>
<style>
/* Simple horizontal category scroller */
.cat-scroll-wrapper { overflow-x: auto; -ms-overflow-style: none; scrollbar-width: none; }
.cat-scroll-wrapper::-webkit-scrollbar { display: none; }
.cat-scroll { display: flex; gap: 12px; align-items: center; padding: 8px 4px; }
.cat-pill { display: inline-block; padding: 8px 16px; border-radius: 999px; text-decoration: none; border: 1px solid #eee; color: #333; background: #fff; white-space: nowrap; font-weight: 600; }
.cat-pill.active, .cat-pill:hover { background: #333; color: #fff; border-color: #333; }
/* Arrow controls */
.cat-scroll-container { position: relative; display: flex; align-items: center; gap: 8px; width: 85vw; }
.cat-arrow { border: none; background: #fff; color: #333; width: 36px; height: 36px; border-radius: 50%; box-shadow: 0 2px 8px rgba(0,0,0,0.08); cursor: pointer; font-size: 18px; line-height: 36px; text-align: center; }
.cat-arrow:disabled { opacity: 0.3; cursor: default; }
</style>
</head>
<body class="animsition">
	
	<!-- Header -->
	<?php
	include("partials/header.php");
	?>
	
	<br><br>
	<?php include('partials/toast.php'); ?>
	<!-- Product -->
	<div class="bg0 m-t-23 p-b-140">
		<div class="container">
			<div class="flex-w flex-sb-m p-b-52">
				<?php
				// Fetch categories for scroller
				$categories = [];
				$catRes = $conn->query("SELECT id, name FROM categories ORDER BY name ASC");
				if ($catRes) { while ($row = $catRes->fetch_assoc()) { $categories[] = $row; } }
				$activeCategoryId = isset($_GET['category_id']) ? (int)$_GET['category_id'] : 0;
				?>
				<div class="cat-scroll-container" aria-label="Categories">
					<button type="button" class="cat-arrow" id="catLeft" aria-label="Scroll left">‹</button>
					<div class="cat-scroll-wrapper" id="catScroll">
						<div class="cat-scroll">
							<a href="products.php" class="cat-pill<?php echo $activeCategoryId ? '' : ' active'; ?>">All</a>
							<?php foreach ($categories as $cat): ?>
								<a href="products.php?category_id=<?php echo (int)$cat['id']; ?>" class="cat-pill<?php echo ($activeCategoryId === (int)$cat['id']) ? ' active' : ''; ?>">
									<?php echo htmlspecialchars($cat['name']); ?>
								</a>
							<?php endforeach; ?>
						</div>
					</div>
					<button type="button" class="cat-arrow" id="catRight" aria-label="Scroll right">›</button>
				</div>
			</div>

			<div class="row isotope-grid">
                <?php
                // Filter by category if provided
                while($final = $results->fetch_assoc()) {
				?>
				<div class="col-sm-6 col-md-4 col-lg-3 p-b-35 isotope-item <?php echo $final['category_id']?>">
					<!-- Block2 -->
					<div class="block2">
						<div class="block2-pic hov-img0">
							<img src="<?php echo str_replace('../', '', $final['picture'])?>" alt="IMG-PRODUCT" class="product-img-fixed">

							<a href="details.php?details_id=<?php echo (int)$final['id']?>" class="block2-btn flex-c-m stext-103 cl2 size-102 bg0 bor2 hov-btn1 p-lr-15 trans-04">
								Quick View
							</a>
						</div>

						<div class="block2-txt flex-w flex-t p-t-14">
							<div class="block2-txt-child1 flex-col-l ">
								<a href="details.php?details_id=<?php echo (int)$final['id']?>" class="stext-104 cl4 hov-cl1 trans-04 js-name-b2 p-b-6">
									<?php echo htmlspecialchars($final['name'])?>
								</a>

								<span class="stext-105 cl3">
									Rs. <?php echo number_format($final['price'], 2)?>
								</span>
							</div>

							<div class="block2-txt-child2 flex-r p-t-3">
								<form action="handler/cart_handler.php" method="POST" class="flex-w flex-m">
									<div class="product-actions" style="display: flex; justify-content: center; gap: 10px; margin-top: 16px;">
										<?php if(isset($_SESSION['customer_id'])): ?>
											<button type="submit" name="add_to_cart" class="btn btn-primary btn-sm" style="border-radius: 6px; font-weight: 500; min-width: 110px;">
												<i class="fas fa-shopping-cart"></i> Add to Cart
											</button>
											<a href="checkout.php?product_id=<?php echo (int)$final['id']?>" class="btn btn-warning btn-sm" style="border-radius: 6px; font-weight: 500; min-width: 90px; color: #fff;">
												<i class="fas fa-bolt"></i> Buy Now
											</a>
										<?php else: ?>
											<button type="button" onclick="window.location.href='customerlogin.php'" class="btn btn-primary btn-sm" style="border-radius: 6px; font-weight: 500; min-width: 110px;">
												<i class="fas fa-shopping-cart"></i> Add to Cart
											</button>
											<a href="customerlogin.php" class="btn btn-warning btn-sm" style="border-radius: 6px; font-weight: 500; min-width: 90px; color: #fff;">
												<i class="fas fa-bolt"></i> Buy Now
											</a>
										<?php endif; ?>
									</div>

									<input type="hidden" name="product_id" value="<?php echo (int)$final['id']?>">
									<input type="hidden" name="product_name" value="<?php echo htmlspecialchars($final['name'])?>">
									<input type="hidden" name="product_price" value="<?php echo (float)$final['price']?>">
									<input type="hidden" name="product_image" value="<?php echo htmlspecialchars(str_replace('../', '', $final['picture']))?>">
								</form>
							</div>
						</div>
					</div>
				</div>
				<?php } ?>


				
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

	<!--===============================================================================================-->	
	<script src="vendor/jquery/jquery-3.2.1.min.js"></script>
<!--===============================================================================================-->
	<script src="vendor/animsition/js/animsition.min.js"></script>
<!--===============================================================================================-->
	<script src="vendor/bootstrap/js/popper.js"></script>
	<script src="vendor/bootstrap/js/bootstrap.min.js"></script>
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

<?php
// Display messages
if(isset($_SESSION['message'])) {
    echo '<script>window.addEventListener("DOMContentLoaded",function(){showCartToast("'.addslashes($_SESSION['message']).'");});</script>';
    unset($_SESSION['message']);
}
if(isset($_GET['error'])) {
    echo '<script>window.addEventListener("DOMContentLoaded",function(){showCartToast("'.addslashes(htmlspecialchars($_GET['error'])).'","danger");});</script>';
}
?>

	<script>
	(function(){
		var wrap = document.getElementById('catScroll');
		if (!wrap) return;
		var btnL = document.getElementById('catLeft');
		var btnR = document.getElementById('catRight');
		var step = 220;
		function updateArrows(){
			btnL.disabled = wrap.scrollLeft <= 0;
			btnR.disabled = Math.ceil(wrap.scrollLeft + wrap.clientWidth) >= wrap.scrollWidth;
		}
		btnL.addEventListener('click', function(){ wrap.scrollBy({left: -step, behavior: 'smooth'}); setTimeout(updateArrows, 250); });
		btnR.addEventListener('click', function(){ wrap.scrollBy({left: step, behavior: 'smooth'}); setTimeout(updateArrows, 250); });
		wrap.addEventListener('scroll', updateArrows);
		window.addEventListener('resize', updateArrows);
		updateArrows();
	})();
	</script>

</body>
</html>