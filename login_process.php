<?php
//Start the session so we can store the user's login state
session_start();

//Bring in the database connection
require_once 'config/database.php';

//Check if the form was actually submitted via POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    //Grab the email and password from the form and trim any accidental whitespace
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);
    //SERVER-SIDE VALIDATION BLOCK  
    if (empty($email) || empty($password)) {
        $_SESSION['error'] = "Both email and password are required to log in.";
        header("Location: index.php");
        exit();
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $_SESSION['error'] = "Please enter a valid email address format.";
        header("Location: index.php");
        exit();
    }
    
    try {
        //Prepare a safe SQL query to find the user by their email
        $stmt = $pdo->prepare("SELECT id, full_name, password_hash, role FROM users WHERE email = :email");
        $stmt->bindParam(':email', $email);
        $stmt->execute();
        
        $user = $stmt->fetch();

        //Verify the user exists AND the password matches the hash
        if ($user && password_verify($password, $user['password_hash'])) {
            
            //**** */
            //Store their info in the server session (session_start() works with this block)
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['full_name'] = $user['full_name'];
            $_SESSION['role'] = $user['role'];
            
            //EXPLICIT COOKIE REQUIREMENT
            if (isset($_POST['remember_me'])) {
                // If checked, save the email.
                setcookie("remembered_email", $email, time() + (86400 * 30), "/");
            } else {
                //If NOT checked, destroy any old cookie by setting the timer to the past
                setcookie("remembered_email", "", time() - 3600, "/");
            }

            //Route them to the correct dashboard
            if ($user['role'] === 'admin') {
                header("Location: admin/dashboard.php");
            } elseif ($user['role'] === 'organiser') {
                header("Location: organiser/dashboard.php");
            } else {
                header("Location: attendee/book.php");
            }
            exit(); 
            
        } else {
            //Password or email was wrong.
            $_SESSION['error'] = "Invalid email or password.";
            header("Location: index.php");
            exit();
        }

    } catch(PDOException $e) {
        die("System Error: " . $e->getMessage());
    }
} else {
    //Kick them back to index if accessed directly
    header("Location: index.php");
    exit();
}
?>