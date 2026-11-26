<?php
session_start();

// (Security Check)
// If they are not  an ADMIN, kick them back to the login page
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    $_SESSION['error'] = "Access Denied.";
    header("Location: ../index.php");
    exit();
}

// Check if the form was actually submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    require_once '../config/database.php';

    // Fetch clean data from the form
    $full_name = trim($_POST['full_name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $role = $_POST['role'];

    //Hash the password for security
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    try {
        //Check if the email already exists in the database
        $stmt_check = $pdo->prepare("SELECT id FROM users WHERE email = :email");
        $stmt_check->bindParam(':email', $email);
        $stmt_check->execute();

        if ($stmt_check->rowCount() > 0) {
            // Email exist, kick them back to the form.
            $_SESSION['error'] = "An account with that email already exists!";
            header("Location: add_user.php");
            exit();
        }

        // Insert the NEW user into the database
        $stmt_insert = $pdo->prepare("INSERT INTO users (full_name, email, password_hash, role) VALUES (:name, :email, :pass, :role)");
        
        $stmt_insert->bindParam(':name', $full_name);
        $stmt_insert->bindParam(':email', $email);
        $stmt_insert->bindParam(':pass', $hashed_password);
        $stmt_insert->bindParam(':role', $role);

        if ($stmt_insert->execute()) {
            // Success, move back to the dashboard
            header("Location: dashboard.php");
            exit();
        }

    } catch (PDOException $e) {
        $_SESSION['error'] = "Database Error: " . $e->getMessage();
        header("Location: add_user.php");
        exit();
    }
} else {
    // If someone tries to visit this file directly without submitting the form
    header("Location: dashboard.php");
    exit();
}
?>