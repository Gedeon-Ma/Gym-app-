<header>    
    <!-- Navigation Menu -->
    <!-- Added justify-content: center and flex-wrap so it looks good on small screens too -->
    <nav style="margin-top: 10px; display: flex; justify-content: center; align-items: center; flex-wrap: wrap;">
        
        <!-- 1. PUBLIC LINKS (Visible to everyone) -->
        <a href="/SWD/index.php" style="color: white; margin: 0 10px; text-decoration: none;">Home</a>
        <a href="/SWD/schedule.php" style="color: white; margin: 0 10px; text-decoration: none;">View Schedule</a>
        
        <!-- 2. CONDITIONAL LINKS -->
        <?php if(isset($_SESSION['user_id'])): ?>
            
            <!-- Role-Specific Dashboards -->
            <?php if($_SESSION['role'] === 'admin'): ?>
                <a href="/SWD/admin/dashboard.php" style="color: white; margin: 0 10px; text-decoration: none;">Admin Panel</a>
        
            <?php elseif($_SESSION['role'] === 'organiser'): ?>
                <a href="/SWD/organiser/dashboard.php" style="color: white; margin: 0 10px; text-decoration: none;">Trainer Panel</a>
        
            <?php elseif($_SESSION['role'] === 'attendee'): ?>
                <a href="/SWD/attendee/book.php" style="color: white; margin: 0 10px; text-decoration: none;">Book a Class</a>
            
            <?php endif; ?>
            
            <!-- Global Account Links -->
            <a href="/SWD/account.php" style="color: white; margin: 0 10px; text-decoration: none;">My Account</a>
            <a href="/SWD/logout.php" style="color: #ffb3b3; margin: 0 10px; text-decoration: none; font-weight: bold;">Logout</a>

        <?php else: ?>
            
            <!-- 3. GUEST LINKS (Only visible when NOT logged in) -->
            <!-- Removed the spacer span that was pushing these to the right -->
            <a href="/SWD/index.php" style="color: #a8dadc; margin: 0 10px; text-decoration: none; font-weight: bold;">Log In</a>
            <a href="/SWD/register.php" style="color: #1d3557; margin: 0 10px; text-decoration: none; font-weight: bold; background-color: white; padding: 6px 12px; border-radius: 6px;">Register</a>

        <?php endif; ?>
    </nav>
</header>