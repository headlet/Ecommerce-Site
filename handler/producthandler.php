<?php
include("../partials/connect.php");
require_once("recommendations.php");

// Handle product addition
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validate and sanitize inputs
    $name = trim($_POST['name']);
    $price = floatval($_POST['price']);
    $description = trim($_POST['description']);
    $category = intval($_POST['category_id']);
    
    // Validate required fields
    if (empty($name) || empty($description) || $price <= 0 || $category <= 0) {
        header("Location: ../admin/add-product.php?error=Please fill all required fields");
        exit();
    }
    
    // Handle file upload
    if (isset($_FILES['file']) && $_FILES['file']['error'] === UPLOAD_ERR_OK) {
        $target_dir = "../uploads/";
        $file_extension = strtolower(pathinfo($_FILES['file']['name'], PATHINFO_EXTENSION));
        $new_filename = uniqid('product_', true) . '.' . $file_extension;
        $target_file = $target_dir . $new_filename;
        
        // Check if image file is a actual image
        $check = getimagesize($_FILES['file']['tmp_name']);
        if ($check === false) {
            header("Location: ../admin/add-product.php?error=File is not an image");
            exit();
        }
        
        // Check file size (5MB max)
        if ($_FILES['file']['size'] > 5000000) {
            header("Location: ../admin/add-product.php?error=File is too large");
            exit();
        }
        
        // Allow certain file formats
        if (!in_array($file_extension, ['jpg', 'jpeg', 'png', 'gif', 'webp'])) {
            header("Location: ../admin/add-product.php?error=Only JPG, JPEG, PNG, GIF & WEBP files are allowed");
            exit();
        }
        
        if (move_uploaded_file($_FILES['file']['tmp_name'], $target_file)) {
            // Insert into database
            $sql = "INSERT INTO products(name, price, picture, description, category_id, created_at) VALUES(?, ?, ?, ?, ?, NOW())";
            $stmt = $conn->prepare($sql);
            if (!$stmt) {
                header("Location: ../admin/add-product.php?error=Database error: " . $conn->error);
                exit();
            }
            
            // Validate name length (max 30 characters as per database schema)
            if (strlen($name) > 30) {
                header("Location: ../admin/add-product.php?error=Product name must be 30 characters or less");
                exit();
            }
            
            $stmt->bind_param("ssssi", $name, $price, $target_file, $description, $category);
            
            if ($stmt->execute()) {
                $product_id = $conn->insert_id;
                
                // Add product features
                if (isset($_POST['features']) && isset($_POST['features']['name']) && isset($_POST['features']['value'])) {
                    $feature_names = $_POST['features']['name'];
                    $feature_values = $_POST['features']['value'];
                    $features = [];
                    
                    // Combine feature names and values
                    for ($i = 0; $i < count($feature_names); $i++) {
                        if (!empty($feature_names[$i]) && !empty($feature_values[$i])) {
                            $features[] = [
                                'name' => trim($feature_names[$i]),
                                'value' => trim($feature_values[$i])
                            ];
                        }
                    }
                    
                    // Add category-specific features
                    $cat_sql = "SELECT name FROM categories WHERE id = ?";
                    $stmt = $conn->prepare($cat_sql);
                    $stmt->bind_param("i", $category);
                    $stmt->execute();
                    $category_name = $stmt->get_result()->fetch_assoc()['name'];
                    
                    $features[] = [
                        'name' => 'category',
                        'value' => $category_name
                    ];
                    
                    // Add the features to the database
                    if (!empty($features)) {
                        $recommendationSystem = new RecommendationSystem($conn);
                        $recommendationSystem->addProductFeatures($product_id, $features);
                    }
                }
                
                header("Location: ../admin/products.php?success=Product added successfully");
                exit();
            } else {
                header("Location: ../admin/add-product.php?error=Failed to add product: " . $stmt->error);
                exit();
            }
        } else {
            header("Location: ../admin/add-product.php?error=Error uploading file");
            exit();
        }
    } else {
        header("Location: ../admin/add-product.php?error=No file uploaded or upload error");
        exit();
    }
}

class ProductHandler {
    private $conn;
    private $recommendationSystem;

    public function __construct($conn) {
        $this->conn = $conn;
        $this->recommendationSystem = new RecommendationSystem($conn);
    }

    public function updateProduct($product_id, $data) {
        // Validate and sanitize inputs
        $name = trim($data['name']);
        $price = floatval($data['price']);
        $description = trim($data['description']);
        $category_id = intval($data['category_id']);
        
        // Validate required fields
        if (empty($name) || empty($description) || $price <= 0 || $category_id <= 0) {
            return false;
        }
        
        // Update basic product information
        $stmt = $this->conn->prepare("UPDATE products SET name=?, price=?, category_id=?, description=?, picture=?, updated_at=NOW() WHERE id=?");
        if (!$stmt) return false;
        
        $stmt->bind_param("siissi", $name, $price, $category_id, $description, $data['picture'], $product_id);
        
        if ($stmt->execute()) {
            // Process features if they exist
            if (isset($data['features']) && is_array($data['features'])) {
                $this->recommendationSystem->addProductFeatures($product_id, $data['features']);
            }
            return true;
        }
        return false;
    }

    public function getProductFeatures($product_id) {
        return $this->recommendationSystem->getProductFeatures($product_id);
    }

    public function getSimilarProducts($product_id, $limit = 5) {
        return $this->recommendationSystem->getSimilarProducts($product_id, $limit);
    }
}
?>

<?php echo"<button onclick='history.go(-1)'>Go back</button>" ?>;