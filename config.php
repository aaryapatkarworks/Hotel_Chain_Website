<?php
define('DBSERVER', 'localhost'); // Database server
define('DBUSERNAME', 'root');     // Database username (default for XAMPP)
define('DBPASSWORD', 'root');         // Database password (default is empty for XAMPP)
define('DBNAME', 'hotel_system'); // Database name

// Connect to MySQL database
$conn = mysqli_connect(DBSERVER, DBUSERNAME, DBPASSWORD, DBNAME);

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>