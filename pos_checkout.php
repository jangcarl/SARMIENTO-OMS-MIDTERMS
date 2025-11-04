<?php
require_once 'session_check.php';
require_once 'db_connection.php';

if (!is_admin() && !is_cashier()) {
    redirect('login.php');
}

// Ensure cart is not empty
if (!isset($_SESSION['cart']) || count($_SESSION['cart']) === 0) {
    redirect('pos_menu.php');
}

$current_user = get_current_user_info();

// Calculate total
$total = 0;
foreach ($_SESSION['cart'] as $item) {
    $total += $item['subtotal'];
}

// Handle checkout
if (isset($_POST['pay_amount'])) {
    $pay_amount = floatval($_POST['pay_amount']);
    $change = $pay_amount - $total;

    if ($pay_amount >= $total) {
        // Generate order number
        $order_number = 'ORD'.time();

        // Insert into orders
        $stmt = $conn->prepare("INSERT INTO orders (order_number, cashier_id, total_amount, payment_amount, change_amount) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("siidd", $order_number, $current_user['id'], $total, $pay_amount, $change);
        $stmt->execute();
        $order_id = $stmt->insert_id;

        // Insert order items
        $stmt_item = $conn->prepare("INSERT INTO order_items (order_id, product_id, product_name, quantity, unit_price, subtotal) VALUES (?, ?, ?, ?, ?, ?)");
        foreach($_SESSION['cart'] as $item) {
            $stmt_item->bind_param("iisidd", $order_id, $item['product_id'], $item['name'], $item['quantity'], $item['unit_price'], $item['subtotal']);
            $stmt_item->execute();
        }

        // Clear cart
        $_SESSION['cart'] = [];

        $success = "Payment successful! Change: ₱" . number_format($change,2);
    } else {
        $error = "Insufficient payment amount.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Checkout - Elderflower Café</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<div class="container mt-5">
    <h2>💳 Checkout</h2>

    <?php if(isset($error)): ?>
        <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
    <?php elseif(isset($success)): ?>
        <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
        <a href="pos_menu.php" class="btn btn-primary">Start New Order</a>
    <?php endif; ?>

    <?php if(!isset($success)): ?>
        <p>Total Amount: <strong>₱<?php echo number_format($total,2); ?></strong></p>
        <form method="post">
            <div class="form-group">
                <label>Payment Amount</label>
                <input type="number" step="0.01" name="pay_amount" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-success mt-2">Pay</button>
        </form>
    <?php endif; ?>
</div>
<script src="js/bootstrap.min.js"></script>
</body>
</html>
