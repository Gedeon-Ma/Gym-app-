<?php
session_start();

// SECURITY CHECK: Only Organisers can add classes
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'organiser') {
    header("Location: ../index.php");
    exit();
}

require_once '../config/database.php';

// Variables to hold messages so we can show them in the HTML later
$error_message = "";
$success_message = "";


// If the form was submitted, run this code:
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = trim($_POST['title']);
    $class_datetime = $_POST['class_datetime'];
    
    // fetch trainer_id from the logged-in user's session
    $trainer_id = $_SESSION['user_id']; 

    try {
        $stmt = $pdo->prepare("INSERT INTO classes (title, trainer_id, class_datetime) VALUES (:title, :trainer, :datetime)");
        $stmt->bindParam(':title', $title);
        $stmt->bindParam(':trainer', $trainer_id);
        $stmt->bindParam(':datetime', $class_datetime);

        if ($stmt->execute()) {            
            //user from accidentally creating the class twice if they refresh the page.
            //by moving back to dashboard
            header("Location: dashboard.php");
            exit();
        }
    } catch (PDOException $e) {
        // If the database crashes, save the error so the HTML can display it below
        $error_message = "Database Error: " . $e->getMessage();
    }
}


//HTML (The "Form" part)

require_once '../components/header.php';
?>

<div class="hero-section" style="padding: 2rem; margin-bottom: 2rem;">
    <h2>Schedule a New Class</h2>
    <p>Set up a new workout session for members to book.</p>
</div>

<div class="login-container" style="max-width: 500px; margin: 0 auto; background: var(--surface-color); padding: 2rem; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
    
    <?php if (!empty($error_message)): ?>
        <div style='color: red; margin-bottom: 15px; text-align: center; font-weight: bold;'>
            <?php echo $error_message; ?>
        </div>
    <?php endif; ?>

    <!-- Self submitting form -->
    <form method="POST">
        <div style="margin-bottom: 15px;">
            <label for="title" style="display: block; margin-bottom: 5px; font-weight: bold;">Class Title:</label>
            <input type="text" id="title" name="title" required placeholder="e.g. HIIT Morning Burn" style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px;">
        </div>

        <div style="margin-bottom: 20px;">
            <label for="class_datetime" style="display: block; margin-bottom: 5px; font-weight: bold;">Date & Time:</label>
            <input type="datetime-local" id="class_datetime" name="class_datetime" required style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px;">
        </div>

        <button type="submit" class="btn" style="width: 100%; background-color: #457b9d;">Create Class</button>
        
        <div style="text-align: center; margin-top: 15px;">
            <a href="dashboard.php" style="color: gray; text-decoration: none;">← Cancel</a>
        </div>
    </form>
</div>

<?php
require_once '../components/footer.php';
?>