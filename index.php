<?php
include 'db.php';
session_start();

// Logout
if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: login.php");
}

// Purchase Logic

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AR Photography - Stock Photos</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>

<header>
    <div style="display:flex; align-items:center;">
        <h1><i class="fas fa-camera-retro"></i> AR Photography</h1>
        
        <form action="" method="GET" class="search-form" style="margin-left: 20px; width: 400px;">
            <input type="text" name="search" placeholder="Search for images...">
            <button type="submit"><i class="fas fa-search"></i></button>
        </form>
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

<div class="hero-section">
    <div class="hero-overlay"></div>
    <div class="hero-content">
        <h1>Welcome To AR Photography</h1>
        <p>Your Creative Partner with the Right Vibe <i class="fas fa-thumbtack" style="color:red; transform: rotate(45deg);"></i></p>
        
        <p style="font-size: 16px; margin-bottom: 40px;">
            Discover Sri Lanka's largest collection of high-quality, royalty-free images for your creative projects.
        </p>

        <div class="hero-buttons">
            <a href="#gallery" class="btn-hero btn-primary">Shop Now</a>
            <a href="about.php" class="btn-hero btn-outline">Our Services</a>
        </div>
    </div>
</div>
<div class="container" id="gallery"> <h2>Latest Photos</h2>

<div class="container">
    <div class="gallery">
        <?php
        $search = isset($_GET['search']) ? $_GET['search'] : '';
        $sql = "SELECT * FROM photos WHERE title LIKE '%$search%' ORDER BY id DESC";
        $result = $conn->query($sql);

        if ($result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                $photo_id = $row['id'];
                $is_bought = false;

                if (isset($_SESSION['user_id'])) {
                    $user_id = $_SESSION['user_id'];
                    $check_purchase = "SELECT * FROM purchases WHERE user_id='$user_id' AND photo_id='$photo_id'";
                    if ($conn->query($check_purchase)->num_rows > 0) {
                        $is_bought = true;
                    }
                }

                // Start Photo Card
                echo '<div class="photo-card">';
                    echo '<img src="uploads/' . $row["image_path"] . '" alt="' . $row["title"] . '">';
                    
                    // Overlay eka (Mouse eka uda thibbam penna)
                    echo '<div class="overlay">';
                        echo '<div class="photo-info">';
                            echo '<h3>' . $row["title"] . '</h3>';
                            echo '<p>Rs. ' . $row["price"] . '</p>';
                        echo '</div>';

                        // Buttons inside Overlay
                        if ($is_bought) {
                            echo '<a href="uploads/' . $row["image_path"] . '" class="btn btn-download" download><i class="fas fa-download"></i></a>';
                        } else {
                            // කෙලින්ම checkout පිටුවට යවනවා ID එකත් එක්ක
                            echo '<a href="checkout.php?id=' . $photo_id . '" class="btn"><i class="fas fa-shopping-cart"></i> Buy Now</a>';
                        }
                    echo '</div>'; // End Overlay
                echo '</div>'; // End Photo Card
            }
        } else {
            echo "<p style='text-align:center; width:100%;'>No photos found.</p>";
        }
        ?>
    </div>
</div>

</body>
</html>