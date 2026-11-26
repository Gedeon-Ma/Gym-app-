<?php
// FIX 1: Only start the session if one doesn't already exist
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Powerplex Management</title>
    
    <!-- FIX 2: Add /SWD/ to the front of the CSS path -->
    <!-- This forces the browser to always start from the localhost/SWD/ folder -->
    <link rel="stylesheet" href="/SWD/css/style.css">
</head>
<body>
    <header>
        <h1>PowerPlex Gym Booking System</h1>
        <?php include 'navbar.php'; // Load the navigation menu ?>
    </header>
    
    <div class="container">