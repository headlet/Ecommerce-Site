<?php

session_start();
include("partials/connect.php");
require_once("handler/recommendation_algorithms.php");

$recommendedProducts = $recommendedProducts ?? [];

$product_id = isset($_GET['details_id']) ? (int)$_GET['details_id'] : 0;


// Get product details
$sql = "SELECT p.*, c.name as category_name 
        FROM products p 
        LEFT JOIN categories c ON p.category_id = c.id 
        WHERE p.id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $product_id);
$stmt->execute();
$result = $stmt->get_result();
$product = $result->fetch_assoc();


// Get product features
$sql = "SELECT feature_name, feature_value 
        FROM product_features 
        WHERE product_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $product_id);
$stmt->execute();
$features_result = $stmt->get_result(); 
$features = [];
$color = null;
$gender = null;
while ($row = $features_result->fetch_assoc()) {
    $features[] = $row;
    $feature_name_lower = strtolower($row['feature_name']);
    if ($feature_name_lower === 'color') {
        $color = $row['feature_value'];
    }
    if ($feature_name_lower === 'gender') {
        $gender = $row['feature_value'];
    }
}


// Track product view if user is logged in
if (isset($_SESSION['customer_id'])) {
    trackProductView($_SESSION['customer_id'], $product_id);
}

// Hybrid recommendation logic
$recommendations = [];
$exclude_ids = [$product_id];
$limit = 4;

if ($product) {
    // Add full features to the main product object for the recommendation function
    $product['features'] = $features;

    // Attempt 1: Hybrid recommendations (filter by category/gender, rank by similarity)
    $recommendations = getHybridRecommendations($product, $limit);
    
    $rec_result = [];
    foreach ($recommendations as $entry) {
        $rec_result[$entry['product']['id']] = $entry['score'];
    }

    // Update exclude_ids with the new recommendations
    /*
    foreach ($recommendations as $rec) {
        $exclude_ids[] = $rec_result['id'];
    }*/

    $productIds = array_keys($rec_result);
    $idList = implode(',', array_map('intval', $productIds));

    if (!empty($productIds)) {
        $idList = implode(',', array_map('intval', $productIds));
        $sql = "SELECT * FROM products WHERE id IN ($idList)";
        $result = $conn->query($sql);
        while ($row = $result->fetch_assoc()) {
            // attach score from rec_result
            $row['score'] = $rec_result[$row['id']];
            $recommendedProducts[] = $row;
        }
    
        // Sort by score (descending)
        usort($recommendedProducts, function($a, $b) {
            return $b['score'] <=> $a['score'];
        });
    }

}

if (count($recommendedProducts)<$limit){
   $extraRecommends = [];
   
}


// Fallback: If not enough recommendations, fill with most viewed from the same category
if (count($recommendations) < $limit && $product) {
    $needed = $limit - count($recommendations);
    $category_recs = getAdvancedRecommendations(
        ['category_id' => $product['category_id']],
        $exclude_ids,
        $needed
    );
    foreach ($category_recs as $rec) {
        if (!in_array($rec['id'], $exclude_ids)) {
            $recommendations[] = $rec;
            $exclude_ids[] = $rec['id'];
        }
    }
}

// Final fallback: If still no recommendations, get most viewed products sitewide
if (count($recommendations) < $limit) {
    $needed = $limit - count($recommendations);
    $mostViewed = getMostViewedProducts($needed + count($exclude_ids));
    foreach ($mostViewed as $p) {
        if (count($recommendations) >= $limit) break;
        if (!in_array($p['id'], $exclude_ids)) {
            $recommendations[] = $p;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $product ? htmlspecialchars($product['name']) : 'Product Not Found'; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="css/details.css">
</head>
<body>
<?php include("partials/header.php"); ?>
<div class="container">
    <nav aria-label="breadcrumb" class="mt-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="index.php">Home</a></li>
            <li class="breadcrumb-item"><a href="products.php">Products</a></li>
            <li class="breadcrumb-item active"><?php echo htmlspecialchars($product['name']); ?></li>
        </ol>
    </nav>
    <div class="product-card-main">
        <div class="main-product-content d-flex">
            <div class="d-flex flex-column align-items-center justify-content-center" style="flex:0 0 340px;">
                <?php
                $mainImage = str_replace('../', '', $product['picture']);
                if (empty($mainImage) || !file_exists($mainImage)) {
                    $mainImage = 'assets/default-product.png';
                }
                ?>
                <img src="<?php echo $mainImage; ?>" alt="<?php echo htmlspecialchars($product['name']); ?>" class="product-image mb-3">
            </div>
            <div class="product-details flex-grow-1">
                <h1 class="mb-3" style="font-size:2.4rem;font-weight:700;line-height:1.1;letter-spacing:0.5px;"><?php echo htmlspecialchars($product['name']); ?></h1>
                <p class="price mb-2">Rs. <?php echo number_format($product['price'], 2); ?></p>
                <p class="text-muted mb-2">Category: <?php echo htmlspecialchars($product['category_name'] ?? ''); ?></p>
                <div class="description mb-4">
                    <h5>Description</h5>
                    <p><?php echo nl2br(htmlspecialchars($product['description'])); ?></p>
                </div>
                <?php if (!empty($features)): ?>
                <div class="features mb-4">
                    <h5>Product Features</h5>
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <tbody>
                                <?php foreach ($features as $feature): ?>
                                <tr>
                                    <th style="width: 30%"><?php echo htmlspecialchars($feature['feature_name']); ?></th>
                                    <td><?php echo htmlspecialchars($feature['feature_value']); ?></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
                <?php endif; ?>
                <?php if ($product['id'] <= 0): ?>
                    <div class="alert alert-danger text-center">ERROR: Product ID in form is zero or invalid.</div>
                <?php endif; ?>
                <form action="handler/cart_handler.php" method="POST" class="mt-4">
                    <div class="mb-3">
                        <label for="quantity" class="form-label">Quantity:</label>
                        <div class="input-group" style="width: 150px;">
                            <button type="button" class="btn btn-outline-secondary" onclick="decrementQuantity()">-</button>
                            <input type="number" class="form-control text-center quantity-input" id="quantity" name="quantity" value="1" min="1" max="10">
                            <button type="button" class="btn btn-outline-secondary" onclick="incrementQuantity()">+</button>
                        </div>
                    </div>
                    <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                    <input type="hidden" name="product_name" value="<?php echo htmlspecialchars($product['name']); ?>">
                    <input type="hidden" name="product_price" value="<?php echo $product['price']; ?>">
                    <input type="hidden" name="product_image" value="<?php echo str_replace('../', '', $product['picture']); ?>">
                    <div class="d-grid gap-2 d-md-block mt-3">
                        <?php if(isset($_SESSION['customer_id'])): ?>
                            <button type="submit" name="add_to_cart" class="btn btn-cart">
                                <i class="fas fa-shopping-cart"></i> Add to Cart
                            </button>
                            <a href="checkout.php?product_id=<?php echo $product['id']; ?>" class="btn btn-buy">
                                <i class="fas fa-bolt"></i> Buy Now
                            </a>
                        <?php else: ?>
                            <button type="button" onclick="window.location.href='customerforms.php'" class="btn btn-cart">
                                <i class="fas fa-shopping-cart"></i> Add to Cart
                            </button>
                            <a href="customerforms.php" class="btn btn-buy">
                                <i class="fas fa-bolt"></i> Buy Now
                            </a>
                        <?php endif; ?>
                    </div>
                </form>
            </div>
        </div>
        <div class="recommended-products">
            <h3>Recommended For You</h3>
            <?php if (!empty($productIds)): ?>
            <div class="recommended-list">
            <?php foreach ($recommendedProducts as $recommended): ?>
        <?php if ($recommended['id'] != $product['id']): ?>
        <div class="product-card">
            <?php
            $recImage = str_replace('../', '', $recommended['picture']);
            if (empty($recImage) || !file_exists($recImage)) {
                $recImage = 'assets/default-product.png';
            }
            ?>
            <img src="<?php echo $recImage; ?>" alt="<?php echo htmlspecialchars($recommended['name']); ?>">
            <h6><?php echo htmlspecialchars($recommended['name']); ?></h6>
            <p class="price">Rs. <?php echo number_format($recommended['price'], 2); ?></p>
            <p class="text-muted mb-1" style="font-size:0.9rem;">
                Similarity: <?php echo number_format($recommended['score'] * 100, 1); ?>%
            </p>
            <a href="details.php?details_id=<?php echo $recommended['id']; ?>" class="btn btn-outline-primary btn-sm">View Details</a>
        </div>
        <?php endif; ?>
    <?php endforeach; ?>  
    <?php endif; ?>
    </div>
    </div>
</div>


<?php include("partials/footer.php"); ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
	<script>
    function incrementQuantity() {
        var input = document.getElementById('quantity');
        input.value = parseInt(input.value) + 1;
    }
    function decrementQuantity() {
        var input = document.getElementById('quantity');
        if (parseInt(input.value) > 1) {
            input.value = parseInt(input.value) - 1;
        }
    }
	</script>
</body>
</html>