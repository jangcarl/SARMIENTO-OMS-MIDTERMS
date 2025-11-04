<?php
// =============================================
// MANAGE PRODUCTS PAGE (Admin + Superadmin)
// =============================================
require_once 'session_check.php';

if (!is_logged_in()) {
    redirect('login.php');
}

// Fetch products from database
$query = "
    SELECT p.*, u.full_name AS added_by_name
    FROM products p
    LEFT JOIN users u ON p.added_by = u.id
    ORDER BY p.date_added DESC
";
$result = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Products - Elderflower OMS</title>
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
        table th {
            background-color: #687468;
            color: #fff;
        }
        img.product-img {
            width: 60px;
            height: 60px;
            object-fit: cover;
            border-radius: 8px;
        }
        .status-active {
            color: #28a745;
            font-weight: bold;
        }
        .status-inactive {
            color: #dc3545;
            font-weight: bold;
        }
    </style>
</head>
<body>
<div class="container mt-5">
    <div class="page-header d-flex justify-content-between align-items-center">
        <h2 class="m-0">📦 Manage Products</h2>
        <?php if (is_admin() || is_superadmin()): ?>
            <a href="add_product.php" class="btn btn-light">+ Add New Product</a>
        <?php endif; ?>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <table class="table table-bordered table-hover align-middle">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Image</th>
                        <th>Name</th>
                        <th>Category</th>
                        <th>Price (₱)</th>
                        <th>Status</th>
                        <th>Added By</th>
                        <th>Date Added</th>
                        <?php if (is_admin() || is_superadmin()): ?>
                            <th>Actions</th>
                        <?php endif; ?>
                    </tr>
                </thead>
                <tbody>
                <?php if (mysqli_num_rows($result) > 0): ?>
                    <?php $i = 1; while ($row = mysqli_fetch_assoc($result)): ?>
                        <tr>
                            <td><?php echo $i++; ?></td>
                            <td>
                                <img src="uploads/<?php echo htmlspecialchars($row['image']); ?>" class="product-img" alt="Product">
                            </td>
                            <td><?php echo htmlspecialchars($row['name']); ?></td>
                            <td><?php echo ucfirst($row['category']); ?></td>
                            <td>₱<?php echo number_format($row['price'], 2); ?></td>
                            <td class="<?php echo $row['status'] === 'active' ? 'status-active' : 'status-inactive'; ?>">
                                <?php echo ucfirst($row['status']); ?>
                            </td>
                            <td><?php echo htmlspecialchars($row['added_by_name'] ?? 'Unknown'); ?></td>
                            <td><?php echo date("M d, Y h:i A", strtotime($row['date_added'])); ?></td>

                            <?php if (is_admin() || is_superadmin()): ?>
                                <td>
                                    <a href="edit_product.php?id=<?php echo $row['id']; ?>" class="btn btn-warning btn-sm">Edit</a>
                                    <a href="delete_product.php?id=<?php echo $row['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this product?')">Delete</a>
                                </td>
                            <?php endif; ?>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="9" class="text-center text-muted">No products found.</td>
                    </tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="text-center mt-4">
        <?php if (is_superadmin()): ?>
            <a href="superadmin_dashboard.php" class="btn btn-secondary">← Back to Dashboard</a>
        <?php else: ?>
            <a href="admin_dashboard.php" class="btn btn-secondary">← Back to Dashboard</a>
        <?php endif; ?>
    </div>
</div>

<script src="js/jquery-3.2.1.min.js"></script>
<script src="js/bootstrap.min.js"></script>
</body>
</html>
