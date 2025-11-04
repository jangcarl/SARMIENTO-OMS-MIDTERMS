<?php
require_once 'config.php'; // or db_connection.php

// Redirect if already logged in
if (is_logged_in()) {
    if (is_superadmin()) {
        redirect('superadmin_dashboard.php');
    } else {
        redirect('admin_dashboard.php');
    }
}

$error_message = '';
$success_message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = clean_input($_POST['username']);
    $password = $_POST['password'];

    if (empty($username) || empty($password)) {
        $error_message = "Please enter both username and password.";
    } else {
        $query = "SELECT * FROM users WHERE username=? LIMIT 1";
        $stmt = mysqli_prepare($conn, $query);
        mysqli_stmt_bind_param($stmt, "s", $username);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);

        if ($row = mysqli_fetch_assoc($result)) {
            if ($row['status'] === 'suspended') {
                $error_message = "Your account has been suspended. Contact admin.";
            } else if (password_verify($password, $row['password'])) {
                $_SESSION['user_id'] = $row['id'];
                $_SESSION['username'] = $row['username'];
                $_SESSION['full_name'] = $row['full_name'];
                $_SESSION['role'] = $row['role'];

                if ($row['role'] === 'superadmin') {
                    redirect('superadmin_dashboard.php');
                } else {
                    redirect('admin_dashboard.php');
                }
            } else {
                $error_message = "Invalid username or password.";
            }
        } else {
            $error_message = "Invalid username or password.";
        }

        mysqli_stmt_close($stmt);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Login - Elderflower OMS</title>
<link rel="stylesheet" href="css/bootstrap.min.css">
<link rel="stylesheet" href="css/style.css">
<link rel="stylesheet" href="css/custom.css">

<style>
body {
    background: #f7f7f7;
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    font-family: 'Athiti', sans-serif;
}

.login-container {
    background: white;
    border-radius: 12px;
    box-shadow: 0 8px 25px rgba(0,0,0,0.1);
    overflow: hidden;
    max-width: 400px;
    width: 100%;
    margin: 20px;
}

.login-header {
    background: #687468;  /* matches dashboard top navbar */
    color: white;
    padding: 30px;
    text-align: center;
}

.login-header h2 {
    margin: 0;
    font-size: 28px;
    font-weight: bold;
}

.login-header p {
    margin: 5px 0 0 0;
    font-size: 14px;
    opacity: 0.9;
}

.login-body {
    padding: 35px;
}

h4.login-title {
    text-align: center;
    margin-bottom: 30px;
    color: #333;
    font-weight: 600;
}

.form-group label {
    font-weight: 600;
    color: #556156;
}

.form-control {
    height: 45px;
    border-radius: 8px;
    border: 1.8px solid #ddd;
    padding: 8px 12px;
    font-size: 15px;
    transition: all 0.3s;
}

.form-control:focus {
    border-color: #687468;
    box-shadow: 0 0 8px rgba(104,116,104,0.25);
}

.btn-login {
    width: 100%;
    height: 45px;
    background-color: #687468;  /* match dashboard primary color */
    border: none;
    border-radius: 8px;
    color: white;
    font-size: 16px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.2s;
}

.btn-login:hover {
    background-color: #556156;  /* darker shade on hover */
    transform: translateY(-2px);
    box-shadow: 0 6px 18px rgba(85,97,86,0.4);
}

.alert {
    border-radius: 8px;
    padding: 12px 15px;
    margin-bottom: 20px;
}

.default-credentials {
    background: #f8f9fa;
    border-radius: 8px;
    padding: 12px 15px;
    margin-top: 20px;
    font-size: 13px;
}

.default-credentials strong {
    color: #687468;
}

.back-to-site {
    text-align: center;
    margin-top: 20px;
}

.back-to-site a {
    color: #687468;
    text-decoration: none;
    font-weight: 600;
}

.back-to-site a:hover {
    text-decoration: underline;
}
</style>

</head>
<body>
<div class="login-container">
    <div class="login-header">
        <h2>ELDERFLOWER❀</h2>
        <p>Order Management System</p>
    </div>
    
    <div class="login-body">
        <h4 class="login-title">Login to Continue</h4>
        
        <?php if (!empty($error_message)): ?>
            <div class="alert alert-danger">
                <strong>Error!</strong> <?php echo $error_message; ?>
            </div>
        <?php endif; ?>
        
        <?php if (!empty($success_message)): ?>
            <div class="alert alert-success">
                <?php echo $success_message; ?>
            </div>
        <?php endif; ?>
        
        <form method="POST" action="">
            <div class="form-group">
                <label for="username">Username</label>
                <input type="text" class="form-control" id="username" name="username" 
                       placeholder="Enter your username" required autofocus>
            </div>
            
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" class="form-control" id="password" name="password" 
                       placeholder="Enter your password" required>
            </div>
            
            <button type="submit" class="btn btn-login">LOGIN</button>
        </form>
        
        <div class="default-credentials">
            <strong>🔐 Default Login Credentials:</strong><br>
            <strong>Super Admin:</strong> superadmin / admin123
        </div>
        
        <div class="back-to-site">
            <a href="index.html">← Back to Website</a>
        </div>
    </div>
</div>

<script src="js/jquery-3.2.1.min.js"></script>
<script src="js/bootstrap.min.js"></script>
</body>
</html>
