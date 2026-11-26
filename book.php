<?php
session_start();

//SECURITY CHECK
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'attendee') {
    $_SESSION['error'] = "Access Denied. Member access only.";
    header("Location: ../index.php");
    exit();
}

require_once '../config/database.php';

$user_id = $_SESSION['user_id'];
$alert_message = "";

//Handle BOTH Booking and Canceling

if (isset($_GET['action']) && isset($_GET['id'])) {
    $target_id = $_GET['id'];
    $action = $_GET['action'];

    try {
        if ($action === 'book') {
            //Check if already booked first
            $stmt_check = $pdo->prepare("SELECT id FROM bookings WHERE user_id = :u AND class_id = :c");
            $stmt_check->execute(['u' => $user_id, 'c' => $target_id]);
            
            if ($stmt_check->rowCount() == 0) {
                $stmt = $pdo->prepare("INSERT INTO bookings (user_id, class_id) VALUES (:u, :c)");
                $stmt->execute(['u' => $user_id, 'c' => $target_id]);
                $alert_message = "<div style='background-color: #d4edda; color: #155724; padding: 15px; border-radius: 8px; margin-bottom: 20px; text-align: center; font-weight: bold;'>🎉 Spot Reserved!</div>";
            }
        } elseif ($action === 'cancel') {
            //Remove the booking
            $stmt = $pdo->prepare("DELETE FROM bookings WHERE user_id = :u AND class_id = :c");
            $stmt->execute(['u' => $user_id, 'c' => $target_id]);
            $alert_message = "<div style='background-color: #f8d7da; color: #721c24; padding: 15px; border-radius: 8px; margin-bottom: 20px; text-align: center; font-weight: bold;'>🚫 Booking Canceled.</div>";
        }
    } catch (PDOException $e) {
        $alert_message = "<div style='background-color: #fff3cd; color: #856404; padding: 15px; border-radius: 8px; margin-bottom: 20px; text-align: center;'>Error: " . $e->getMessage() . "</div>";
    }
}
//FETCH DATA
//**** */
try {
    $stmt = $pdo->prepare("
        SELECT c.id, c.title, c.class_datetime, u.full_name as trainer_name,
               (SELECT COUNT(*) FROM bookings b WHERE b.class_id = c.id) as attendee_count,
               (SELECT COUNT(*) FROM bookings b2 WHERE b2.class_id = c.id AND b2.user_id = :user_id) as is_booked
        FROM classes c 
        JOIN users u ON c.trainer_id = u.id 
        WHERE DATE(c.class_datetime) >= CURRENT_DATE 
        ORDER BY c.class_datetime ASC
    ");
    $stmt->execute(['user_id' => $user_id]);
    $available_classes = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Database Error: " . $e->getMessage());
}

require_once '../components/header.php';
?>

<div class="hero-section" style="padding: 2.5rem 2rem; margin-bottom: 2rem; background: linear-gradient(135deg, #1d3557 0%, #457b9d 100%); color: white; border-radius: 12px;">
    <h2 style="margin: 0;">Class Schedule</h2>
    <p style="opacity: 0.9;">Manage your workout reservations in one place.</p>
</div>

<div class="container" style="max-width: 1000px;">
    
    <?php echo $alert_message; ?>

    <div style="display: flex; flex-direction: column; gap: 20px;">
        
        <?php foreach ($available_classes as $class): ?>
        <div style="display: flex; flex-wrap: wrap; background: var(--surface-color); border-radius: 12px; box-shadow: 0 4px 12px rgba(0,0,0,0.05); overflow: hidden;">
            
            <!--Date Block-->
            <div style="background: <?php echo $class['is_booked'] ? '#e63946' : '#457b9d'; ?>; color: white; padding: 20px; min-width: 120px; text-align: center; display: flex; flex-direction: column; justify-content: center;">
                <span style="font-size: 0.9rem; font-weight: 600;"><?php echo date("M d", strtotime($class['class_datetime'])); ?></span>
                <span style="font-size: 1.5rem; font-weight: 800;"><?php echo date("g:i A", strtotime($class['class_datetime'])); ?></span>
            </div>

            <!--Detail-->
            <div style="padding: 20px; flex-grow: 1; display: flex; flex-direction: column; justify-content: center;">
                <h4 style="margin: 0 0 5px 0; color: #1d3557;"><?php echo htmlspecialchars($class['title']); ?></h4>
                <p style="margin: 0; color: #6c757d; font-size: 0.9rem;">Trainer: <strong><?php echo htmlspecialchars($class['trainer_name']); ?></strong></p>
                <div style="margin-top: 8px;">
                    <span style="font-size: 0.8rem; background: #f1faee; padding: 3px 8px; border-radius: 4px; color: #1d3557; border: 1px solid #a8dadc;">
                        <?php echo $class['attendee_count']; ?> / 20 Registered
                    </span>
                </div>
            </div>

            <!--Action-->
            <div style="padding: 20px; display: flex; align-items: center; min-width: 180px; background: #f8f9fa;">
                <?php if ($class['is_booked'] > 0): ?>
                    <!--CANCEL OPTION-->
                    <a href="book.php?action=cancel&id=<?php echo $class['id']; ?>" 
                       onclick="return confirm('Cancel this booking?');"
                       style="width: 100%; text-align: center; padding: 10px; background: #fff0f3; color: #e63946; text-decoration: none; border-radius: 6px; font-weight: bold; border: 1px solid #ffb3c1;">
                       Cancel My Spot
                    </a>
                <?php elseif ($class['attendee_count'] >= 20): ?>
                    <span style="width: 100%; text-align: center; color: #adb5bd; font-weight: bold;">Class Full</span>
                <?php else: ?>
                    <!--BOOK OPTION-->
                    <a href="book.php?action=book&id=<?php echo $class['id']; ?>" 
                       style="width: 100%; text-align: center; padding: 10px; background: #457b9d; color: white; text-decoration: none; border-radius: 6px; font-weight: bold;">
                       Book Spot
                    </a>
                <?php endif; ?>
            </div>

        </div>
        <?php endforeach; ?>

    </div>
</div>

<?php require_once '../components/footer.php'; ?>