<?php
require_once 'session_check.php';
require_once 'db_connection.php';

if (!is_superadmin()) {
    redirect('admin_dashboard.php');
}

if (isset($_GET['id'], $_GET['action'])) {
    $user_id = intval($_GET['id']);
    $action = $_GET['action'];

    if ($action === 'delete') {
        // Check if user has orders
        $check_orders = mysqli_query($conn, "SELECT COUNT(*) AS total FROM orders WHERE cashier_id=$user_id");
        $data = mysqli_fetch_assoc($check_orders);

        if ($data['total'] > 0) {
            // Cannot delete, redirect with reason
            redirect('manage_users.php?delete=failed&reason=has_orders');
        } else {
            mysqli_query($conn, "DELETE FROM users WHERE id=$user_id");
            redirect('manage_users.php?delete=success');
        }

    } elseif ($action === 'suspend') {
        mysqli_query($conn, "UPDATE users SET status='suspended' WHERE id=$user_id");
        redirect('manage_users.php?suspend=success');

    } elseif ($action === 'activate') {
        mysqli_query($conn, "UPDATE users SET status='active' WHERE id=$user_id");
        redirect('manage_users.php?activate=success');
    }

} else {
    redirect('manage_users.php');
}
