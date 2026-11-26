<?php
session_start();

//***** */
// SECURITY CHECK: Only Admins can delete users
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../index.php");
    exit();
}

//Check if an ID was actually passed in the URL to identify which user to delete
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: dashboard.php");
    exit();
}

require_once '../config/database.php';

$target_id = $_GET['id'];

//SAFETY CHECK: Prevent the Admin from self deletion
if ($target_id == $_SESSION['user_id']) {
    // If they click 'delete' on their own name, just send them back
    header("Location: dashboard.php");
    exit();
}

//***** */
try {
    //Prepare the exact DELETE SQL query
    $stmt_delete = $pdo->prepare("DELETE FROM users WHERE id = :id");
    
    //Bind the ID from the URL to the query
    $stmt_delete->bindParam(':id', $target_id);

    //Execute deletion
    if ($stmt_delete->execute()) {
        // Success,move back to the dashboard.

        header("Location: dashboard.php");
        exit();
    }

} catch (PDOException $e) {
    // If a user has already created classes (as a Trainer) or booked classes (as a Member),
    // They cant be deleted to protect database integrity
    die("Database Error - Could not delete user. (They likely have active classes or bookings tied to their account!): " . $e->getMessage());
}
?>