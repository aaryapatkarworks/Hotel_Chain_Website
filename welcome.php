<?php
session_start();

// Check if user is logged in; if not, redirect to login page
if (!isset($_SESSION['success'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome</title>
</head>
<body>
    <h1><?php echo $_SESSION['success']; ?></h1>
    <p>Thank you for signing up!</p>
    <a href="logout.php">Logout</a> <!-- Link to logout -->
</body>
</html>