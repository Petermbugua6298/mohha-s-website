<?php
require('../config/config.php');

if (!isset($_SESSION['user'])) {
    header('Location: ../index.php');
    exit();
}

// Get statistics
$total_members = mysql_num_rows(mysql_query("SELECT * FROM baptism_members"));
$total_cards = mysql_num_rows(mysql_query("SELECT * FROM baptism_cards"));
$pending_cards = mysql_num_rows(mysql_query("SELECT * FROM baptism_cards WHERE status='pending'"));
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Baptism Registration</title>
    <link href="../style/bootstrap.css" rel="stylesheet">
    <link href="../style/style.css" rel="stylesheet">
</head>
<body>
    <div class="container">
        <nav class="navbar">
            <h1>Baptism Registration - Admin Dashboard</h1>
            <div style="float: right;">
                <span>Welcome, <?php echo $_SESSION['user']; ?></span> | 
                <a href="../system/logout.php" style="color: white; text-decoration: none;">Logout</a>
            </div>
        </nav>

        <div class="content">
            <h2>Dashboard Overview</h2>
            
            <div class="dashboard-stats">
                <div class="stat-box">
                    <h3><?php echo $total_members; ?></h3>
                    <p>Total Members</p>
                </div>
                <div class="stat-box">
                    <h3><?php echo $total_cards; ?></h3>
                    <p>Total Cards Issued</p>
                </div>
                <div class="stat-box">
                    <h3><?php echo $pending_cards; ?></h3>
                    <p>Pending Cards</p>
                </div>
            </div>

            <div class="menu-links">
                <h3>Quick Actions</h3>
                <ul>
                    <li><a href="register_member.php" class="btn btn-primary" style="display: inline-block; margin: 10px 0; padding: 10px 15px; text-decoration: none;">Register New Member</a></li>
                    <li><a href="manage_members.php" class="btn btn-primary" style="display: inline-block; margin: 10px 0; padding: 10px 15px; text-decoration: none;">Manage Members</a></li>
                    <li><a href="manage_cards.php" class="btn btn-primary" style="display: inline-block; margin: 10px 0; padding: 10px 15px; text-decoration: none;">Manage Cards</a></li>
                    <li><a href="reports.php" class="btn btn-primary" style="display: inline-block; margin: 10px 0; padding: 10px 15px; text-decoration: none;">View Reports</a></li>
                </ul>
            </div>
        </div>

        <footer>
            <p>&copy; 2026 Church Baptism Registration System</p>
        </footer>
    </div>
</body>
</html>