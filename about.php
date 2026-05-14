<?php
include 'db.php';
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us - AR Photography</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>

<header>
    <div style="display:flex; align-items:center;">
        <h1><i class="fas fa-camera-retro"></i> AR Photography</h1>
    </div>
    <?php
// දැනට ඉන්න පිටුවේ නම ලබාගැනීම
$current_page = basename($_SERVER['PHP_SELF']);
?>

<nav style="display: flex; align-items: center; gap: 15px;">
    <a href="index.php" class="<?php echo ($current_page == 'index.php') ? 'active' : ''; ?>">Home</a>
    <a href="about.php" class="<?php echo ($current_page == 'about.php') ? 'active' : ''; ?>">About Us</a>
    <a href="contact.php" class="<?php echo ($current_page == 'contact.php') ? 'active' : ''; ?>">Contact</a>
    <a href="index.php#gallery">Shop Photos</a>
    
    <?php if (isset($_SESSION['user_id'])): ?>
        
        <span style="font-weight: bold; color: #333; margin-left: 10px;">
            Hi, <?php echo $_SESSION['username']; ?>
        </span>

        <a href="my_purchases.php" class="<?php echo ($current_page == 'my_purchases.php') ? 'active' : ''; ?>" style="color: #28a745; font-weight: bold;"><i class="fas fa-download"></i> My Purchases</a>

        <?php if ($_SESSION['role'] == 'admin'): ?>
            <a href="admin.php" style="color: #007bff; font-weight: bold;">Admin Panel</a>
        <?php endif; ?>

        <a href="index.php?logout=true" style="color: #da3e38; border: 1px solid #da3e38; padding: 5px 10px; border-radius: 5px;">Logout</a>

    <?php else: ?>
        <a href="login.php" 
           class="btn <?php echo ($current_page == 'login.php') ? 'active' : ''; ?>" 
           style="background-color: transparent; color: #da3e38; border: 1px solid #da3e38; padding: 5px 15px; border-radius: 5px;">
           Log In
        </a>

        <a href="register.php" 
           class="btn" 
           style="background-color: #da3e38; color: white; padding: 6px 15px; border-radius: 5px;">
           Sign Up
        </a>
    <?php endif; ?>
</nav>
</header>

<section class="about-section">
    <div class="about-container">
        
        <div class="about-img">
            <img src="https://images.unsplash.com/photo-1522071820081-009f0129c71c?ixlib=rb-1.2.1&auto=format&fit=crop&w=800&q=80" alt="Team Working">
        </div>

        <div class="about-content">
            <h2>Who We Are</h2>
            
            <p>
                Founded in 2025, <strong>AR Photography</strong> has grown to become a leading digital asset provider in Sri Lanka. Our mission is to make high-quality photography accessible and reliable for everyone.
            </p>
            <p>
                We specialize in capturing stunning landscapes, portraits, and commercial photography tailored for designers, marketers, and art lovers.
            </p>

            <div class="stats-row">
                <div class="stat-item">
                    <h3>500+</h3>
                    <span>Photos Sold</span>
                </div>
                <div class="stat-item">
                    <h3>100%</h3>
                    <span>Client Satisfaction</span>
                </div>
            </div>

        </div>
    </div>
</section>

<footer> <p>&copy; 2025 AR Photography. All Rights Reserved.</p> </footer>

</body>
</html>