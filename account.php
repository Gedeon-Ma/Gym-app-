<?php
session_start();

//Kick out anyone not logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

require_once 'config/database.php';

$user_id = $_SESSION['user_id'];
$success_message = "";
$error_message = "";

//Update Profile
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $new_name = trim($_POST['full_name']);
    $new_email = trim($_POST['email']);
    $new_pass = $_POST['new_password'];

    try {
        $sql = "UPDATE users SET full_name = :name, email = :email";
        $params = [':name' => $new_name, ':email' => $new_email, ':id' => $user_id];

        // Only add pass to the query if the user actually typed a new one
        if (!empty($new_pass)) {
            $hashed_pass = password_hash($new_pass, PASSWORD_DEFAULT);
            $sql .= ", password_hash = :pass";
            $params[':pass'] = $hashed_pass;
        }

        $sql .= " WHERE id = :id";
        $stmt = $pdo->prepare($sql);
        
        if ($stmt->execute($params)) {
            $_SESSION['full_name'] = $new_name;
            $success_message = "Profile updated successfully!";
        } else {
            $error_message = "The update query failed to execute.";
        }
    } catch (PDOException $e) {
        $error_message = "Database Error: " . $e->getMessage();
    }
}

//Ensures the form always shows the latest info
try {
    $stmt = $pdo->prepare("SELECT full_name, email, role FROM users WHERE id = :id");
    $stmt->execute([':id' => $user_id]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$user) {
        die("User record not found. Please log in again.");
    }
} catch (PDOException $e) {
    die("Fatal Error: Could not retrieve user data. " . $e->getMessage());
}

require_once 'components/header.php';
?>

<div class="hero-section" style="padding: 2.5rem 2rem; margin-bottom: 2rem; background: #1d3557; color: white; border-radius: 12px; text-align: center;">
    <h2>Account Settings</h2>
    <p>Manage your personal information and security.</p>
</div>

<div class="container" style="max-width: 600px;">
    
    <!-- ERROR & SUCCESS MESSAGES -->
    <?php if ($success_message): ?>
        <div style="background: #d4edda; color: #155724; padding: 15px; border-radius: 8px; margin-bottom: 20px; text-align: center; border: 1px solid #c3e6cb;">
            <?php echo $success_message; ?>
        </div>
    <?php endif; ?>

    <?php if ($error_message): ?>
        <div style="background: #f8d7da; color: #721c24; padding: 15px; border-radius: 8px; margin-bottom: 20px; text-align: center; border: 1px solid #f5c6cb;">
            <?php echo $error_message; ?>
        </div>
    <?php endif; ?>

    <form method="POST" action="account.php" style="background: var(--surface-color); padding: 30px; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.05);">
        
        <div style="margin-bottom: 15px;">
            <label style="display: block; font-weight: bold; margin-bottom: 5px;">Full Name</label>
            <input type="text" name="full_name" value="<?php echo htmlspecialchars($user['full_name']); ?>" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 6px;">
        </div>

        <div style="margin-bottom: 15px;">
            <label style="display: block; font-weight: bold; margin-bottom: 5px;">Email Address</label>
            <input type="email" name="email" value="<?php echo htmlspecialchars($user['email']); ?>" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 6px;">
        </div>

        <div style="margin-bottom: 25px;">
            <label style="display: block; font-weight: bold; margin-bottom: 5px;">New Password (Optional)</label>
            <input type="password" name="new_password" placeholder="Leave blank to keep current" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 6px;">
        </div>

        <button type="submit" class="btn" style="width: 100%; padding: 12px; background: #1d3557; color: white; border: none; border-radius: 6px; cursor: pointer;">
            Update Account
        </button>
        
        <div style="text-align: center; margin-top: 20px;">
            <a href="index.php" style="color: #457b9d; text-decoration: none; font-size: 0.9rem;">← Return to Home</a>
        </div>
    </form>
</div>

<?php require_once 'components/footer.php'; ?>