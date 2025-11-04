<?php
require_once 'session_check.php';
require_once 'db_connection.php';

// Only admin or cashier can access POS
if (!is_admin() && !is_cashier()) {
    redirect('login.php');
}

// Start cart session
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Handle add to cart
if (isset($_POST['product_id'], $_POST['quantity'])) {
    $product_id = intval($_POST['product_id']);
    $quantity = intval($_POST['quantity']);

    // Fetch product info
    $result = mysqli_query($conn, "SELECT * FROM products WHERE id=$product_id AND status='active'");
    $product = mysqli_fetch_assoc($result);

    if ($product) {
        $cart_item = [
            'product_id' => $product['id'],
            'name' => $product['name'],
            'unit_price' => $product['price'],
            'quantity' => $quantity,
            'subtotal' => $product['price'] * $quantity
        ];

        // Add to session cart
        $_SESSION['cart'][] = $cart_item;
        $success = "Added {$product['name']} to cart!";
    }
}

// Fetch products
$products = mysqli_query($conn, "SELECT * FROM products WHERE status='active'");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>POS - Elderflower Café</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<div class="container mt-5">
    <h2>🛒 POS Menu</h2>

    <?php if(isset($success)): ?>
        <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
    <?php endif; ?>

    <div class="row">
        <?php while($row = mysqli_fetch_assoc($products)): ?>
            <div class="col-md-3 mb-4">
                <div class="card">
                    <img src="images/<?php echo htmlspecialchars($row['image']); ?>" class="card-img-top" alt="<?php echo htmlspecialchars($row['name']); ?>">
                    <div class="card-body">
                        <h5 class="card-title"><?php echo htmlspecialchars($row['name']); ?></h5>
                        <p class="card-text">₱<?php echo number_format($row['price'],2); ?></p>
                        <form method="post">
                            <input type="hidden" name="product_id" value="<?php echo $row['id']; ?>">
                            <input type="number" name="quantity" value="1" min="1" class="form-control mb-2">
                            <button type="submit" class="btn btn-success btn-sm btn-block">Add to Cart</button>
                        </form>
                    </div>
                </div>
            </div>
        <?php endwhile; ?>
    </div>

    <a href="pos_cart.php" class="btn btn-primary">View Cart (<?php echo count($_SESSION['cart']); ?>)</a>
</div>
<script src="js/bootstrap.min.js"></script>
</body>
</html>
