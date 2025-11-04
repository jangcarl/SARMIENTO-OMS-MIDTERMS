<?php
// =============================================
// ADD PRODUCT PAGE (Admin + Superadmin)
// =============================================
require_once 'session_check.php';

if (!is_admin() && !is_superadmin()) {
    redirect('login.php');
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = clean_input($_POST['name']);
    $description = clean_input($_POST['description']);
    $price = clean_input($_POST['price']);
    $category = clean_input($_POST['category']);
    $status = 'active';
    $added_by = $_SESSION['user_id'];
    $date_added = date('Y-m-d H:i:s');

    // Handle image upload
    $image_name = 'default-product.jpg';
    if (!empty($_FILES['image']['name'])) {
        $target_dir = "uploads/";
        $image_name = time() . "_" . basename($_FILES['image']['name']);
        $target_file = $target_dir . $image_name;

        $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
        $allowed_types = ['jpg', 'jpeg', 'png', 'gif'];

        if (in_array($imageFileType, $allowed_types)) {
            move_uploaded_file($_FILES['image']['tmp_name'], $target_file);
        } else {
            echo "<script>alert('Invalid image type. Please upload JPG, PNG, or GIF only.');</script>";
            $image_name = 'default-product.jpg';
        }
    }

    // Insert product into database
    $query = "INSERT INTO products (name, description, price, category, image, added_by, status, date_added)
              VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "ssdsssss", $name, $description, $price, $category, $image_name, $added_by, $status, $date_added);

    if (mysqli_stmt_execute($stmt)) {
        echo "<script>alert('✅ Product added successfully!'); window.location='manage_products.php';</script>";
    } else {
        echo "<script>alert('❌ Error adding product.');</script>";
    }

    mysqli_stmt_close($stmt);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Product - Elderflower OMS</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <style>
        body {
            background: #f7f7f7;
            font-family: 'Athiti', sans-serif;
        }
        .page-header {
            background: #687468;
            color: #fff;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 30px;
        }
        .btn-common {
            background-color: #687468;
            color: white;
            border: none;
        }
        .btn-common:hover {
            background-color: #556156;
        }
        .card {
            border: none;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
    </style>
</head>
<body>
<div class="container mt-5">
    <div class="page-header">
        <h2 class="m-0">➕ Add New Product</h2>
    </div>

    <div class="card p-4">
        <form method="POST" enctype="multipart/form-data">
            <div class="mb-3">
                <label class="form-label">Product Name</label>
                <input type="text" name="name" class="form-control" required placeholder="Enter product name">
            </div>

            <div class="mb-3">
                <label class="form-label">Description</label>
                <textarea name="description" class="form-control" rows="3" placeholder="Optional description"></textarea>
            </div>

            <div class="mb-3">
                <label class="form-label">Price (₱)</label>
                <input type="number" step="0.01" name="price" class="form-control" required placeholder="Enter product price">
            </div>

            <div class="mb-3">
                <label class="form-label">Category</label>
                <select name="category" class="form-select" required>
                    <option value="">Select category</option>
                    <option value="drinks">Drinks</option>
                    <option value="foods">Foods</option>
                    <option value="desserts">Desserts</option>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Product Image</label>
                <input type="file" name="image" class="form-control">
                <small class="text-muted">Accepted formats: JPG, PNG, GIF</small>
            </div>

            <button type="submit" class="btn btn-common">Add Product</button>
            <a href="manage_products.php" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
</div>

<script src="js/jquery-3.2.1.min.js"></script>
<script src="js/bootstrap.min.js"></script>
</body>
</html>
