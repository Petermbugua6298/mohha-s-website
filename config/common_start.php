<?php
// Common startup functions

// Sanitize input
function clean_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

// Validate email
function validate_email($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

// Generate unique baptism card number
function generate_card_number() {
    $prefix = 'BAP';
    $timestamp = time();
    $random = rand(10000, 99999);
    return $prefix . '-' . date('Y') . '-' . $random;
}

// Format date
function format_date($date) {
    return date('F d, Y', strtotime($date));
}

// Log activity
function log_activity($user, $action, $description) {
    global $conn;
    $date = date('Y-m-d H:i:s');
    $sql = "INSERT INTO activity_log (user, action, description, date) VALUES ('$user', '$action', '$description', '$date')";
    mysql_query($sql);
}
?>