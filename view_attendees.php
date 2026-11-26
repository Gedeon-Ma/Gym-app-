<?php
session_start();

// SECURITY CHECK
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
    // Check class belongs to this trainer
    $stmt_class = $pdo->prepare("SELECT title, class_datetime FROM classes WHERE id = :id AND trainer_id = :trainer_id");
    $stmt_class->bindParam(':id', $class_id);
    $stmt_class->bindParam(':trainer_id', $trainer_id);
    $stmt_class->execute();
    
    $class_info = $stmt_class->fetch(PDO::FETCH_ASSOC);

    // If no class is found, kick them out
    if (!$class_info) {
        header("Location: dashboard.php");
        exit();
    }

    
    $stmt_attendees = $pdo->prepare("
        SELECT u.full_name, u.email 
        FROM bookings b 
        JOIN users u ON b.user_id = u.id 
        WHERE b.class_id = :class_id 
    ");
    $stmt_attendees->bindParam(':class_id', $class_id);
    $stmt_attendees->execute();
    
    $attendees = $stmt_attendees->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    die("Database Error: " . $e->getMessage());
}

require_once '../components/header.php';
?>

<div class="hero-section" style="padding: 2rem; margin-bottom: 2rem; background: linear-gradient(135deg, #457b9d 0%, #1d3557 100%); color: white;">
    <h2 style="margin-bottom: 5px;">Class Roster</h2>
    <p style="opacity: 0.9; margin: 0;">
        <strong><?php echo htmlspecialchars($class_info['title']); ?></strong> <br>
        <?php echo date("F j, Y - g:i A", strtotime($class_info['class_datetime'])); ?>
    </p>
</div>

<div class="container" style="max-width: 800px;">
    
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem;">
        <h3>Registered Attendees (<?php echo count($attendees); ?>/20)</h3>
        <a href="dashboard.php" class="btn" style="background-color: white; color: #457b9d; border: 2px solid #457b9d; padding: 6px 12px;">← Back to Dashboard</a>
    </div>

    <table style="width: 100%; border-collapse: collapse; background: var(--surface-color); box-shadow: 0 4px 10px rgba(0,0,0,0.05); border-radius: var(--border-radius); overflow: hidden;">
        <thead style="background-color: var(--nav-bg); color: white; text-align: left;">
            <tr>
                <th style="padding: 12px 15px;">#</th>
                <th style="padding: 12px 15px;">Member Name</th>
                <th style="padding: 12px 15px;">Email Address</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            $counter = 1;
            foreach ($attendees as $person): 
            ?>
            <tr style="border-bottom: 1px solid #eaeaea;">
                <td style="padding: 12px 15px; color: gray;"><?php echo $counter++; ?></td>
                <td style="padding: 12px 15px;"><strong><?php echo htmlspecialchars($person['full_name']); ?></strong></td>
                <td style="padding: 12px 15px;">
                    <a href="mailto:<?php echo htmlspecialchars($person['email']); ?>" style="color: #457b9d; text-decoration: none;">
                        <?php echo htmlspecialchars($person['email']); ?>
                    </a>
                </td>
            </tr>
            <?php endforeach; ?>
            
            <?php if (empty($attendees)): ?>
            <tr>
                <td colspan="3" style="padding: 40px 20px; text-align: center; color: gray;">
                    No members have booked this class yet.
                </td>
            </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php
require_once '../components/footer.php';
?>