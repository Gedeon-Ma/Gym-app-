<?php
//Include the shared header starts session and loads CSS
require_once 'components/header.php';

//Check if the user previously checked the Remember Me box
$saved_email = isset($_COOKIE['remembered_email']) ? $_COOKIE['remembered_email'] : ''; 
?>

<div class="hero-section" style="padding: 100px 20px; background: linear-gradient(rgba(0,0,0,0.65), rgba(0,0,0,0.65)), url('https://images.pexels.com/photos/1552242/pexels-photo-1552242.jpeg?auto=compress&cs=tinysrgb&w=1260&h=750&dpr=2') no-repeat center center/cover; color: white; text-align: center;">
    <h1 style="font-size: 3.5rem; text-transform: uppercase; font-weight: 800; letter-spacing: -1px;">PowerPlex Gym</h1>
    <p style="font-size: 1.25rem; max-width: 750px; margin: 20px auto; line-height: 1.6;">Where technical boxing meets elite conditioning. Join the community pushing the boundaries of performance.</p>
    <a href="register.php" style="display: inline-block; background: #e63946; color: white; padding: 15px 35px; border-radius: 5px; text-decoration: none; font-weight: bold; font-size: 1.1rem;">Start Training Today</a>
</div>

<div class="container" style="max-width: 1200px; margin: 40px auto; padding: 0 20px;">
    
    <div class="login-container" style="background: white; padding: 30px; border-radius: 12px; margin-top: -60px; position: relative; z-index: 5; box-shadow: 0 15px 35px rgba(0,0,0,0.1); border-top: 4px solid #1d3557;">
        <h3 style="text-align: center; margin-bottom: 20px; color: #1d3557;">Member Access</h3>
        
        <?php
        if (isset($_SESSION['success'])) {
            echo '<p style="color: #2a9d8f; text-align: center; font-weight: bold;">' . $_SESSION['success'] . '</p>';
            unset($_SESSION['success']);
        }
        if (isset($_SESSION['error'])) {
            echo '<p style="color: #e63946; text-align: center; font-weight: bold;">' . $_SESSION['error'] . '</p>';
            unset($_SESSION['error']);
        }  
        ?>   
        
        <form action="login_process.php" method="POST" style="display: flex; gap: 15px; justify-content: center; flex-wrap: wrap; align-items: center;">
            <input type="email" name="email" placeholder="Email Address" value="<?php echo htmlspecialchars($saved_email); ?>" required style="padding: 12px; border-radius: 5px; border: 1px solid #ddd; min-width: 250px;">
            <input type="password" name="password" placeholder="Password" required style="padding: 12px; border-radius: 5px; border: 1px solid #ddd; min-width: 250px;">
            
            <!--EXPLICIT COOKIE REQUIREMENT-->
            <div style="width: 100%; text-align: left; padding-left: 5px;">
                <label style="color: #666; font-size: 0.9rem; cursor: pointer;">
                    <input type="checkbox" name="remember_me" <?php if(!empty($saved_email)) echo 'checked'; ?>> 
                    Remember my email
                </label>
            </div>

            <button type="submit" style="background: #1d3557; color: white; border: none; padding: 12px 30px; border-radius: 5px; cursor: pointer; font-weight: bold; width: 100%;">Login</button>
        </form>
    </div>

    <div style="margin-top: 80px; text-align: center;">
        <h2 style="color: #1d3557; font-size: 2.2rem; margin-bottom: 10px;">Today's Featured Sessions</h2>
        <p style="color: #666; margin-bottom: 40px;">Expert-led classes for all skill levels.</p>
        
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 30px;">
            
            <div style="background: white; border-radius: 15px; overflow: hidden; box-shadow: 0 10px 20px rgba(0,0,0,0.05); text-align: left;">
                <img src="https://images.pexels.com/photos/4761779/pexels-photo-4761779.jpeg?auto=compress&cs=tinysrgb&w=600" alt="Boxing" style="width: 100%; height: 220px; object-fit: cover; background: #eee;">
                <div style="padding: 25px;">
                    <h4 style="margin: 0; font-size: 1.3rem;">🥊 Boxing Fundamentals</h4>
                    <p style="color: #e63946; font-weight: bold; margin: 10px 0;">Tonight @ 18:00</p>
                    <p style="color: #777; font-size: 0.9rem; line-height: 1.4;">Focus on footwork, heavy bag drills, and technical striking with Sarah.</p>
                </div>
            </div>
            
            <div style="background: white; border-radius: 15px; overflow: hidden; box-shadow: 0 10px 20px rgba(0,0,0,0.05); text-align: left;">
                <img src="https://images.pexels.com/photos/3757376/pexels-photo-3757376.jpeg?auto=compress&cs=tinysrgb&w=600" alt="Conditioning" style="width: 100%; height: 220px; object-fit: cover; background: #eee;">
                <div style="padding: 25px;">
                    <h4 style="margin: 0; font-size: 1.3rem;">🏃‍♂️ Hyrox Pro</h4>
                    <p style="color: #e63946; font-weight: bold; margin: 10px 0;">Tomorrow @ 19:30</p>
                    <p style="color: #777; font-size: 0.9rem; line-height: 1.4;">The ultimate functional fitness challenge. High intensity, high results.</p>
                </div>
            </div>

            <div style="background: white; border-radius: 15px; overflow: hidden; box-shadow: 0 10px 20px rgba(0,0,0,0.05); text-align: left;">
                <img src="https://images.pexels.com/photos/1552252/pexels-photo-1552252.jpeg?auto=compress&cs=tinysrgb&w=600" alt="Gym Floor" style="width: 100%; height: 220px; object-fit: cover; background: #eee;">
                <div style="padding: 25px;">
                    <h4 style="margin: 0; font-size: 1.3rem;">🏋️‍♀️ Elite Open Gym</h4>
                    <p style="color: #e63946; font-weight: bold; margin: 10px 0;">All Day Access</p>
                    <p style="color: #777; font-size: 0.9rem; line-height: 1.4;">Access our premium squat racks, free weights, and cardio zone at your own pace.</p>
                </div>
            </div>
        </div>
        
        <div style="margin-top: 50px;">
            <a href="schedule.php" style="color: #1d3557; font-weight: 800; text-decoration: none; font-size: 1.1rem; border-bottom: 3px solid #e63946; padding-bottom: 5px;">View Full Class Schedule &rarr;</a>
        </div>
    </div>
</div>

<?php require_once 'components/footer.php'; ?>