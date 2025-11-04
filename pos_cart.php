<?php
require_once 'session_check.php';
require_once 'db_connection.php';

// Only admin or cashier
if (!is_admin() && !is_cashier()) {
    redirect('login.php');
}

// Initialize cart
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Handle remove item
if (isset($_GET['remove'])) {
    $index = intval($_GET['remove']);
    if (isset($_SESSION['cart'][$index])) {
        unset($_SESSION['cart'][$index]);
        $_SESSION['cart'] = array_values($_SESSION['cart']); // Reindex
        $success = "Item removed from cart.";
    }
}

// Handle update quantities
if (isset($_POST['update'])) {
    foreach ($_POST['quantities'] as $i => $qty) {
        $qty = intval($qty);
        if ($qty > 0 && isset($_SESSION['cart'][$i])) {
            $_SESSION['cart'][$i]['quantity'] = $qty;
            $_SESSION['cart'][$i]['subtotal'] = $_SESSION['cart'][$i]['unit_price'] * $qty;
        }
    }
    $success = "Cart updated.";
}

// Calculate total
$total = 0;
foreach ($_SESSION['cart'] as $item) {
    $total += $item['subtotal'];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>POS Cart - Elderflower Café</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<div class="container mt-5">
    <h2>🛒 Current Cart</h2>

    <?php if(isset($success)): ?>
        <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
    <?php endif; ?>

    <?php if(count($_SESSION['cart']) > 0): ?>
        <form method="post">
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Product</th>
                    <th>Unit Price</th>
                    <th>Quantity</th>
                    <th>Subtotal</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($_SESSION['cart'] as $i => $item): ?>
                    <tr>
                        <td><?php echo $i+1; ?></td>
                        <td><?php echo htmlspecialchars($item['name']); ?></td>
                        <td>₱<?php echo number_format($item['unit_price'],2); ?></td>
                        <td><input type="number" name="quantities[<?php echo $i; ?>]" value="<?php echo $item['quantity']; ?>" min="1" class="form-control"></td>
                        <td>₱<?php echo number_format($item['subtotal'],2); ?></td>
                        <td><a href="?remove=<?php echo $i; ?>" class="btn btn-danger btn-sm">Remove</a></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <p class="text-right"><strong>Total: ₱<?php echo number_format($total,2); ?></strong></p>

        <div class="d-flex justify-content-between">
            <button type="submit" name="update" class="btn btn-warning">Update Cart</button>
            <a href="pos_checkout.php" class="btn btn-success">Proceed to Checkout</a>
        </div>
        </form>
    <?php else: ?>
        <p class="text-muted">Your cart is empty.</p>
        <a href="pos_menu.php" class="btn btn-primary">Go Back to Menu</a>
    <?php endif; ?>
</div>
<script src="js/bootstrap.min.js"></script>
</body>
</html>
