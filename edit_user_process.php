<?php
session_start();

// SECURITY CHECK
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../index.php");
    exit();
}

// Check if the form was submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    require_once '../config/database.php';

    // Fetch updated data from the form
    $id = $_POST['id'];
    $full_name = trim($_POST['full_name']);
    $email = trim($_POST['email']);
    $role = $_POST['role'];

    try {
        //Prepare the UPDATE SQL query
        $stmt_update = $pdo->prepare("UPDATE users SET full_name = :name, email = :email, role = :role WHERE id = :id");
        
        //Bind parameters
        $stmt_update->bindParam(':name', $full_name);
        $stmt_update->bindParam(':email', $email);
        $stmt_update->bindParam(':role', $role);
        $stmt_update->bindParam(':id', $id);

        //Execute update
        if ($stmt_update->execute()) {
            // Moveto the dashboard upon success
            header("Location: dashboard.php");
            exit();
        }

    } catch (PDOException $e) {
        die("Database Error: " . $e->getMessage());
    }
} else {
    // Kicked back if accessed directly without POST
    header("Location: dashboard.php");
    exit();
}
?>