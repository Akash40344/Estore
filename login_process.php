<?php
session_start(); // Must be at the very top

$username = $_POST['username'] ?? '';
$password = $_POST['password'] ?? '';

if ($username === "admin" && $password === "123") {

    $_SESSION['user'] = 'admin';
    header("Location: dashboard.php");
    exit;

} elseif ($username === "customer" && $password === "123") {

    $_SESSION['user'] = 'customer';
    header("Location: dashboard.php");
    exit;

} else {

    echo "Invalid credentials. Please try again.";
}
?>
