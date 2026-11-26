<?php
session_start();

// SECURITY CHECK: Only Organisers can edit classes
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'organiser') {
    header("Location: ../index.php");
    exit();
}

require_once '../config/database.php';

$error_message = "";
$trainer_id = $_SESSION['user_id'];


if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: dashboard.php");
    exit();
}

$class_id = $_GET['id'];


// Process the form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = trim($_POST['title']);
    $class_datetime = $_POST['class_datetime'];

    try {
        // UPDATE query
        $stmt_update = $pdo->prepare("UPDATE classes SET title = :title, class_datetime = :datetime WHERE id = :id AND trainer_id = :trainer_id");
        
        $stmt_update->bindParam(':title', $title);
        $stmt_update->bindParam(':datetime', $class_datetime);
        $stmt_update->bindParam(':id', $class_id);
        $stmt_update->bindParam(':trainer_id', $trainer_id);

        if ($stmt_update->execute()) {
            // Success -> back to the dashboard
            header("Location: dashboard.php");
            exit();
        }
    } catch (PDOException $e) {
        $error_message = "Database Error: " . $e->getMessage();
    }
}


// Fetch current data to pre-fill the form
try {
    $stmt_fetch = $pdo->prepare("SELECT * FROM classes WHERE id = :id AND trainer_id = :trainer_id");
    $stmt_fetch->bindParam(':id', $class_id);
    $stmt_fetch->bindParam(':trainer_id', $trainer_id);
    $stmt_fetch->execute();
    
    $current_class = $stmt_fetch->fetch(PDO::FETCH_ASSOC);

    // If the class doesn't exist, or doesn't belong to this trainer, kick them out
    if (!$current_class) {
        header("Location: dashboard.php");
        exit();
    }
} catch (PDOException $e) {
    die("Database Error: " . $e->getMessage());
}

//HTML part
require_once '../components/header.php';
?>

<div class="hero-section" style="padding: 2rem; margin-bottom: 2rem;">
    <h2>Edit Workout Session</h2>
    <p>Update the details for this class.</p>
</div>

<div class="login-container" style="max-width: 500px; margin: 0 auto; background: var(--surface-color); padding: 2rem; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
    
    <?php if (!empty($error_message)): ?>
        <div style='color: red; margin-bottom: 15px; text-align: center; font-weight: bold;'>
            <?php echo $error_message; ?>
        </div>
    <?php endif; ?>

    <form method="POST">
        <div style="margin-bottom: 15px;">
            <label for="title" style="display: block; margin-bottom: 5px; font-weight: bold;">Class Title:</label>
            <!-- Pre-fill the value with the current title -->
            <input type="text" id="title" name="title" value="<?php echo htmlspecialchars($current_class['title']); ?>" required style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px;">
        </div>

        <div style="margin-bottom: 20px;">
            <label for="class_datetime" style="display: block; margin-bottom: 5px; font-weight: bold;">Date & Time:</label>
            <!-- Pre-fill the datetime. -->
            <input type="datetime-local" id="class_datetime" name="class_datetime" value="<?php echo date('Y-m-d\TH:i', strtotime($current_class['class_datetime'])); ?>" required style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px;">
        </div>

        <button type="submit" class="btn" style="width: 100%; background-color: #457b9d;">Save Changes</button>
        
        <div style="text-align: center; margin-top: 15px;">
            <a href="dashboard.php" style="color: gray; text-decoration: none;">← Cancel</a>
        </div>
    </form>
</div>

<?php
require_once '../components/footer.php';
?>