<?php
include 'db.php';
session_start();

// Log වෙලා නැත්නම් Login එකට යවන්න
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Purchases - AR Photography</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .page-header {
            background: #f4f4f4;
            padding: 40px 0;
            text-align: center;
            margin-bottom: 30px;
        }
        .page-header h2 { margin: 0; color: #333; }
        .purchase-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 20px;
            padding: 20px;
        }
        .empty-state {
            text-align: center;
            padding: 50px;
            color: #777;
        }
        .download-btn {
            display: block;
            background: #28a745;
            color: white;
            text-align: center;
            padding: 10px;
            text-decoration: none;
            border-radius: 5px;
            margin-top: 10px;
            font-weight: bold;
        }
        .download-btn:hover { background: #218838; }
    </style>
</head>
<body>

<?php 
// Active Tab එක පෙන්නන්න
$current_page = basename($_SERVER['PHP_SELF']); 
?>
<nav style="padding: 20px 40px; border-bottom: 1px solid #eee; display: flex; align-items: center; gap: 15px;">
    <a href="index.php">Home</a>
    <a href="about.php">About Us</a>
    <a href="contact.php">Contact</a>
    <a href="my_purchases.php" class="active" style="color:#da3e38; font-weight:bold; border-bottom:2px solid #da3e38;">My Purchases</a>
    
    <span style="margin-left:auto; font-weight:bold;">Hi, <?php echo $_SESSION['username']; ?></span>
    <a href="index.php?logout=true" style="color:red; border:1px solid red; padding:5px 10px; border-radius:5px;">Logout</a>
</nav>

<div class="page-header">
    <h2>My Purchased Photos</h2>
    <p>Download your high-resolution images here.</p>
</div>

<div class="container">
    <div class="purchase-grid">
        <?php
        // Log වුන User ගත්ත ෆොටෝස් විතරක් තෝරාගැනීම
        $sql = "SELECT photos.*, purchases.purchase_date 
                FROM photos 
                JOIN purchases ON photos.id = purchases.photo_id 
                WHERE purchases.user_id = '$user_id' 
                ORDER BY purchases.purchase_date DESC";
        
        $result = $conn->query($sql);

        if ($result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                echo '<div class="photo-card">';
                echo '<img src="uploads/' . $row["image_path"] . '" alt="' . $row["title"] . '" style="width:100%; border-radius:5px;">';
                echo '<div style="padding:10px;">';
                echo '<h3 style="margin:10px 0 5px 0; font-size:18px;">' . $row["title"] . '</h3>';
                echo '<p style="color:#777; font-size:12px;">Purchased on: ' . date('M d, Y', strtotime($row['purchase_date'])) . '</p>';
                
                // Download Button
                echo '<a href="uploads/' . $row["image_path"] . '" class="download-btn" download>';
                echo '<i class="fas fa-download"></i> Download Photo';
                echo '</a>';
                
                echo '</div>';
                echo '</div>';
            }
        } else {
            echo '<div class="empty-state" style="grid-column: 1/-1;">';
            echo '<i class="fas fa-shopping-basket" style="font-size:50px; margin-bottom:20px;"></i>';
            echo '<h3>You haven\'t purchased any photos yet.</h3>';
            echo '<a href="index.php#gallery" style="color:#da3e38;">Browse Gallery</a>';
            echo '</div>';
        }
        ?>
    </div>
</div>

</body>
</html>