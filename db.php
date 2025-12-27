<?php
$conn = new mysqli(
    "sqlXXX.infinityfree.com", // localhost for XAMPP
    "DB_USER",
    "DB_PASS",
    "DB_NAME"
);

if ($conn->connect_error) {
    die("Database Connection Failed");
}

$conn->set_charset("utf8mb4");
?>
