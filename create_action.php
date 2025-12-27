<?php
require "../config/db.php";
require "../config/auth.php";

$name = $_POST['name'];
$mobile = $_POST['mobile'];
$pass = password_hash($_POST['password'], PASSWORD_DEFAULT);

$conn->begin_transaction();

// check balance
$u = $conn->query("SELECT balance FROM users WHERE id=".$_SESSION['user_id'])->fetch_assoc();
if ($u['balance'] < 200) {
    die("Insufficient balance");
}

// unique mobile
$chk = $conn->prepare("SELECT id FROM users WHERE mobile=?");
$chk->bind_param("s",$mobile);
$chk->execute();
if ($chk->get_result()->num_rows > 0) {
    die("Mobile already exists");
}

// deduct 200
$conn->query("UPDATE users SET balance = balance - 200 WHERE id=".$_SESSION['user_id']);

// create user
$stmt = $conn->prepare("INSERT INTO users (name,mobile,password,balance) VALUES (?,?,?,100)");
$stmt->bind_param("sss",$name,$mobile,$pass);
$stmt->execute();

// return 100
$conn->query("UPDATE users SET balance = balance + 100 WHERE id=".$_SESSION['user_id']);

$conn->commit();
echo "Account Created";
