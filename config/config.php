<?php
// Database Configuration
$db_host = 'localhost';
$db_user = 'root';
$db_pass = '';
$db_name = 'baptism_db';

// Connection
$conn = mysql_connect($db_host, $db_user, $db_pass);
if (!$conn) {
    die('Could not connect to the database server.');
}

mysql_select_db($db_name, $conn) or die('Database not found.');

// Set charset
mysql_set_charset('utf8', $conn);

// Site Configuration
$site_name = 'Church Baptism Registration';
$site_email = 'baptism@church.org';
$site_phone = '+1-800-000-0000';

// Set timezone
date_default_timezone_set('UTC');

// Session
if (!isset($_SESSION)) {
    session_start();
}
?>