<?php
include '../partials/connect.php';

// Get product ID
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die('Invalid product ID.');
}
$product_id = intval($_GET['id']);

// Fetch product data
$stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
$stmt->bind_param("i", $product_id);
$stmt->execute();
$result = $stmt->get_result();
if ($result->num_rows === 0) {
    die('Product not found.');
}
$product = $result->fetch_assoc();

// Fetch categories
$categories = $conn->query("SELECT id, name FROM categories ORDER BY name");

// Handle form submission
$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $price = intval($_POST['price']);
    $category_id = intval($_POST['category_id']);
    $description = trim($_POST['description']);
    $picture = $product['picture'];

    // Validate name length (max 30 characters as per database schema)
    if (strlen($name) > 30) {
        $message = '<div class="alert alert-danger">Product name must be 30 characters or less</div>';
    } else {
        // Process features
        $features = [];
        if (isset($_POST['feature_name']) && isset($_POST['feature_value'])) {
            foreach ($_POST['feature_name'] as $key => $featureName) {
                if (!empty($featureName) && !empty($_POST['feature_value'][$key])) {
                    if (strtolower($featureName) === 'category') {
                        // Skip features named 'category'
                        continue;
                    }
                    $features[] = [
                        'name' => $featureName,
                        'value' => $_POST['feature_value'][$key]
                    ];
                }
            }
        }

        // Handle image upload
        if (isset($_FILES['picture']) && $_FILES['picture']['error'] === UPLOAD_ERR_OK) {
            $ext = pathinfo($_FILES['picture']['name'], PATHINFO_EXTENSION);
            $newName = uniqid('product_', true) . '.' . $ext;
            $uploadPath = '../uploads/' . $newName;
            if (move_uploaded_file($_FILES['picture']['tmp_name'], $uploadPath)) {
                $picture = '../uploads/' . $newName;
            } else {
                $message = '<div class="alert alert-danger">Image upload failed.</div>';
            }
        }

        // Update product
        $stmt = $conn->prepare("UPDATE products SET name=?, price=?, category_id=?, description=?, picture=?, updated_at=NOW() WHERE id=?");
        if (!$stmt) {
            $message = '<div class="alert alert-danger">Database error: ' . htmlspecialchars($conn->error) . '</div>';
        } else {
            $stmt->bind_param("siissi", $name, $price, $category_id, $description, $picture, $product_id);
            if ($stmt->execute()) {
                // Update features
                require_once '../handler/recommendations.php';
                $recommendationSystem = new RecommendationSystem($conn);
                $recommendationSystem->addProductFeatures($product_id, $features);
                
                header('Location: products.php?success=Product updated successfully.');
                exit();
            } else {
                $message = '<div class="alert alert-danger">Failed to update product: ' . htmlspecialchars($stmt->error) . '</div>';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Product</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f4f6f9; }
        .edit-product-card { max-width: 500px; margin: 40px auto; border-radius: 16px; box-shadow: 0 4px 16px rgba(0,0,0,0.08); }
        .edit-product-img { max-width: 220px; max-height: 220px; border-radius: 12px; margin-bottom: 1rem; display: block; margin-left: auto; margin-right: auto; }
        .form-label { font-weight: 500; }
    </style>
</head>
<body>
<div class="container">
    <div class="card edit-product-card p-4 mt-5">
        <h2 class="mb-4 text-center">Edit Product</h2>
        <?php if ($message) echo $message; ?>
        <form method="post" enctype="multipart/form-data">
            <div class="mb-3 text-center">
                <label class="form-label" id="image-label">Current Image</label><br>
                <?php if ($product['picture']): ?>
                    <img id="product-img" src="<?php echo '../uploads/' . basename($product['picture']); ?>" class="edit-product-img rounded" alt="Product Image">
                <?php else: ?>
                    <img id="product-img" src="" class="edit-product-img rounded" alt="Product Image" style="display:none;">
                    <span class="text-muted" id="no-image-label">No image</span>
                <?php endif; ?>
            </div>
            <div class="mb-3">
                <label for="picture" class="form-label">Change Image</label>
                <input type="file" class="form-control" id="picture" name="picture" accept="image/*">
            </div>
            <div class="mb-3">
                <label for="name" class="form-label">Product Name</label>
                <input type="text" class="form-control" id="name" name="name" value="<?php echo htmlspecialchars($product['name']); ?>" required>
            </div>
            <div class="mb-3">
                <label for="price" class="form-label">Price</label>
                <input type="number" class="form-control" id="price" name="price" value="<?php echo htmlspecialchars($product['price']); ?>" required>
            </div>
            <div class="mb-3">
                <label for="category_id" class="form-label">Category</label>
                <select class="form-select" id="category_id" name="category_id" required>
                    <?php while ($cat = $categories->fetch_assoc()): ?>
                        <option value="<?php echo $cat['id']; ?>" <?php if ($cat['id'] == $product['category_id']) echo 'selected'; ?>><?php echo htmlspecialchars($cat['name']); ?></option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div class="mb-3">
                <label for="description" class="form-label">Description</label>
                <textarea class="form-control" id="description" name="description" rows="4" required><?php echo htmlspecialchars($product['description']); ?></textarea>
            </div>
            <div class="mb-3">
                <label class="form-label">Product Features</label>
                <div id="features-container">
                    <?php
                    $current_features = [];
                    if (isset($product['id'])) {
                        require_once '../handler/recommendations.php';
                        $recommendationSystem = new RecommendationSystem($conn);
                        $current_features = $recommendationSystem->getProductFeatures($product['id']);
                    }
                    
                    if (!empty($current_features)) {
                        foreach ($current_features as $feature) {
                            echo '<div class="feature-row mb-2">
                                    <div class="row">
                                        <div class="col">
                                            <input type="text" class="form-control" name="feature_name[]" value="' . htmlspecialchars($feature['name']) . '" placeholder="Feature name">
                                        </div>
                                        <div class="col">
                                            <input type="text" class="form-control" name="feature_value[]" value="' . htmlspecialchars($feature['value']) . '" placeholder="Feature value">
                                        </div>
                                        <div class="col-auto">
                                            <button type="button" class="btn btn-danger remove-feature">Remove</button>
                                        </div>
                                    </div>
                                </div>';
                        }
                    }
                    ?>
                </div>
                <button type="button" class="btn btn-secondary mt-2" id="add-feature">Add Feature</button>
            </div>
            <div class="d-grid gap-2">
                <button type="submit" class="btn btn-primary">Save Changes</button>
                <a href="products.php" class="btn btn-outline-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.getElementById('add-feature').addEventListener('click', function() {
    const container = document.getElementById('features-container');
    const featureRow = document.createElement('div');
    featureRow.className = 'feature-row mb-2';
    featureRow.innerHTML = `
        <div class="row">
            <div class="col">
                <input type="text" class="form-control" name="feature_name[]" placeholder="Feature name">
            </div>
            <div class="col">
                <input type="text" class="form-control" name="feature_value[]" placeholder="Feature value">
            </div>
            <div class="col-auto">
                <button type="button" class="btn btn-danger remove-feature">Remove</button>
            </div>
        </div>
    `;
    container.appendChild(featureRow);
});

document.addEventListener('click', function(e) {
    if (e.target.classList.contains('remove-feature')) {
        e.target.closest('.feature-row').remove();
    }
});

const pictureInput = document.getElementById('picture');
const productImg = document.getElementById('product-img');
const imageLabel = document.getElementById('image-label');
const noImageLabel = document.getElementById('no-image-label');

pictureInput.addEventListener('change', function(event) {
    const [file] = event.target.files;
    if (file) {
        productImg.src = URL.createObjectURL(file);
        productImg.style.display = 'block';
        imageLabel.textContent = 'New Image';
        if (noImageLabel) noImageLabel.style.display = 'none';
    } else {
        // If no file selected, revert to original
        imageLabel.textContent = 'Current Image';
        <?php if ($product['picture']): ?>
        productImg.src = "<?php echo '../uploads/' . basename($product['picture']); ?>";
        productImg.style.display = 'block';
        <?php else: ?>
        productImg.src = '';
        productImg.style.display = 'none';
        if (noImageLabel) noImageLabel.style.display = 'inline';
        <?php endif; ?>
    }
});
</script>
</body>
</html> 