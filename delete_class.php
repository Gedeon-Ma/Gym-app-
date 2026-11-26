<?php
session_start();

// SECURITY CHECK: Only Organisers (Trainers) can delete classes
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'organiser') {
    header("Location: ../index.php");
    exit();
}


if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: dashboard.php");
    exit();
}

require_once '../config/database.php';

$class_id = $_GET['id'];
$trainer_id = $_SESSION['user_id'];

try {
    // Prepare the DELETE SQL query
    // check the class id AND the trainer's id.
    // to prevents Trainer A from deleting Trainer B's classes.
    $stmt_delete = $pdo->prepare("DELETE FROM classes WHERE id = :id AND trainer_id = :trainer_id");
    

    $stmt_delete->bindParam(':id', $class_id);
    $stmt_delete->bindParam(':trainer_id', $trainer_id);

    //Execute the deletion
    if ($stmt_delete->execute()) {
        // Success -> move to dashboard.
        header("Location: dashboard.php");
        exit();
    }

} catch (PDOException $e) {
    die("Database Error - Could not cancel class: " . $e->getMessage());
}
?>