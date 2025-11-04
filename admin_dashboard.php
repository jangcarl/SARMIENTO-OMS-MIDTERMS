<?php
require_once 'session_check.php';
require_once 'db_connection.php';

// Make sure user is logged in
if (!isset($_SESSION['user_id'])) {
    redirect('login.php');
}

// Fetch current user data
$user_id = intval($_SESSION['user_id']);
$query = "SELECT * FROM users WHERE id = $user_id";
$result = mysqli_query($conn, $query);

if ($result && mysqli_num_rows($result) > 0) {
    $current_user = mysqli_fetch_assoc($result);
} else {
    $current_user = ['full_name' => 'Unknown', 'role' => 'unknown'];
}

// Get quick stats
$stats_query = "
    SELECT 
        (SELECT COUNT(*) FROM products WHERE status = 'active') as total_products,
        (SELECT COUNT(*) FROM orders WHERE DATE(order_date) = CURDATE()) as today_orders,
        (SELECT IFNULL(SUM(total_amount), 0) FROM orders WHERE DATE(order_date) = CURDATE()) as today_sales
";
$stats_result = mysqli_query($conn, $stats_query);
$stats = mysqli_fetch_assoc($stats_result);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard - Elderflower POS</title>
    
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
            <a class="navbar-brand" href="admin_dashboard.php">🌸 ELDERFLOWER❀</a>
            <div class="ml-auto user-info">
                <span class="badge">👤 <?php echo htmlspecialchars($current_user['full_name']); ?></span>
                <span class="badge">🏷️ <?php echo ucfirst($current_user['role']); ?></span>
                <a href="logout.php" class="btn-logout">Logout</a>
            </div>
        </div>
    </nav>
</header>

<div class="container mt-4">
    <!-- Welcome Section -->
    <div class="dashboard-header">
        <h1>Welcome back, <?php echo htmlspecialchars($current_user['full_name']); ?>! </h1>
        <p>Ready to manage the café efficiently</p>
    </div>

    <!-- Stats -->
    <div class="row">
        <div class="col-md-4">
            <div class="stat-card">
                <h3><?php echo $stats['total_products']; ?></h3>
                <p>Available Products</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-card">
                <h3><?php echo $stats['today_orders']; ?></h3>
                <p>Orders Today</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-card">
                <h3>₱<?php echo number_format($stats['today_sales'], 2); ?></h3>
                <p>Sales Today</p>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="row mt-4">
        <div class="col-md-4">
            <a href="pos_menu.php" style="text-decoration:none">
                <div class="quick-action-card">
                    <i>🛒</i>
                    <h4>Point of Sale</h4>
                    <p>Take orders and process payments</p>
                </div>
            </a>
        </div>
        <div class="col-md-4">
            <a href="manage_products.php" style="text-decoration:none">
                <div class="quick-action-card">
                    <i>📦</i>
                    <h4>Manage Products</h4>
                    <p>Add, edit, or remove menu items</p>
                </div>
            </a>
        </div>
        <div class="col-md-4">
            <a href="view_reports.php" style="text-decoration:none">
                <div class="quick-action-card">
                    <i>📊</i>
                    <h4>View Reports</h4>
                    <p>Check sales and transactions</p>
                </div>
            </a>
        </div>
    </div>
</div>

<script src="js/jquery-3.2.1.min.js"></script>
<script src="js/bootstrap.min.js"></script>
</body>
</html>