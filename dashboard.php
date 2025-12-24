<?php
session_start();

// Logout logic FIRST
if (isset($_GET['logout'])) {
    session_unset();      // Remove all session variables
    session_destroy();    // Destroy the session
    header("Location: login.php");
    exit;
}

// Protect dashboard
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}
?>

<?php echo"Hello"; ?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
</head>
<body>

    <h2>Welcome to Dashboard</h2>

    <p>
        Logged in as: <strong><?php echo $_SESSION['user']; ?></strong>
    </p>

    <!-- Logout Link -->
    <a href="dashboard.php?logout=true">Logout</a>

</body>
</html>
