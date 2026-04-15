<?php
// Database configuration
$servername = "localhost"; // Your MySQL server (usually localhost)
$username = "root"; // Your MySQL username
$password = "123456"; // Your MySQL password
$dbname = "ecommerce_system"; // The name of your database

// Create a connection to the MySQL database using PDO (PHP Data Objects)
try {
    // Create the PDO instance
    $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
    
    // Set the PDO error mode to exception for better error handling
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Uncomment the line below for debugging purposes
    // echo "Connected successfully";
} catch(PDOException $e) {
    // If there is an error, display a message
    echo "Connection failed: " . $e->getMessage();
}
?>
