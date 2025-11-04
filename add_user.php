<?php
require_once 'session_check.php';
require_once 'config.php';

// ✅ Restrict access to superadmin only
if (!is_superadmin()) {
    redirect('dashboard.php');
}

$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = clean_input($_POST['username']);
    $password = password_hash($_POST['password'], PASSWORD_BCRYPT);
    $full_name = clean_input($_POST['full_name']);
    $role = 'admin'; // only admin accounts can be created
    $status = 'active';

    // Check if username exists
    $check = mysqli_prepare($conn, "SELECT id FROM users WHERE username = ?");
    mysqli_stmt_bind_param($check, "s", $username);
    mysqli_stmt_execute($check);
    mysqli_stmt_store_result($check);

    if (mysqli_stmt_num_rows($check) > 0) {
        $error = "Username already exists!";
    } else {
        // Insert new admin user
        $stmt = mysqli_prepare($conn, "INSERT INTO users (username, password, full_name, role, status, date_added) VALUES (?, ?, ?, ?, ?, NOW())");
        mysqli_stmt_bind_param($stmt, "sssss", $username, $password, $full_name, $role, $status);

        if (mysqli_stmt_execute($stmt)) {
            $success = "Cashier account successfully created!";
        } else {
            $error = "Failed to create account. Please try again.";
        }

        mysqli_stmt_close($stmt);
    }

    mysqli_stmt_close($check);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add New User | Elderflower OMS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="card shadow-lg">
        <div class="card-header bg-dark text-white">
            <h4 class="mb-0">👥 Register New Cashier Account</h4>
        </div>
        <div class="card-body">
            <?php if ($success): ?>
                <div class="alert alert-success"><?= $success ?></div>
            <?php elseif ($error): ?>
                <div class="alert alert-danger"><?= $error ?></div>
            <?php endif; ?>

            <form method="POST" action="">
                <div class="mb-3">
                    <label for="full_name" class="form-label">Full Name</label>
                    <input type="text" class="form-control" name="full_name" id="full_name" required>
                </div>

                <div class="mb-3">
                    <label for="username" class="form-label">Username</label>
                    <input type="text" class="form-control" name="username" id="username" required>
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" class="form-control" name="password" id="password" required>
                </div>

                <button type="submit" class="btn btn-success">Register Cashier</button>
                <a href="manage_users.php" class="btn btn-secondary">Back to Manage Users</a>
            </form>
        </div>
    </div>
</div>

</body>
</html>
