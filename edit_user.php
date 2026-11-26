<?php
session_start();

// SECURITY CHECK
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    $_SESSION['error'] = "Access Denied.";
    header("Location: ../index.php");
    exit();
}

require_once '../config/database.php';

//Check if an ID was actually passed in the URL to identify which user to edit
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: dashboard.php");
    exit();
}

$target_id = $_GET['id'];

//Fetch the user's data
try {
    $stmt = $pdo->prepare("SELECT * FROM users WHERE id = :id");
    $stmt->bindParam(':id', $target_id);
    $stmt->execute();
    $target_user = $stmt->fetch(PDO::FETCH_ASSOC);

    // If the user doesn't exist
    if (!$target_user) {
        header("Location: dashboard.php");
        exit();
    }
} catch (PDOException $e) {
    die("Database Error: " . $e->getMessage());
}

require_once '../components/header.php';
?>

<div class="hero-section" style="padding: 2rem; margin-bottom: 2rem;">
    <h2>Edit User Account</h2>
    <p>Update details or change access levels.</p>
</div>

<div class="login-container" style="max-width: 500px; margin: 0 auto; background: var(--surface-color); padding: 2rem; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
    
    <form action="edit_user_process.php" method="POST">
        <!-- send ID to the processor -->
        <input type="hidden" name="id" value="<?php echo $target_user['id']; ?>">

        <div style="margin-bottom: 15px;">
            <label for="full_name" style="display: block; margin-bottom: 5px; font-weight: bold;">Full Name:</label>
            <!-- Sticky value of the target user name & email & role -->
            <input type="text" id="full_name" name="full_name" value="<?php echo htmlspecialchars($target_user['full_name']); ?>" required style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px;">
        </div>

        <div style="margin-bottom: 15px;">
            <label for="email" style="display: block; margin-bottom: 5px; font-weight: bold;">Email Address:</label>
            <!-- Sticky value of the target user email -->  
            <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($target_user['email']); ?>" required style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px;">
        </div>

        <div style="margin-bottom: 20px;">
            <label for="role" style="display: block; margin-bottom: 5px; font-weight: bold;">Account Role:</label>
            <select id="role" name="role" required style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px;">
                <!-- Sticky value of the target user role -->
                <option value="attendee" <?php if($target_user['role'] === 'attendee') echo 'selected'; ?>>Member (Attendee)</option>
                <option value="organiser" <?php if($target_user['role'] === 'organiser') echo 'selected'; ?>>Trainer (Organiser)</option>
                <option value="admin" <?php if($target_user['role'] === 'admin') echo 'selected'; ?>>Administrator</option>
            </select>
        </div>

        
        <button type="submit" class="btn" style="width: 100%; background-color: #457b9d;">Save Changes</button>
        
        <div style="text-align: center; margin-top: 15px;">
            <a href="dashboard.php" style="color: gray; text-decoration: none;">← Cancel and go back</a>
        </div>
    </form>
</div>

<?php
require_once '../components/footer.php';
?>