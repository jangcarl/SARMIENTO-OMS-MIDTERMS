<?php
// =============================================
// SESSION CHECK MIDDLEWARE
// Include this at the top of protected pages
// =============================================

require_once 'config.php';

// Check if user is logged in
if (!is_logged_in()) {
    redirect('login.php');
}

function is_cashier() {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'cashier';
}

// Check if account status is still active
$user_id = $_SESSION['user_id'];
$query = "SELECT status FROM users WHERE id = ? LIMIT 1";
$stmt = mysqli_prepare($conn, $query);
mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

if ($row = mysqli_fetch_assoc($result)) {
    if ($row['status'] === 'suspended') {
        // Account has been suspended, destroy session and redirect
        session_destroy();
        redirect('login.php?error=suspended');
    }
} else {
    // User not found in database, destroy session
    session_destroy();
    redirect('login.php?error=invalid');
}

mysqli_stmt_close($stmt);
?>