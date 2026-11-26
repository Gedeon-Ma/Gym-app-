<?php
//Include the shared header
require_once 'components/header.php';
?>

<div class="login-container">
    <h3>Become a Member</h3>
    
    <?php
    if (isset($_SESSION['error'])) {
        echo '<div style="color: red; margin-bottom: 15px; font-weight: bold;">' . $_SESSION['error'] . '</div>';
        unset($_SESSION['error']); //Clear the error after displaying it
    }
    ?>

    <form action="register_process.php" method="POST">
        <div>
            <label for="full_name">Full Name:</label>
            <input type="text" id="full_name" name="full_name" required>
        </div>

        <div>
            <label for="email">Email Address:</label>
            <input type="email" id="email" name="email" required>
        </div>

        <div>
            <label for="password">Password:</label>
            <input type="password" id="password" name="password" required minlength="6">
        </div>

        <div>
            <label for="confirm_password">Confirm Password:</label>
            <input type="password" id="confirm_password" name="confirm_password" required minlength="6">
        </div>

        <button type="submit" class="btn">Sign Up</button>
    </form>

    <div style="margin-top: 1rem; text-align: center;">
        <p>Already a member? <a href="index.php">Log in here</a>.</p>
    </div>
</div>

<?php
//Include the shared footer
require_once 'components/footer.php';
?>
