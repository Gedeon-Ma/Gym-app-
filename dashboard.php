<?php
session_start();

// SECURITY CHECK
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'organiser') {
    $_SESSION['error'] = "Access Denied. Trainer access only.";
    header("Location: ../index.php");
    exit();
}

require_once '../config/database.php';

// Fetch classes and attendee counts
try {
    $trainer_id = $_SESSION['user_id'];
    //****   */
    $stmt = $pdo->prepare("
        SELECT c.id, c.title, c.class_datetime, 
               (SELECT COUNT(*) FROM bookings b WHERE b.class_id = c.id) as attendee_count
        FROM classes c 
        WHERE c.trainer_id = :trainer_id 
        ORDER BY c.class_datetime ASC
    ");
    $stmt->bindParam(':trainer_id', $trainer_id);
    $stmt->execute();
    $my_classes = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    die("Error loading your schedule: " . $e->getMessage());
}

require_once '../components/header.php';
?>

<!-- we changed the hero section  -->
<div class="hero-section" style="padding: 2.5rem 2rem; margin-bottom: 2rem; background: linear-gradient(135deg, #457b9d 0%, #1d3557 100%); color: white; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.1);">
    <h2 style="margin-bottom: 5px; font-size: 2rem;">Trainer Dashboard</h2>
    <p style="opacity: 0.9;">Welcome back, <?php echo htmlspecialchars($_SESSION['full_name']); ?>. Let's get to work.</p>
</div>

<div class="container" style="max-width: 1100px;">
    
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
        <div>
            <h3 style="margin: 0; color: #1d3557;">My Scheduled Workouts</h3>
            <p style="color: gray; margin: 5px 0 0 0; font-size: 0.95rem;">Manage your classes and monitor bookings.</p>
        </div>
        <a href="add_class.php" class="btn" style="background-color: #e63946; box-shadow: 0 4px 6px rgba(230, 57, 70, 0.3);">+ Schedule New Class</a>
    </div>

    
    <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(320px, 1fr)); gap: 25px; margin-top: 1.5rem;">
        
        <?php foreach ($my_classes as $class): ?>
        <!-- Individual Class Card -->
        <div style="background: var(--surface-color); border-radius: 12px; box-shadow: 0 8px 20px rgba(0,0,0,0.06); padding: 25px; border-top: 5px solid #457b9d; display: flex; flex-direction: column; transition: transform 0.2s ease;">
            
            <h4 style="margin: 0 0 15px 0; color: #1d3557; font-size: 1.3rem;">
                <?php echo htmlspecialchars($class['title']); ?>
            </h4>
            
            <p style="color: #6c757d; font-size: 0.95rem; margin-bottom: 20px; display: flex; align-items: center; background: #f8f9fa; padding: 10px; border-radius: 6px;">
                <span style="font-size: 1.2rem; margin-right: 10px;">🗓️</span> 
                <?php echo date("D, M j, Y <br> g:i A", strtotime($class['class_datetime'])); ?>
            </p>
            
            <!-- We made the attendee badge a clickable link -->
            <div style="margin-bottom: 25px;">
                <a href="view_attendees.php?id=<?php echo $class['id']; ?>" 
                   style="background-color: #f1faee; color: #1d3557; padding: 6px 15px; border-radius: 20px; font-weight: 700; font-size: 0.85rem; border: 1px solid #a8dadc; display: inline-flex; align-items: center; text-decoration: none; transition: background 0.2s;">
                    <span style="font-size: 1.1rem; margin-right: 5px;">👥</span> 
                    <?php echo $class['attendee_count']; ?> / 20 Registered
                    <span style="margin-left: 5px; font-size: 0.8rem; color: #457b9d;">(View)</span>
                </a>
            </div>
            
            <!-- Buttons pushed to the bottom of the card using flexbox -->
            <div style="margin-top: auto; display: flex; gap: 12px;">
                <a href="edit_class.php?id=<?php echo $class['id']; ?>" style="flex: 1; text-align: center; padding: 10px; background-color: white; color: #457b9d; text-decoration: none; border-radius: 6px; font-weight: bold; border: 2px solid #457b9d; transition: all 0.2s;">Edit</a>
                <a href="delete_class.php?id=<?php echo $class['id']; ?>" onclick="return confirm('Cancel this class? All member bookings will be lost!');" style="flex: 1; text-align: center; padding: 10px; background-color: #fff0f3; color: #e63946; text-decoration: none; border-radius: 6px; font-weight: bold; border: 2px solid #ffb3c1; transition: all 0.2s;">Cancel</a>
            </div>
        </div>
        <?php endforeach; ?>

    </div>

    <?php if (empty($my_classes)): ?>
    <div style="text-align: center; padding: 4rem 2rem; background: var(--surface-color); border-radius: 12px; margin-top: 1.5rem; border: 2px dashed #ccc;">
        <span style="font-size: 3rem; opacity: 0.5;">📋</span>
        <h3 style="color: #1d3557; margin-top: 15px;">Your schedule is empty</h3>
        <p style="color: gray;">You haven't scheduled any workouts yet.</p>
    </div>
    <?php endif; ?>

</div>

<?php
require_once '../components/footer.php';
?>