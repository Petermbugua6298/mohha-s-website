<?php
require('../config/config.php');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = clean_input($_POST['username']);
    $password = md5(clean_input($_POST['password']));
    
    $sql = "SELECT * FROM users WHERE username='$username' AND password='$password'";
    $result = mysql_query($sql);
    
    if (mysql_num_rows($result) > 0) {
        $row = mysql_fetch_assoc($result);
        $_SESSION['user'] = $row['username'];
        $_SESSION['role'] = $row['role'];
        
        header('Location: ../admin/dashboard.php');
        exit();
    } else {
        $error = 'Invalid username or password!';
    }
}

if (isset($error)) {
    echo '<script>alert("' . $error . '"); window.location.href="../index.php";</script>';
}
?>