<?php

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Initialize variables
    $name = $phone = $email = $password = "";

    // Get & sanitize inputs
    $name     = trim($_POST['name']);
    $phone    = trim($_POST['phone']);
    $email    = trim($_POST['email']);
    $password = trim($_POST['password']);

    // Validation
    if (empty($name) || empty($phone) || empty($email) || empty($password)) {
        echo "All fields are required!";
        exit;
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "Invalid email format!";
        exit;
    }

    if (!preg_match("/^[0-9]{10}$/", $phone)) {
        echo "Phone number must be 10 digits!";
        exit;
    }

    if (strlen($password) < 6) {
        echo "Password must be at least 6 characters!";
        exit;
    }

    // Password hashing (important)
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Success message (for now)
    echo "Registration successful!";
}
?>
