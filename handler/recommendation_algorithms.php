<?php
// Database connection
require_once __DIR__ . '/../partials/connect.php';

// Enable error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

/**
 * Get product recommendations based on user's viewing history
 * Uses simple cosine similarity to find similar products
 */
function getRecommendations($customerId, $limit = 4) {
    global $conn;
    
    // Get products user has viewed
    $viewedProducts = getUserHistory($customerId);
    error_log("Viewed products: " . json_encode($viewedProducts));
    
    // Get all products
    $allProducts = getAllProducts();
    error_log("All products: " . json_encode($allProducts));
    
    // If no products viewed or only one product exists, return most viewed products
    if (empty($viewedProducts) || count($allProducts) <= 1) {
        error_log("No viewed products or only one product exists, returning most viewed");
        return getMostViewedProducts($limit);
    }

    // Get features of viewed products
    $viewedFeatures = getFeatureVector($viewedProducts);
    error_log("Viewed features: " . json_encode($viewedFeatures));
    
    // If no features found in viewed products, return most viewed
    if (empty($viewedFeatures)) {
        error_log("No features found in viewed products, returning most viewed");
        return getMostViewedProducts($limit);
    }

    // Find similar products
    $similarProducts = [];
    foreach ($allProducts as $product) {
        // Skip if user has already viewed this product
        if (hasViewed($viewedProducts, $product['id'])) {
            continue;
        }
        
        // Skip if product has no features
        if (empty($product['features'])) {
            continue;
        }
        
        // Calculate similarity with viewed products
        $productFeatures = getFeatureVector([$product]);
        $similarity = calculateSimilarity($viewedFeatures, $productFeatures);
        error_log("Product {$product['id']} similarity: $similarity");
        
        // Add product if it's similar enough (threshold: 0.4)
        if ($similarity > 0.4) {
            $similarProducts[$product['id']] = [
                'score' => $similarity,
                'product' => $product
            ];
        }
    }
    
    // Sort by similarity score (highest first)
    uasort($similarProducts, function($a, $b) {
        return $b['score'] <=> $a['score'];
    });
    
    // Get top recommendations
    $recommendations = array_slice($similarProducts, 0, $limit);
    error_log("Final recommendations: " . json_encode($recommendations));
    
    // If we have fewer recommendations than requested, add most viewed products
    if (count($recommendations) < $limit) {
        $mostViewed = getMostViewedProducts($limit - count($recommendations));
        foreach ($mostViewed as $product) {
            if (!hasViewed($viewedProducts, $product['id']) && !isset($similarProducts[$product['id']])) {
                $recommendations[] = ['score' => 0, 'product' => $product];
            }
        }
    }
    
    // Return recommended products
    return array_column($recommendations, 'product');
}

/**
 * Get products user has viewed
 */
function getUserHistory($customerId) {
    global $conn;
    
    $sql = "SELECT p.*, pf.feature_name, pf.feature_value 
            FROM products p
            LEFT JOIN product_views pv ON p.id = pv.product_id AND pv.customer_id = ?
            LEFT JOIN product_features pf ON p.id = pf.product_id
            WHERE pv.customer_id IS NOT NULL
            ORDER BY pv.view_count DESC";
    
    $stmt = mysqli_prepare($conn, $sql);
    if (!$stmt) return [];
    
    mysqli_stmt_bind_param($stmt, "i", $customerId);
    if (!mysqli_stmt_execute($stmt)) return [];
    
    return groupProducts(mysqli_stmt_get_result($stmt));
}

/**
 * Get all products with their features
 */
function getAllProducts() {
    global $conn;
    
    $sql = "SELECT p.*, pf.feature_name, pf.feature_value
            FROM products p
            LEFT JOIN product_features pf ON p.id = pf.product_id
            WHERE p.id IN (SELECT DISTINCT product_id FROM product_features)";
    
    $result = mysqli_query($conn, $sql);
    return $result ? groupProducts($result) : [];
}

/**
 * Group products with their features
 */
function groupProducts($result) {
    $products = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $id = $row['id'];
        if (!isset($products[$id])) {
            $products[$id] = [
                'id' => $row['id'],
                'name' => $row['name'],
                'description' => $row['description'],
                'price' => $row['price'],
                'picture' => $row['picture'],
                'category_id' => $row['category_id'],
                'features' => []
            ];
        }
        if (!empty($row['feature_name']) && !empty($row['feature_value'])) {
            $products[$id]['features'][] = [
                'name' => $row['feature_name'],
                'value' => $row['feature_value']
            ];
        }
    }
    return array_values($products);
}

/**
 * Create feature vector from products
 * Each feature is stored as "name:value" to make it unique
 */
function getFeatureVector($products) {
    $features = [];
    
    foreach ($products as $product) {
        if (!empty($product['features'])) {
            foreach ($product['features'] as $feature) {
                if (!empty($feature['feature_name']) && !empty($feature['feature_value'])) {
                    $key = strtolower($feature['feature_name'] . ':' . $feature['feature_value']);
                    $features[$key] = ($features[$key] ?? 0) + 1;
                }
            }
        }
    }

    return $features;
}


function getFeatureVectorCand($products) {
    $features = [];

    foreach ($products as $product) {
        if (!empty($product['features'])) {
            foreach ($product['features'] as $feature) {
                if (!empty($feature['name']) && !empty($feature['value'])) {
                    $key = strtolower($feature['name'] . ':' . $feature['value']);
                    $features[$key] = ($features[$key] ?? 0) + 1;
                }
            }
        }
    }

    return $features;
}



/**
 * Calculate cosine similarity between two feature vectors
 * Returns a value between 0 and 1, where:
 * 0 = completely different
 * 1 = identical
 */
function calculateSimilarity($vec1, $vec2) {
    if (empty($vec1) || empty($vec2)) return 0;
    $dot = 0;
    foreach ($vec1 as $k => $v) if (isset($vec2[$k])) $dot += $v * $vec2[$k];
    $mag1 = sqrt(array_sum(array_map(fn($x) => $x*$x, $vec1)));
    $mag2 = sqrt(array_sum(array_map(fn($x) => $x*$x, $vec2)));
    return ($mag1 && $mag2) ? $dot/($mag1*$mag2) : 0;
}

/**
 * Check if user has viewed a product
 */
function hasViewed($userHistory, $productId) {
    return in_array($productId, array_column($userHistory, 'id'));
}

/**
 * Get most viewed products
 */
function getMostViewedProducts($limit = 4) {
    global $conn;
    $sql = "SELECT p.*, pf.feature_name, pf.feature_value FROM products p LEFT JOIN product_features pf ON p.id = pf.product_id ORDER BY p.total_views DESC LIMIT ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $limit);
    $stmt->execute();
    return groupProducts($stmt->get_result());
}

/**
 * Track product view
 */
function trackProductView($customerId, $productId) {
    global $conn;
    
    // Update view count
    $sql = "INSERT INTO product_views (customer_id, product_id) 
            VALUES (?, ?) 
            ON DUPLICATE KEY UPDATE 
            view_count = view_count + 1,
            last_viewed = CURRENT_TIMESTAMP";
    
    $stmt = mysqli_prepare($conn, $sql);
    if (!$stmt) return false;
    
    mysqli_stmt_bind_param($stmt, "ii", $customerId, $productId);
    if (!mysqli_stmt_execute($stmt)) return false;
    
    // Update total views
    $sql = "UPDATE products SET total_views = total_views + 1 WHERE id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    if (!$stmt) return false;
    
    mysqli_stmt_bind_param($stmt, "i", $productId);
    return mysqli_stmt_execute($stmt);
}

/**
 * Check if record exists in table
 */
function checkExists($table, $id) {
    global $conn;
    $sql = "SELECT COUNT(*) as count FROM $table WHERE id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    if (!$stmt) return false;
    
    mysqli_stmt_bind_param($stmt, "i", $id);
    if (!mysqli_stmt_execute($stmt)) return false;
    
    $result = mysqli_stmt_get_result($stmt);
    return mysqli_fetch_assoc($result)['count'] > 0;
}

/**
 * Get user preferences
 */
function getUserPreferences($customerId) {
    global $conn;
    
    try {
        $sql = "SELECT feature_name, feature_value, weight 
                FROM user_preferences 
                WHERE customer_id = ? 
                ORDER BY weight DESC";
        
        $stmt = mysqli_prepare($conn, $sql);
        if (!$stmt) return [];
        
        mysqli_stmt_bind_param($stmt, "i", $customerId);
        if (!mysqli_stmt_execute($stmt)) return [];
        
        $result = mysqli_stmt_get_result($stmt);
        $preferences = [];
        
        while ($row = mysqli_fetch_assoc($result)) {
            $preferences[] = [
                'name' => $row['feature_name'],
                'value' => $row['feature_value'],
                'weight' => $row['weight']
            ];
        }
        
        return $preferences;
    } catch (Exception $e) {
        error_log("Error in getUserPreferences: " . $e->getMessage());
        return [];
    }
}

/**
 * Calculate preference match score
 */
function calculatePreferenceMatch($userPreferences, $product) {
    if (empty($userPreferences) || empty($product['features'])) {
        return 0;
    }
    
    $matchScore = 0;
    $totalWeight = 0;
    
    foreach ($userPreferences as $pref) {
        foreach ($product['features'] as $feature) {
            if ($pref['name'] === $feature['name'] && $pref['value'] === $feature['value']) {
                $matchScore += $pref['weight'];
            }
        }
        $totalWeight += $pref['weight'];
    }
    
    return $totalWeight > 0 ? $matchScore / $totalWeight : 0;
}

/**
 * Calculate view-based score
 */
function calculateViewScore($product) {
    // Normalize view count to a score between 0 and 1
    $maxViews = 1000; // Adjust this based on your typical view counts
    $viewCount = $product['total_views'] ?? 0;
    return min($viewCount / $maxViews, 1);
}

/**
 * Get user's preferred categories
 */
function getPreferredCategories($customerId) {
    global $conn;
    
    try {
        $sql = "SELECT DISTINCT p.category_id 
                FROM product_views pv 
                JOIN products p ON pv.product_id = p.id 
                WHERE pv.customer_id = ? 
                ORDER BY pv.view_count DESC 
                LIMIT 3";
        
        $stmt = mysqli_prepare($conn, $sql);
        if (!$stmt) return [];
        
        mysqli_stmt_bind_param($stmt, "i", $customerId);
        if (!mysqli_stmt_execute($stmt)) return [];
        
        $result = mysqli_stmt_get_result($stmt);
        $categories = [];
        
        while ($row = mysqli_fetch_assoc($result)) {
            $categories[] = $row['category_id'];
        }
        
        return $categories;
    } catch (Exception $e) {
        error_log("Error in getPreferredCategories: " . $e->getMessage());
        return [];
    }
}

/**
 * Get category-based recommendations
 */
function getCategoryBasedRecommendations($customerId, $limit = 4) {
    global $conn;
    
    try {
        // Get user's preferred categories
        $preferredCategories = getPreferredCategories($customerId);
        
        if (empty($preferredCategories)) {
            return getMostViewedProducts($limit);
        }
        
        // Get products from preferred categories
        $placeholders = str_repeat('?,', count($preferredCategories) - 1) . '?';
        $sql = "SELECT p.*, pf.feature_name, pf.feature_value 
                FROM products p 
                LEFT JOIN product_features pf ON p.id = pf.product_id 
                WHERE p.category_id IN ($placeholders) 
                AND p.id NOT IN (
                    SELECT product_id 
                    FROM product_views 
                    WHERE customer_id = ?
                )
                ORDER BY p.total_views DESC 
                LIMIT ?";
        
        $stmt = mysqli_prepare($conn, $sql);
        if (!$stmt) return getMostViewedProducts($limit);
        
        // Bind category IDs
        $types = str_repeat('i', count($preferredCategories)) . 'ii';
        $params = array_merge($preferredCategories, [$customerId, $limit]);
        mysqli_stmt_bind_param($stmt, $types, ...$params);
        
        if (!mysqli_stmt_execute($stmt)) return getMostViewedProducts($limit);
        
        return groupProducts(mysqli_stmt_get_result($stmt));
    } catch (Exception $e) {
        error_log("Error in getCategoryBasedRecommendations: " . $e->getMessage());
        return getMostViewedProducts($limit);
    }
}

/**
 * Get recommendations by category and feature (e.g., color)
 *
 * @param int $categoryId
 * @param string $featureName
 * @param string $featureValue
 * @param int|null $excludeProductId
 * @param int $limit
 * @return array
 */
function getCategoryFeatureRecommendations($categoryId, $featureName, $featureValue, $excludeProductId = null, $limit = 4) {
    global $conn;

    $sql = "SELECT p.*, pf.feature_name, pf.feature_value
            FROM products p
            LEFT JOIN product_features pf ON p.id = pf.product_id
            WHERE p.category_id = ?
              AND pf.feature_name = ?
              AND pf.feature_value = ?
              " . ($excludeProductId ? "AND p.id != ? " : "") .
            "ORDER BY p.total_views DESC
            LIMIT ?";

    $stmt = mysqli_prepare($conn, $sql);
    if (!$stmt) return [];

    if ($excludeProductId) {
        mysqli_stmt_bind_param($stmt, "issii", $categoryId, $featureName, $featureValue, $excludeProductId, $limit);
    } else {
        mysqli_stmt_bind_param($stmt, "issi", $categoryId, $featureName, $featureValue, $limit);
    }

    if (!mysqli_stmt_execute($stmt)) return [];

    $products = groupProducts(mysqli_stmt_get_result($stmt));

    // Fallback: if not enough, get most viewed in category (excluding current product)
    if (count($products) < $limit) {
        $needed = $limit - count($products);
        $sql2 = "SELECT p.*, pf.feature_name, pf.feature_value
                FROM products p
                LEFT JOIN product_features pf ON p.id = pf.product_id
                WHERE p.category_id = ?
                " . ($excludeProductId ? "AND p.id != ? " : "") .
                "ORDER BY p.total_views DESC
                LIMIT ?";
        $stmt2 = mysqli_prepare($conn, $sql2);
        if ($excludeProductId) {
            mysqli_stmt_bind_param($stmt2, "iii", $categoryId, $excludeProductId, $needed);
        } else {
            mysqli_stmt_bind_param($stmt2, "ii", $categoryId, $needed);
        }
        if (mysqli_stmt_execute($stmt2)) {
            $fallback = groupProducts(mysqli_stmt_get_result($stmt2));
            // Merge, avoiding duplicates
            $ids = array_column($products, 'id');
            foreach ($fallback as $prod) {
                if (!in_array($prod['id'], $ids)) {
                    $products[] = $prod;
                    $ids[] = $prod['id'];
                }
                if (count($products) >= $limit) break;
            }
        }
    }
    return $products;
}

/**
 * Get advanced recommendations based on a flexible set of filters.
 *
 * @param array $filters Associative array of filters (e.g., ['category_id' => 1, 'gender' => 'Male', 'color' => 'Black'])
 * @param array $excludeProductIds Array of product IDs to exclude from results.
 * @param int $limit Max number of products to return.
 * @return array
 */
function getAdvancedRecommendations($filters, $excludeIds = [], $limit = 4) {
    global $conn;
    $sql = "SELECT p.id FROM products p WHERE 1=1";
    $params = [];
    $types = "";
    if (!empty($filters['category_id'])) {
        $sql .= " AND p.category_id = ?";
        $params[] = $filters['category_id'];
        $types .= "i";
    }
    foreach ($filters as $name => $value) {
        if ($name !== 'category_id' && $value) {
            $sql .= " AND EXISTS (SELECT 1 FROM product_features pf WHERE pf.product_id = p.id AND pf.feature_name = ? AND pf.feature_value = ?)";
            $params[] = $name;
            $params[] = $value;
            $types .= "ss";
        }
    }
    if (!empty($excludeIds)) {
        $sql .= " AND p.id NOT IN (" . implode(',', array_fill(0, count($excludeIds), '?')) . ")";
        foreach ($excludeIds as $id) {
            $params[] = $id;
            $types .= "i";
        }
    }
    $sql .= " ORDER BY p.total_views DESC LIMIT ?";
    $params[] = $limit;
    $types .= "i";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param($types, ...$params);
    $stmt->execute();
    $ids = [];
    $res = $stmt->get_result();
    while ($row = $res->fetch_assoc()) $ids[] = $row['id'];
    if (!$ids) return [];
    $in = implode(',', array_fill(0, count($ids), '?'));
    $sql2 = "SELECT p.*, pf.feature_name, pf.feature_value FROM products p LEFT JOIN product_features pf ON p.id = pf.product_id WHERE p.id IN ($in)";
    $stmt2 = $conn->prepare($sql2);
    $stmt2->bind_param(str_repeat('i', count($ids)), ...$ids);
    $stmt2->execute();
    return groupProducts($stmt2->get_result());
}

/**
 * Get hybrid recommendations: filter by category/gender, then rank by cosine similarity.
 *
 * @param array $product The current product being viewed.
 * @param int $limit Max number of products to return.
 * @return array
 */
function getHybridRecommendations($product, $limit = 4) {
    global $conn;
    $gender = null;
    if (!empty($product['features'])) {
        
        foreach ($product['features'] as $f) {
            if (!empty($f['feature_name']) && strtolower($f['feature_name']) === 'gender') {
                $gender = $f['feature_value'];
                break;
            }
        }
    }
    $sql = "SELECT p.*, pf.feature_name, pf.feature_value FROM products p LEFT JOIN product_features pf ON p.id = pf.product_id WHERE p.category_id = ?";
    $params = [$product['category_id']];
    
    $types = "i";
    if ($gender) {
        $sql .= " AND EXISTS (SELECT 1 FROM product_features pf2 WHERE pf2.product_id = p.id AND pf2.feature_name = 'gender' AND pf2.feature_value = ?)";
        $params[] = $gender;
        $types .= "s";
    }


    $stmt = $conn->prepare($sql);
    $stmt->bind_param($types, ...$params);
    

    $stmt->execute();
    $candidates = groupProducts($stmt->get_result());
   
    $vec = getFeatureVector([$product]);
    
    $scores = [];
   
    foreach($candidates as $cand){
        if ($cand['id'] == $product['id']) continue;
        $vec_comp = getFeatureVectorCand([$cand]);
        
        
        $sim = calculateSimilarity($vec, $vec_comp);
        // echo "score=".$sim;

        if ($sim > 0)
        $scores[$cand['id']] = ['score' => $sim, 'product' => $cand];
    }
    uasort($scores, fn($a, $b) => $b['score'] <=> $a['score']);
    $top = array_slice($scores, 0, $limit);
    return $top;
}

?> 