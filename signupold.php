<?php
session_start();
include 'config.php'; // Include the database configuration file

$error = '';

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $fullname = $_POST['fullname'];
    $email = $_POST['email'];
    $mobile = $_POST['mobile'];
    $username = $_POST['newUsername'];
    $password = $_POST['newPassword'];

    // Check if all fields are filled
    if (!empty($fullname) && !empty($email) && !empty($mobile) && !empty($username) && !empty($password)) {
        // Hash the password for security
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        // Prepare an SQL statement to prevent SQL injection
        $stmt = $conn->prepare("INSERT INTO users (fullname, email, mobile, username, password) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssss", $fullname, $email, $mobile, $username, $hashedPassword);

        if ($stmt->execute()) {
            $_SESSION['success'] = "Signup successful! Welcome, $fullname.";
            header("Location: welcome.php"); // Redirect to a welcome page
            exit();
        } else {
            $error = "Error: " . $stmt->error;
        }

        $stmt->close();
    } else {
        $error = "All fields are required.";
    }
}

$conn->close(); // Close the database connection
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hotel System Signup</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <section class="banner" style="background-image: url('http://localhost/wordpress/wp-content/uploads/2024/10/istockphoto-1333257950-612x612-1.jpg');">
        <h2>Welcome Back!</h2>
        <p>Discover our luxurious hotels and amazing offers</p>
        <p>ELITE Membership means membership to unlimited fun & adventures</p>

        <div class="form-container">
            <div class="signup-form">
                <h2>Sign Up for Hotel System</h2>

                <?php if ($error): ?>
                    <p style="color:red;"><?php echo $error; ?></p>
                <?php endif; ?>

                <form id="signupForm" method="POST" action="">
                    <div class="input-group">
                        <label for="fullname">Full Name:</label>
                        <input type="text" id="fullname" name="fullname" required>
                    </div>

                    <div class="input-group">
                        <label for="email">Email Address:</label>
                        <input type="email" id="email" name="email" required>
                    </div>

                    <div class="input-group">
                        <label for="mobile">Mobile Number:</label>
                        <input type="tel" id="mobile" name="mobile" pattern="[0-9]{10}" required>
                    </div>

                    <div class="input-group">
                        <label for="newUsername">Choose a Username:</label>
                        <input type="text" id="newUsername" name="newUsername" required>
                    </div>

                    <div class="input-group">
                        <label for="newPassword">Choose a Password:</label>
                        <input type="password" id="newPassword" name="newPassword" required>
                    </div>

                    <button type="submit">Sign Up</button>
                </form>

                <p class="login-link">Already have an account? <a href="login.php">Login here</a></p>
            </div>
        </div>        
    </section>

    <script src="script.js"></script>
</body>
</html>