<?php
// Start session at the very beginning
if (session_status() === PHP_SESSION_NONE) {
	session_start();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<title>Urban Wearables - Your Premier Fashion Destination</title>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<meta name="description" content="Discover the latest trends in fashion and lifestyle at Urban Wearables. Shop for clothing, accessories, and more.">
	<meta name="keywords" content="fashion, clothing, accessories, lifestyle, urban wearables, shopping">
	<meta name="author" content="Urban Wearables">
	
	<!-- Open Graph Meta Tags -->
	<meta property="og:title" content="Urban Wearables - Your Premier Fashion Destination">
	<meta property="og:description" content="Discover the latest trends in fashion and lifestyle at Urban Wearables.">
	<meta property="og:type" content="website">
	<meta property="og:url" content="<?php echo (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]"; ?>">
	<meta property="og:image" content="<?php echo (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://$_SERVER[HTTP_HOST]"; ?>/images/icons/logo-01.png">
	
	<!-- Twitter Card Meta Tags -->
	<meta name="twitter:card" content="summary_large_image">
	<meta name="twitter:title" content="Urban Wearables - Your Premier Fashion Destination">
	<meta name="twitter:description" content="Discover the latest trends in fashion and lifestyle at Urban Wearables.">
	<meta name="twitter:image" content="<?php echo (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://$_SERVER[HTTP_HOST]"; ?>/images/icons/logo-01.png">
	
	<!-- Favicon -->
	<link rel="icon" type="image/x-icon" href="images/icons/favicon.ico">
	<link rel="apple-touch-icon" sizes="180x180" href="images/icons/apple-touch-icon.png">
	<link rel="icon" type="image/png" sizes="32x32" href="images/icons/favicon-32x32.png">
	<link rel="icon" type="image/png" sizes="16x16" href="images/icons/favicon-16x16.png">
	
	<!-- Google Fonts -->
	<link rel="preconnect" href="https://fonts.googleapis.com">
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
	<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
	
	<!-- CSS Files -->
	<link rel="stylesheet" type="text/css" href="vendor/bootstrap/css/bootstrap.min.css">
	<link rel="stylesheet" type="text/css" href="fonts/font-awesome-4.7.0/css/font-awesome.min.css">
	<link rel="stylesheet" type="text/css" href="fonts/iconic/css/material-design-iconic-font.min.css">
	<link rel="stylesheet" type="text/css" href="fonts/linearicons-v1.0.0/icon-font.min.css">
	<link rel="stylesheet" type="text/css" href="vendor/animate/animate.css">
	<link rel="stylesheet" type="text/css" href="vendor/css-hamburgers/hamburgers.min.css">
	<link rel="stylesheet" type="text/css" href="vendor/animsition/css/animsition.min.css">
	<link rel="stylesheet" type="text/css" href="vendor/select2/select2.min.css">
	<link rel="stylesheet" type="text/css" href="vendor/daterangepicker/daterangepicker.css">
	<link rel="stylesheet" type="text/css" href="vendor/slick/slick.css">
	<link rel="stylesheet" type="text/css" href="vendor/MagnificPopup/magnific-popup.css">
	<link rel="stylesheet" type="text/css" href="vendor/perfect-scrollbar/perfect-scrollbar.css">
	<link rel="stylesheet" type="text/css" href="css/util.css">
	<link rel="stylesheet" type="text/css" href="css/main.css">
	
	<!-- Structured Data -->
	<script type="application/ld+json">
	{
		"@context": "https://schema.org",
		"@type": "Store",
		"name": "Urban Wearables",
		"description": "Your premier destination for fashion and lifestyle products",
		"url": "<?php echo (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://$_SERVER[HTTP_HOST]"; ?>",
		"logo": "<?php echo (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://$_SERVER[HTTP_HOST]"; ?>/images/icons/logo-01.png",
		"address": {
			"@type": "PostalAddress",
			"addressCountry": "Nepal"
		}
	}
	</script>
	
	<!-- Custom CSS for enhanced UI -->
	<style>
		:root {
			--primary-color: #717fe0;
			--secondary-color: #333;
			--accent-color: #ffd700;
			--text-color: #333;
			--background-color: #fff;
		}
		
		body {
			font-family: 'Poppins', sans-serif;
			line-height: 1.6;
			color: var(--text-color);
			background-color: var(--background-color);
		}
		
		.product-card {
			transition: transform 0.3s ease, box-shadow 0.3s ease;
			border-radius: 12px;
			overflow: hidden;
		}
		
		.product-card:hover {
			transform: translateY(-5px);
			box-shadow: 0 8px 24px rgba(0,0,0,0.12);
		}
		
		.btn-primary {
			background-color: var(--primary-color);
			border-color: var(--primary-color);
			transition: all 0.3s ease;
		}
		
		.btn-primary:hover {
			background-color: darken(var(--primary-color), 10%);
			transform: translateY(-2px);
		}
		
		/* Loading animation */
		.loading {
			position: fixed;
			top: 0;
			left: 0;
			width: 100%;
			height: 100%;
			background: rgba(255,255,255,0.9);
			display: flex;
			justify-content: center;
			align-items: center;
			z-index: 9999;
		}
		
		.loading-spinner {
			width: 50px;
			height: 50px;
			border: 5px solid #f3f3f3;
			border-top: 5px solid var(--primary-color);
			border-radius: 50%;
			animation: spin 1s linear infinite;
		}
		
		@keyframes spin {
			0% { transform: rotate(0deg); }
			100% { transform: rotate(360deg); }
		}
	</style>
	
	<!-- Custom JavaScript for enhanced functionality -->
	<script>
		// Show loading animation
		window.addEventListener('load', function() {
			const loader = document.querySelector('.loading');
			if (loader) {
				loader.style.display = 'none';
			}
		});
		
		// Add to cart animation
		function addToCartAnimation(productId) {
			const button = document.querySelector(`[data-product-id="${productId}"]`);
			if (button) {
				button.classList.add('adding');
				setTimeout(() => {
					button.classList.remove('adding');
				}, 1000);
			}
		}
		
		// Lazy loading for images
		document.addEventListener('DOMContentLoaded', function() {
			const images = document.querySelectorAll('img[data-src]');
			const imageObserver = new IntersectionObserver((entries, observer) => {
				entries.forEach(entry => {
					if (entry.isIntersecting) {
						const img = entry.target;
						img.src = img.dataset.src;
						img.removeAttribute('data-src');
						observer.unobserve(img);
					}
				});
			});
			
			images.forEach(img => imageObserver.observe(img));
		});
	</script>
</head>