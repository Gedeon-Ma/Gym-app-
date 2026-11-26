<?php
session_start();
require_once 'config/database.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    //Grab and sanitize the input data
    $full_name = htmlspecialchars(trim($_POST['full_name'])); 
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    //SERVER-SIDE VALIDATION BLOCK
    
    //Check for empty fields
    if (empty($full_name) || empty($email) || empty($password)) {
        $_SESSION['error'] = "All fields are required.";
        header("Location: register.php");
        exit();
    }

    //Check for valid email format
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $_SESSION['error'] = "Please enter a valid email address format.";
        header("Location: register.php");
        exit();
    }

    //Enforce minimum password length on the server
    if (strlen($password) < 6) {
        $_SESSION['error'] = "Password must be at least 6 characters long.";
        header("Location: register.php");
        exit();
    }

    //Check if passwords match
    if ($password !== $confirm_password) {
        $_SESSION['error'] = "Passwords do not match.";
        header("Location: register.php");
        exit();
    }
   
    try {
        //Check if the email is already registered in the database
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = :email");
        $stmt->bindParam(':email', $email);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            $_SESSION['error'] = "An account with that email already exists.";
            header("Location: register.php");
            exit();
        }

        //Hash the password for security
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        //Insert the new user into the database
        $insert_stmt = $pdo->prepare("INSERT INTO users (full_name, email, password_hash, role) VALUES (:name, :email, :pass, 'attendee')");
        
        $insert_stmt->bindParam(':name', $full_name);
        $insert_stmt->bindParam(':email', $email);
        $insert_stmt->bindParam(':pass', $hashed_password);
        
        if ($insert_stmt->execute()) {
            //Send them to the login page
            $_SESSION['success'] = "Registration successful! Please log in.";
            header("Location: index.php");
            exit();
        } else {
            $_SESSION['error'] = "Something went wrong. Please try again.";
            header("Location: register.php");
            exit();
        }

    } catch(PDOException $e) {
        die("System Error: " . $e->getMessage());
    }

} else {
    //Kick out direct access
    header("Location: register.php");
    exit();
}
?>