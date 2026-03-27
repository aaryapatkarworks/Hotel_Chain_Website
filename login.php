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
    $user = $_POST['username'];
    $pass = $_POST['password'];

    // Prepare and bind
    $stmt = $conn->prepare("SELECT password FROM users WHERE username = ?");
    $stmt->bind_param("s", $user);
    
    // Execute the statement
    $stmt->execute();
    
    // Store the result
    $stmt->store_result();
    
    // Check if the username exists
    if ($stmt->num_rows > 0) {
        // Bind result variable
        $stmt->bind_result($hashed_password);
        $stmt->fetch();

        // Verify the password (assuming it's hashed)
        if (password_verify($pass, $hashed_password)) {
            // Password is correct, start session or redirect user
            session_start();
            $_SESSION['username'] = $user; // Store username in session
            echo "Login successful! Welcome, " . htmlspecialchars($user) . ".";
            // Redirect to another page or index
            header("Location: index.html"); // Change to your desired page
            exit();
        } else {
            echo "Invalid password.";
        }
    } else {
        echo "No user found with that username.";
    }

    // Close statement and connection
    $stmt->close();
}

// Close connection
$conn->close();
?>