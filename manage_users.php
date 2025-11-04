<?php
// =============================================
// MANAGE USERS PAGE (Superadmin Only)
// =============================================
require_once 'session_check.php';

if (!is_superadmin()) {
    redirect('admin_dashboard.php');
}

// Fetch all users
$query = "SELECT * FROM users ORDER BY date_added DESC";
$result = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Users - Elderflower OMS</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/custom.css">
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
        .btn-common {
            background-color: #687468;
            color: white;
            border: none;
        }
        .btn-common:hover {
            background-color: #556156;
        }
        table th {
            background-color: #687468;
            color: #fff;
        }
        .status-active {
            color: #28a745;
            font-weight: bold;
        }
        .status-suspended {
            color: #dc3545;
            font-weight: bold;
        }
        .actions a {
            margin-right: 5px;
        }
    </style>
</head>
<body>
<div class="container mt-5">
    <div class="page-header d-flex justify-content-between align-items-center">
        <h2 class="m-0">👥 Manage Users</h2>
        <a href="add_user.php" class="btn btn-light">+ Add New User</a>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <table class="table table-bordered table-hover align-middle">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Full Name</th>
                        <th>Username</th>
                        <th>Role</th>
                        <th>Status</th>
                        <th>Date Added</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                <?php if (mysqli_num_rows($result) > 0): ?>
                    <?php $i = 1; while ($row = mysqli_fetch_assoc($result)): ?>
                        <tr>
                            <td><?php echo $i++; ?></td>
                            <td><?php echo htmlspecialchars($row['full_name']); ?></td>
                            <td><?php echo htmlspecialchars($row['username']); ?></td>
                            <td><?php echo ucfirst($row['role']); ?></td>
                            <td class="<?php echo $row['status'] === 'active' ? 'status-active' : 'status-suspended'; ?>">
                                <?php echo ucfirst($row['status']); ?>
                            </td>
                            <td><?php echo date("M d, Y h:i A", strtotime($row['date_added'])); ?></td>
                            <td class="actions">
                                <?php if ($row['role'] !== 'superadmin'): ?>
                                    <?php if ($row['status'] === 'active'): ?>
                                        <a href="user_action.php?action=suspend&id=<?php echo $row['id']; ?>" 
                                           class="btn btn-warning btn-sm"
                                           onclick="return confirm('Suspend this account?');">
                                           Suspend
                                        </a>
                                    <?php else: ?>
                                        <a href="user_action.php?action=activate&id=<?php echo $row['id']; ?>" 
                                           class="btn btn-success btn-sm"
                                           onclick="return confirm('Activate this account?');">
                                           Activate
                                        </a>
                                    <?php endif; ?>

                                    <a href="user_action.php?action=delete&id=<?php echo $row['id']; ?>" 
                                       class="btn btn-danger btn-sm"
                                       onclick="return confirm('Delete this account permanently?');">
                                       Delete
                                    </a>
                                <?php else: ?>
                                    <span class="text-muted">—</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="7" class="text-center text-muted">No users found.</td>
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
