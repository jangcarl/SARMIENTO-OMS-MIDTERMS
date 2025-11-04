<?php
// =============================================
// POS PAGE (Cashiers)
// =============================================
require_once 'session_check.php';
require_once 'db_connection.php';

if (!is_cashier()) {
    redirect('login.php');
}

// Fetch active products
$product_query = "SELECT * FROM products WHERE status='active' ORDER BY name ASC";
$product_result = mysqli_query($conn, $product_query);

// Handle order submission
if (isset($_POST['submit_order'])) {
    $cashier_id = $_SESSION['user_id'];
    $order_number = 'ORD-' . time(); // Simple order number
    $total_amount = $_POST['total_amount'];
    $payment_amount = $_POST['payment_amount'];
    $change_amount = $payment_amount - $total_amount;

    // Insert into orders table
    $stmt = mysqli_prepare($conn, "INSERT INTO orders (order_number, cashier_id, total_amount, payment_amount, change_amount) VALUES (?, ?, ?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "siidd", $order_number, $cashier_id, $total_amount, $payment_amount, $change_amount);
    mysqli_stmt_execute($stmt);

    $order_id = mysqli_insert_id($conn);

    // Insert each item into order_items
    foreach ($_POST['product_id'] as $index => $product_id) {
        $product_name = $_POST['product_name'][$index];
        $quantity = $_POST['quantity'][$index];
        $unit_price = $_POST['unit_price'][$index];
        $subtotal = $_POST['subtotal'][$index];

        $stmt_item = mysqli_prepare($conn, "INSERT INTO order_items (order_id, product_id, product_name, quantity, unit_price, subtotal) VALUES (?, ?, ?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmt_item, "iisdid", $order_id, $product_id, $product_name, $quantity, $unit_price, $subtotal);
        mysqli_stmt_execute($stmt_item);
    }

    redirect('pos.php?success=1');
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>POS System - Elderflower OMS</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="css/style.css">
    <style>
        body { font-family: 'Athiti', sans-serif; background: #f7f7f7; }
        .product-card { margin-bottom: 20px; border: 1px solid #ddd; border-radius: 5px; padding: 10px; text-align: center; }
        .cart-table td, .cart-table th { vertical-align: middle; }
    </style>
</head>
<body>
<div class="container mt-5">
    <h2 class="mb-4">🛒 Point of Sale</h2>

    <!-- Success Message -->
    <?php if (isset($_GET['success'])): ?>
        <div class="alert alert-success">Order successfully submitted!</div>
    <?php endif; ?>

    <div class="row">
        <!-- Products -->
        <div class="col-md-6">
            <h4>Available Products</h4>
            <div class="row">
                <?php while ($product = mysqli_fetch_assoc($product_result)): ?>
                    <div class="col-md-6">
                        <div class="product-card">
                            <img src="images/<?php echo $product['image']; ?>" class="img-fluid mb-2" alt="<?php echo $product['name']; ?>">
                            <h5><?php echo htmlspecialchars($product['name']); ?></h5>
                            <p>₱<?php echo number_format($product['price'],2); ?></p>
                            <button class="btn btn-primary btn-sm add-to-cart"
                                data-id="<?php echo $product['id']; ?>"
                                data-name="<?php echo htmlspecialchars($product['name']); ?>"
                                data-price="<?php echo $product['price']; ?>"
                            >Add to Cart</button>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
        </div>

        <!-- Cart -->
        <div class="col-md-6">
            <h4>Current Order</h4>
            <form method="POST" id="orderForm">
                <table class="table table-bordered cart-table">
                    <thead>
                        <tr>
                            <th>Product</th>
                            <th>Qty</th>
                            <th>Unit Price</th>
                            <th>Subtotal</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody id="cartBody">
                        <tr><td colspan="5" class="text-center">No items in cart</td></tr>
                    </tbody>
                </table>

                <div class="mb-3">
                    <label>Total:</label>
                    <input type="text" id="totalAmount" name="total_amount" class="form-control" readonly value="0.00">
                </div>
                <div class="mb-3">
                    <label>Payment:</label>
                    <input type="number" step="0.01" name="payment_amount" class="form-control" id="paymentAmount" required>
                </div>
                <div class="mb-3">
                    <label>Change:</label>
                    <input type="text" id="changeAmount" class="form-control" readonly value="0.00">
                </div>
                <button type="submit" name="submit_order" class="btn btn-success">Submit Order</button>
            </form>
        </div>
    </div>
</div>

<script src="js/jquery-3.2.1.min.js"></script>
<script>
$(document).ready(function(){
    let cart = [];

    function updateCart() {
        let html = '';
        let total = 0;

        if(cart.length === 0) {
            html = '<tr><td colspan="5" class="text-center">No items in cart</td></tr>';
        } else {
            cart.forEach((item, index) => {
                let subtotal = item.price * item.qty;
                total += subtotal;
                html += `<tr>
                    <td>${item.name}<input type="hidden" name="product_name[]" value="${item.name}"></td>
                    <td><input type="number" name="quantity[]" value="${item.qty}" min="1" class="form-control qty-input" data-index="${index}"></td>
                    <td><input type="hidden" name="unit_price[]" value="${item.price}">₱${item.price.toFixed(2)}</td>
                    <td><input type="hidden" name="subtotal[]" value="${subtotal}">₱${subtotal.toFixed(2)}</td>
                    <td><button type="button" class="btn btn-danger btn-sm remove-item" data-index="${index}">Remove</button></td>
                    <input type="hidden" name="product_id[]" value="${item.id}">
                </tr>`;
            });
        }

        $('#cartBody').html(html);
        $('#totalAmount').val(total.toFixed(2));
        let payment = parseFloat($('#paymentAmount').val()) || 0;
        $('#changeAmount').val((payment - total).toFixed(2));
    }

    // Add to cart
    $('.add-to-cart').click(function(){
        let id = $(this).data('id');
        let name = $(this).data('name');
        let price = parseFloat($(this).data('price'));
        let exists = cart.find(item => item.id === id);
        if(exists) {
            exists.qty += 1;
        } else {
            cart.push({id, name, price, qty: 1});
        }
        updateCart();
    });

    // Remove item
    $(document).on('click', '.remove-item', function(){
        let index = $(this).data('index');
        cart.splice(index, 1);
        updateCart();
    });

    // Update quantity
    $(document).on('input', '.qty-input', function(){
        let index = $(this).data('index');
        cart[index].qty = parseInt($(this).val());
        updateCart();
    });

    // Update change on payment input
    $('#paymentAmount').on('input', function(){
        updateCart();
    });
});
</script>
</body>
</html>
