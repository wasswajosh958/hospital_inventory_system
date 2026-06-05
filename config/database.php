<?php
$host = 'localhost';
$username = 'root';
$password = '';
$database = 'hospital_inventory';

// Create connection
$conn = mysqli_connect($host, $username, $password, $database);

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Set timezone
date_default_timezone_set('Africa/Kampala');

// Start session for login
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Auto-repair database: check if barcode and location columns exist
$check_cols = mysqli_query($conn, "SHOW COLUMNS FROM items");
$columns = [];
while($col = mysqli_fetch_assoc($check_cols)) {
    $columns[] = $col['Field'];
}

if (!in_array('barcode', $columns)) {
    mysqli_query($conn, "ALTER TABLE items ADD COLUMN barcode VARCHAR(100) AFTER item_name");
}
if (!in_array('location', $columns)) {
    mysqli_query($conn, "ALTER TABLE items ADD COLUMN location VARCHAR(100) AFTER supplier");
}
?>
