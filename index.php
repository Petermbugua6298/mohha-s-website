<?php
require('config/config.php');
require('config/common_start.php');

if (isset($_SESSION['user'])) {
    header('Location: admin/dashboard.php');
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Church Baptism Card Registration System</title>
    <link href="style/bootstrap.css" rel="stylesheet" type="text/css">
    <link href="style/style.css" rel="stylesheet" type="text/css">
</head>
<body>
    <div class="container">
        <nav class="navbar">
            <h1><?php echo $site_name; ?></h1>
        </nav>

        <div class="content">
            <div class="hero-section">
                <h2>Welcome to Baptism Registration</h2>
                <p>A system for managing church baptism registrations and card issuance</p>
            </div>

            <div class="login-section">
                <form action="system/login.php" method="POST">
                    <h3>Login</h3>
                    <div class="form-group">
                        <label>Username:</label>
                        <input type="text" name="username" required class="form-control">
                    </div>
                    <div class="form-group">
                        <label>Password:</label>
                        <input type="password" name="password" required class="form-control">
                    </div>
                    <button type="submit" class="btn btn-primary">Login</button>
                </form>
            </div>
        </div>

        <footer>
            <p>&copy; 2026 Church Baptism Registration System. All rights reserved.</p>
        </footer>
    </div>
</body>
</html>