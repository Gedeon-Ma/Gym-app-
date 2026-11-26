<?php
// config/database.php

// 1. Database Credentials
$host = 'localhost'; // Usually 'localhost' for XAMPP/WAMP
$db_name = 'gym_booking_app'; // The exact name of the database we just created
$username = 'root'; // The default username for local servers
$password = ''; // The default password for local servers is usually blank

// 2. Try to connect to the database
try {
    // Create a new PDO instance
    $pdo = new PDO("mysql:host=$host;dbname=$db_name;charset=utf8mb4", $username, $password);
    
    // Set PDO error mode to exception so we can see any errors during development
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Set default fetch mode to associative array for easier data handling
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

    // Optional: Uncomment the line below just to test the connection once, then comment it out again
    // echo "Database connection successful!";

} catch(PDOException $e) {
    // If the connection fails, stop the script and show the error
    die("Database Connection Failed: " . $e->getMessage());
}
?>