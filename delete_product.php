<?php
// =============================================
// DELETE PRODUCT PAGE
// =============================================

require_once 'session_check.php';
require_once 'db_connection.php';

// Only superadmin or admin can delete products
if (!is_superadmin() && !is_admin()) {
    redirect('login.php');
}

// Check if product ID is set
if (isset($_GET['id'])) {
    $id = intval($_GET['id']);

    // Optional: Verify product exists first
    $check = mysqli_query($conn, "SELECT * FROM products WHERE id=$id");
    if (mysqli_num_rows($check) > 0) {
        // Delete the product
        mysqli_query($conn, "DELETE FROM products WHERE id=$id");
        redirect('manage_products.php?delete=success');
    } else {
        // Product not found
        redirect('manage_products.php?delete=notfound');
    }
} else {
    redirect('manage_products.php');
}
?>
