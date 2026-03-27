<?php
// Database connection parameters
$servername = "localhost"; // Change if your server is different
$username = "root"; // Your database username
$password = "root"; // Your database password
$dbname = "elite"; // Your database name

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if the form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $fullname = $_POST['fullname'];
    $email = $_POST['email'];
    $mobile = $_POST['mobile'];
    $newUsername = $_POST['newUsername'];
    $newPassword = $_POST['newPassword'];

    // Hash the password for security
    $hashed_password = password_hash($newPassword, PASSWORD_DEFAULT);

    // Prepare and bind
    $stmt = $conn->prepare("INSERT INTO users (fullname, email, mobile, username, password) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssss", $fullname, $email, $mobile, $newUsername, $hashed_password);

    // Execute the statement and check for success
    if ($stmt->execute()) {
        // Redirect to login page after successful signup
        header("Location: login.html");
        exit();
    } else {
        echo "Error: " . $stmt->error;
    }

    // Close statement
    $stmt->close();
}

// Close connection
$conn->close();
?>