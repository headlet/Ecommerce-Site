<?php
require_once __DIR__ . '/../partials/connect.php';
require_once 'recommendation_algorithms.php';

/**
 * RecommendationSystem class
 * Provides a simple interface for the recommendation system
 */
class RecommendationSystem {
    private $conn;
    
    public function __construct($conn) {
        $this->conn = $conn;
    }
    
    /**
     * Track when a user views a product
     * @param int $customerId The ID of the customer
     * @param int $productId The ID of the product
     * @return bool True if successful, false otherwise
     */
    public function trackProductView($customerId, $productId) {
        return trackProductView($customerId, $productId);
    }
    
    /**
     * Get recommended products for a user
     * @param int $customerId The ID of the customer
     * @param int $limit The maximum number of recommendations to return
     * @return array Array of recommended products
     */
    public function getRecommendedProducts($customerId, $limit = 4) {
        return getRecommendations($customerId, $limit);
    }
    
    /**
     * Get most viewed products
     * @param int $limit The maximum number of products to return
     * @return array Array of most viewed products
     */
    public function getMostViewedProducts($limit = 4) {
        return getMostViewedProducts($limit);
    }
    
    /**
     * Check if customer exists
     */
    private function checkCustomerExists($customerId) {
        $sql = "SELECT COUNT(*) as count FROM customers WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        if (!$stmt) return false;
        
        $stmt->bind_param("i", $customerId);
        if (!$stmt->execute()) return false;
        
        $result = $stmt->get_result();
        return $result->fetch_assoc()['count'] > 0;
    }
    
    /**
     * Check if product exists
     */
    private function checkProductExists($productId) {
        $sql = "SELECT COUNT(*) as count FROM products WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        if (!$stmt) return false;
        
        $stmt->bind_param("i", $productId);
        if (!$stmt->execute()) return false;
        
        $result = $stmt->get_result();
        return $result->fetch_assoc()['count'] > 0;
    }
    
    // Update user preferences based on viewed products
    public function updateUserPreferences($customerId, $productId) {
        try {
            // Check if customer exists
            $checkSql = "SELECT COUNT(*) as count FROM customers WHERE id = ?";
            $checkStmt = $this->conn->prepare($checkSql);
            if (!$checkStmt) {
                throw new Exception("Failed to prepare customer check statement: " . $this->conn->error);
            }
            $checkStmt->bind_param("i", $customerId);
            if (!$checkStmt->execute()) {
                throw new Exception("Failed to execute customer check: " . $checkStmt->error);
            }
            $result = $checkStmt->get_result();
            $count = $result->fetch_assoc()['count'];
            
            if ($count == 0) {
                return false;
            }
            
            // Check if product exists
            $checkSql = "SELECT COUNT(*) as count FROM products WHERE id = ?";
            $checkStmt = $this->conn->prepare($checkSql);
            if (!$checkStmt) {
                throw new Exception("Failed to prepare product check statement: " . $this->conn->error);
            }
            $checkStmt->bind_param("i", $productId);
            if (!$checkStmt->execute()) {
                throw new Exception("Failed to execute product check: " . $checkStmt->error);
            }
            $result = $checkStmt->get_result();
            $count = $result->fetch_assoc()['count'];
            
            if ($count == 0) {
                return false;
            }

            // Get product features
            $sql = "SELECT feature_name, feature_value 
                    FROM product_features 
                    WHERE product_id = ?";
            
            $stmt = $this->conn->prepare($sql);
            if (!$stmt) {
                throw new Exception("Failed to prepare feature select statement: " . $this->conn->error);
            }
            
            if (!$stmt->bind_param("i", $productId)) {
                throw new Exception("Failed to bind product ID parameter: " . $stmt->error);
            }
            
            if (!$stmt->execute()) {
                throw new Exception("Failed to execute feature select: " . $stmt->error);
            }
            
            $result = $stmt->get_result();
            if (!$result) {
                throw new Exception("Failed to get feature result: " . $stmt->error);
            }
            
            $features = $result->fetch_all(MYSQLI_ASSOC);
            
            if (empty($features)) {
                return false;
            }
            
            // Update user preferences for each feature
            foreach ($features as $feature) {
                $sql = "INSERT INTO user_preferences (customer_id, feature_name, feature_value, weight) 
                        VALUES (?, ?, ?, 0.1)
                        ON DUPLICATE KEY UPDATE 
                        weight = weight + 0.1";
                
                $stmt = $this->conn->prepare($sql);
                if (!$stmt) {
                    throw new Exception("Failed to prepare preference insert statement: " . $this->conn->error);
                }
                
                if (!$stmt->bind_param("iss", $customerId, $feature['feature_name'], $feature['feature_value'])) {
                    throw new Exception("Failed to bind preference parameters: " . $stmt->error);
                }
                
                if (!$stmt->execute()) {
                    throw new Exception("Failed to execute preference insert: " . $stmt->error);
                }
            }
            
            return true;
        } catch (Exception $e) {
            return false;
        }
    }
    
    /**
     * Get similar products based on features
     * @param int $productId The ID of the product
     * @return array Array of similar products
     */
    public function getSimilarProducts($productId) {
        try {
            // Get all products with their features
            $allProducts = getAllProducts();
            if (empty($allProducts)) {
                return [];
            }

            // Get the target product
            $targetProduct = null;
            foreach ($allProducts as $product) {
                if ($product['id'] == $productId) {
                    $targetProduct = $product;
                    break;
                }
            }

            if (!$targetProduct) {
                return [];
            }

            // Calculate similarity scores
            $scores = [];
            $targetFeatures = getFeatureVector([$targetProduct]);
            
            foreach ($allProducts as $product) {
                if ($product['id'] != $productId) {
                    $similarity = calculateSimilarity($targetFeatures, getFeatureVector([$product]));
                    // Only include products with significant similarity (threshold of 0.5)
                    if ($similarity > 0.2) {
                        $scores[$product['id']] = [
                            'score' => $similarity,
                            'product' => $product
                        ];
                    }
                }
            }
            
            // Sort by similarity score
            uasort($scores, fn($a, $b) => $b['score'] <=> $a['score']);
            
            // Get top 4 similar products
            $topProducts = array_slice($scores, 0, 4);
            return empty($topProducts) ? [] : array_column($topProducts, 'product');
            
        } catch (Exception $e) {
            return [];
        }
    }

    // Public wrapper for most viewed products
    public function getPublicMostViewedProducts($limit = 4) {
        return getMostViewedProducts($limit);
    }

    /**
     * Add features to a product
     * @param int $productId The ID of the product
     * @param array $features Array of features to add
     * @return bool True if successful, false otherwise
     */
    public function addProductFeatures($productId, $features) {
        try {
            // First, remove existing features
            $sql = "DELETE FROM product_features WHERE product_id = ?";
            $stmt = $this->conn->prepare($sql);
            if (!$stmt) return false;
            
            $stmt->bind_param("i", $productId);
            if (!$stmt->execute()) return false;

            // Then add new features
            if (!empty($features)) {
                $sql = "INSERT INTO product_features (product_id, feature_name, feature_value) VALUES (?, ?, ?)";
                $stmt = $this->conn->prepare($sql);
                if (!$stmt) return false;

                foreach ($features as $feature) {
                    $stmt->bind_param("iss", $productId, $feature['name'], $feature['value']);
                    if (!$stmt->execute()) return false;
                }
            }
            
            return true;
        } catch (Exception $e) {
            return false;
        }
    }

    /**
     * Get features for a product
     * @param int $productId The ID of the product
     * @return array Array of product features
     */
    public function getProductFeatures($productId) {
        try {
            $sql = "SELECT feature_name, feature_value FROM product_features WHERE product_id = ?";
            $stmt = $this->conn->prepare($sql);
            if (!$stmt) return [];
            
            $stmt->bind_param("i", $productId);
            if (!$stmt->execute()) return [];
            
            $result = $stmt->get_result();
            $features = [];
            
            while ($row = $result->fetch_assoc()) {
                $features[] = [
                    'name' => $row['feature_name'],
                    'value' => $row['feature_value']
                ];
            }
            
            return $features;
        } catch (Exception $e) {
            return [];
        }
    }
}
?> 