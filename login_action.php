<?php
require "../config/db.php";
session_start();

$mobile = $_POST['mobile'];
$password = $_POST['password'];

$stmt = $conn->prepare("SELECT id, password FROM users WHERE mobile=?");
$stmt->bind_param("s", $mobile);
$stmt->execute();
$result = $stmt->get_result();

if ($row = $result->fetch_assoc()) {
    if (password_verify($password, $row['password'])) {
        $_SESSION['user_id'] = $row['id'];
        header("Location: ../dashboard/index.php");
        exit;
    }
}
echo "Login Failed";
