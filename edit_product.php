<?php
// =============================================
// EDIT PRODUCT PAGE
// =============================================

require_once 'session_check.php';
require_once 'db_connection.php';

if (!is_superadmin() && !is_admin()) {
    redirect('login.php');
}

// Get product ID
if (!isset($_GET['id']) || empty($_GET['id'])) {
    redirect('manage_products.php');
}
$product_id = intval($_GET['id']);

// Fetch product info
$query = "SELECT * FROM products WHERE id = $product_id LIMIT 1";
$result = mysqli_query($conn, $query);

if (mysqli_num_rows($result) == 0) {
    redirect('manage_products.php');
}

$product = mysqli_fetch_assoc($result);

// Handle form submission
if (isset($_POST['update_product'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $price = floatval($_POST['price']);
    $category = $_POST['category'];
    $status = $_POST['status'];

    // Handle image upload
    $image = $product['image']; // Keep current image by default
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $upload_dir = "uploads/";
        $image_name = time() . "_" . basename($_FILES['image']['name']);
        $target_file = $upload_dir . $image_name;

        if (move_uploaded_file($_FILES['image']['tmp_name'], $target_file)) {
            $image = $image_name;
        }
    }

    $update_query = "UPDATE products SET 
                        name='$name', 
                        description='$description', 
                        price='$price', 
                        category='$category', 
                        status='$status', 
                        image='$image' 
                     WHERE id=$product_id";

    if (mysqli_query($conn, $update_query)) {
        redirect("manage_products.php?update=success");
    } else {
        $error = "Failed to update product. Try again.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Product - Elderflower OMS</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="css/style.css">
    <style>
        body { background: #f7f7f7; font-family: 'Athiti', sans-serif; }
        .card { margin-top: 50px; }
        .btn-common { background-color: #687468; color: #fff; border: none; }
        .btn-common:hover { background-color: #556156; }
        img.preview { max-width: 150px; border-radius: 8px; margin-bottom: 10px; }
    </style>
</head>
<body>
<div class="container">
    <div class="card shadow-sm">
        <div class="card-body">
            <h3 class="card-title mb-4">Edit Product</h3>

            <?php if(isset($error)): ?>
                <div class="alert alert-danger"><?php echo $error; ?></div>
            <?php endif; ?>

            <form method="POST" enctype="multipart/form-data">
                <div class="mb-3">
                    <label for="name" class="form-label">Product Name</label>
                    <input type="text" name="name" class="form-control" id="name" required value="<?php echo htmlspecialchars($product['name']); ?>">
                </div>

                <div class="mb-3">
                    <label for="description" class="form-label">Description</label>
                    <textarea name="description" class="form-control" id="description" rows="3"><?php echo htmlspecialchars($product['description']); ?></textarea>
                </div>

                <div class="mb-3">
                    <label for="price" class="form-label">Price (PHP)</label>
                    <input type="number" step="0.01" name="price" class="form-control" id="price" required value="<?php echo $product['price']; ?>">
                </div>

                <div class="mb-3">
                    <label for="category" class="form-label">Category</label>
                    <select name="category" class="form-select" id="category" required>
                        <option value="drinks" <?php echo $product['category']=='drinks'?'selected':''; ?>>Drinks</option>
                        <option value="foods" <?php echo $product['category']=='foods'?'selected':''; ?>>Foods</option>
                        <option value="desserts" <?php echo $product['category']=='desserts'?'selected':''; ?>>Desserts</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label for="status" class="form-label">Status</label>
                    <select name="status" class="form-select" id="status" required>
                        <option value="active" <?php echo $product['status']=='active'?'selected':''; ?>>Active</option>
                        <option value="inactive" <?php echo $product['status']=='inactive'?'selected':''; ?>>Inactive</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label for="image" class="form-label">Product Image</label><br>
                    <img src="uploads/<?php echo $product['image']; ?>" alt="Current Image" class="preview"><br>
                    <input type="file" name="image" id="image" class="form-control">
                    <small class="text-muted">Leave empty to keep current image</small>
                </div>

                <button type="submit" name="update_product" class="btn btn-common">Save Changes</button>
                <a href="manage_products.php" class="btn btn-secondary">Cancel</a>
            </form>
        </div>
    </div>
</div>
<script src="js/jquery-3.2.1.min.js"></script>
<script src="js/bootstrap.min.js"></script>
</body>
</html>
