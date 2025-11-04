<?php
require_once 'session_check.php';
require_once 'db_connection.php';

// Check if user is super admin
if (!is_superadmin()) {
    redirect('admin_dashboard.php');
}

// Get current user info
$current_user = get_current_user_info();

// Get statistics
$stats_query = "
    SELECT 
        (SELECT COUNT(*) FROM users WHERE role = 'admin') as total_admins,
        (SELECT COUNT(*) FROM users WHERE role = 'admin' AND status = 'active') as active_admins,
        (SELECT COUNT(*) FROM users WHERE role = 'admin' AND status = 'suspended') as suspended_admins,
        (SELECT COUNT(*) FROM products) as total_products,
        (SELECT COUNT(*) FROM orders) as total_orders,
        (SELECT IFNULL(SUM(total_amount), 0) FROM orders) as total_revenue
";
$stats_result = mysqli_query($conn, $stats_query);
$stats = mysqli_fetch_assoc($stats_result);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Super Admin Dashboard - Elderflower OMS</title>

    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/custom.css">

    <style>
        body {
            background: #f7f7f7;
            font-family: 'Athiti', sans-serif;
        }

        .top-navbar {
            background: #687468;
            padding: 15px 0;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }

        .top-navbar .navbar-brand {
            color: #fff;
            font-weight: bold;
            font-size: 24px;
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .user-info .badge {
            background: #fff;
            color: #687468;
            font-weight: bold;
            padding: 5px 12px;
            border-radius: 12px;
        }

        .btn-logout {
            background-color: #687468;
            color: white;
            border: none;
            padding: 6px 15px;
            border-radius: 8px;
            font-weight: bold;
            transition: 0.3s;
        }

        .btn-logout:hover {
            background-color: #556156;
            color: white;
        }

        .dashboard-header {
            background: white;
            padding: 25px;
            border-radius: 8px;
            margin-bottom: 30px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        }

        .dashboard-header h1 {
            margin: 0;
            font-size: 28px;
            color: #687468;
        }

        .dashboard-header p {
            color: #556156;
            margin-top: 5px;
        }

        .stat-card {
            background: white;
            border-radius: 8px;
            padding: 20px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
            text-align: center;
            transition: 0.3s;
        }

        .stat-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }

        .stat-card h3 {
            font-size: 32px;
            font-weight: bold;
            color: #687468;
        }

        .stat-card p {
            color: #556156;
            margin-top: 5px;
        }

        .quick-action-card {
            background: white;
            border-radius: 8px;
            padding: 25px;
            text-align: center;
            transition: 0.3s;
            cursor: pointer;
            height: 100%;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        }

        .quick-action-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 5px 20px rgba(102,126,234,0.15);
        }

        .quick-action-card i {
            font-size: 48px;
            margin-bottom: 15px;
        }

        .quick-action-card h4 {
            color: #687468;
            margin-bottom: 8px;
        }

        .quick-action-card p {
            color: #556156;
            font-size: 14px;
        }
    </style>
</head>
<body>
<header class="top-navbar">
    <nav class="navbar navbar-expand-lg">
        <div class="container">
            <a class="navbar-brand" href="superadmin_dashboard.php">👑 ELDERFLOWER❀</a>
            <div class="ml-auto user-info">
                <span class="badge">👤 <?php echo htmlspecialchars($current_user['full_name']); ?></span>
                <span class="badge">⭐ Super Administrator</span>
                <a href="logout.php" class="btn-logout">Logout</a>
            </div>
        </div>
    </nav>
</header>

<div class="container mt-4">
    <!-- Welcome Section -->
    <div class="dashboard-header">
        <h1>Welcome, Super Administrator! </h1>
        <p>Full control over the Elderflower Order Management System</p>
    </div>

    <!-- Stats -->
    <div class="row">
        <div class="col-md-4">
            <div class="stat-card">
                <h3><?php echo $stats['total_admins']; ?></h3>
                <p>Total Cashier Accounts</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-card">
                <h3><?php echo $stats['active_admins']; ?></h3>
                <p>Active Cashiers</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-card">
                <h3><?php echo $stats['suspended_admins']; ?></h3>
                <p>Suspended Accounts</p>
            </div>
        </div>
    </div>

    <div class="row mt-3">
        <div class="col-md-4">
            <div class="stat-card">
                <h3><?php echo $stats['total_products']; ?></h3>
                <p>Total Products</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-card">
                <h3><?php echo $stats['total_orders']; ?></h3>
                <p>Total Orders</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-card">
                <h3>₱<?php echo number_format($stats['total_revenue'], 2); ?></h3>
                <p>Total Revenue</p>
            </div>
        </div>
    </div>

<!-- Quick Actions -->
<div class="row mt-4 justify-content-center">
    <div class="col-md-3 mb-3">
        <a href="manage_users.php" style="text-decoration:none">
            <div class="quick-action-card h-100 d-flex flex-column justify-content-center">
                <i>👥</i>
                <h4>Manage Users</h4>
                <p>Register, suspend, or manage cashier accounts</p>
            </div>
        </a>
    </div>

    <div class="col-md-3 mb-3">
        <a href="manage_products.php" style="text-decoration:none">
            <div class="quick-action-card h-100 d-flex flex-column justify-content-center">
                <i>📦</i>
                <h4>Manage Products</h4>
                <p>Add or edit menu items</p>
            </div>
        </a>
    </div>

    <div class="col-md-3 mb-3">
        <a href="view_reports.php" style="text-decoration:none">
            <div class="quick-action-card h-100 d-flex flex-column justify-content-center">
                <i>📊</i>
                <h4>View Reports</h4>
                <p>Sales and transaction reports</p>
            </div>
        </a>
    </div>
</div>


<script src="js/jquery-3.2.1.min.js"></script>
<script src="js/bootstrap.min.js"></script>
</body>
</html>
