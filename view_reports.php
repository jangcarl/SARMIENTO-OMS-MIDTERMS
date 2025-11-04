<?php
// =============================================
// VIEW REPORTS PAGE
// =============================================
require_once 'session_check.php';
require_once 'db_connection.php';

// Only superadmin or admin can view reports
if (!is_superadmin() && !is_admin()) {
    redirect('login.php');
}

// Fetch all orders
$query = "SELECT o.*, u.full_name AS cashier_name 
          FROM orders o
          LEFT JOIN users u ON o.cashier_id = u.id
          ORDER BY o.order_date DESC";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>View Reports - Elderflower OMS</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="css/style.css">
    <style>
        body {
            background: #f7f7f7;
            font-family: 'Athiti', sans-serif;
        }
        .page-header {
            background: #687468;
            color: #fff;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 30px;
        }
        table th {
            background-color: #687468;
            color: #fff;
        }
    </style>
</head>
<body>
<div class="container mt-5">
    <div class="page-header">
        <h2>📊 Order Reports</h2>
    </div>

    <!-- PDF Button -->
    <div class="text-right mb-3">
        <a href="generate_report.php" target="_blank" class="btn btn-success">
            🖨️ Print PDF Report
        </a>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <table class="table table-bordered table-hover">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Order Number</th>
                        <th>Cashier</th>
                        <th>Total Amount</th>
                        <th>Payment Amount</th>
                        <th>Change</th>
                        <th>Order Date</th>
                    </tr>
                </thead>
                <tbody>
                <?php if (mysqli_num_rows($result) > 0): ?>
                    <?php $i = 1; while ($row = mysqli_fetch_assoc($result)): ?>
                        <tr>
                            <td><?php echo $i++; ?></td>
                            <td><?php echo htmlspecialchars($row['order_number']); ?></td>
                            <td><?php echo htmlspecialchars($row['cashier_name'] ?? 'N/A'); ?></td>
                            <td><?php echo number_format($row['total_amount'], 2); ?></td>
                            <td><?php echo number_format($row['payment_amount'], 2); ?></td>
                            <td><?php echo number_format($row['change_amount'], 2); ?></td>
                            <td><?php echo date("M d, Y h:i A", strtotime($row['order_date'])); ?></td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="7" class="text-center text-muted">No orders found.</td>
                    </tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="text-center mt-4">
        <a href="superadmin_dashboard.php" class="btn btn-secondary">← Back to Dashboard</a>
    </div>
</div>

<script src="js/jquery-3.2.1.min.js"></script>
<script src="js/bootstrap.min.js"></script>
</body>
</html>
