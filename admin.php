<?php
include 'db.php';
session_start();

// Security Check
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit();
}

// --- DATA FETCHING ---
$photo_count = $conn->query("SELECT COUNT(*) as count FROM photos")->fetch_assoc()['count'];
$user_count = $conn->query("SELECT COUNT(*) as count FROM users WHERE role='customer'")->fetch_assoc()['count'];
$msg_count = $conn->query("SELECT COUNT(*) as count FROM contact_messages")->fetch_assoc()['count'];

$income_sql = "SELECT SUM(photos.price) as total FROM purchases JOIN photos ON purchases.photo_id = photos.id";
$total_income = $conn->query($income_sql)->fetch_assoc()['total'];
$total_income = $total_income ? $total_income : 0;

// Tab Logic
$tab = isset($_GET['tab']) ? $_GET['tab'] : 'dashboard'; 
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Panel - AR Photography</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        /* Sidebar Active State */
        .sidebar a.active-link { background: #da3e38; }

        /* Inbox Styles */
        .inbox-list { list-style: none; padding: 0; }
        .inbox-item { background: white; border-bottom: 1px solid #eee; padding: 15px; display: flex; justify-content: space-between; align-items: center; cursor: pointer; transition: 0.2s; }
        .inbox-item:hover { background: #f9f9f9; border-left: 4px solid #da3e38; }
        .inbox-sender { font-weight: bold; width: 200px; }
        .inbox-msg { color: #666; flex: 1; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .inbox-date { font-size: 12px; color: #999; width: 100px; text-align: right; }
        
        /* Message Read View */
        .msg-view { background: white; padding: 30px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .msg-header { border-bottom: 1px solid #eee; padding-bottom: 20px; margin-bottom: 20px; }
        .msg-meta { color: #777; font-size: 14px; margin-bottom: 5px; }
        .msg-body { line-height: 1.6; color: #333; min-height: 100px; }
        
        /* Buttons */
        .btn-back { background: #555; color: white; padding: 8px 15px; text-decoration: none; border-radius: 4px; font-size: 14px; }
        .btn-delete { background: #dc3545; color: white; padding: 6px 12px; text-decoration: none; border-radius: 4px; font-size: 13px; border:none; cursor:pointer;}
        .btn-add { background: #28a745; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px; font-weight: bold; display: inline-block; margin-bottom: 20px; }
        .btn-add:hover { background: #218838; }

        /* Photo Table Styling */
        .photo-thumb { width: 60px; height: 60px; object-fit: cover; border-radius: 4px; border: 1px solid #ddd; }
    </style>
</head>
<body>

<div class="admin-wrapper">
    <div class="sidebar">
        <h2 style="margin-bottom: 30px;">Admin Panel</h2>
        
        <a href="admin.php?tab=dashboard" class="<?php echo ($tab == 'dashboard') ? 'active-link' : ''; ?>">
            <i class="fas fa-tachometer-alt"></i> Dashboard
        </a>
        
        <a href="admin.php?tab=messages" class="<?php echo ($tab == 'messages' || $tab == 'read_msg') ? 'active-link' : ''; ?>">
            <i class="fas fa-envelope"></i> Customer Messages 
            <?php if($msg_count > 0) echo "<span style='background:white; color:#da3e38; padding:2px 6px; border-radius:10px; font-size:10px; margin-left:5px; font-weight:bold;'>$msg_count</span>"; ?>
        </a>

        <a href="admin.php?tab=photos" class="<?php echo ($tab == 'photos') ? 'active-link' : ''; ?>">
            <i class="fas fa-images"></i> Photo Library
        </a>

        <a href="upload.php"><i class="fas fa-upload"></i> Upload Photo</a>
        <a href="index.php"><i class="fas fa-home"></i> View Website</a>
        <a href="index.php?logout=true" style="color:#ff9999;"><i class="fas fa-sign-out-alt"></i> Logout</a>
    </div>

    <div class="admin-content">
        
        <?php if ($tab == 'dashboard'): ?>
            <h1>Dashboard Overview</h1>
            <div class="stats-grid">
                <div class="stat-card"><p>Total Photos</p><h3><?php echo $photo_count; ?></h3></div>
                <div class="stat-card"><p>Total Users</p><h3><?php echo $user_count; ?></h3></div>
                <div class="stat-card"><p>Revenue (Rs)</p><h3><?php echo number_format($total_income, 2); ?></h3></div>
            </div>

            <h3>Recent Sales</h3>
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Customer</th>
                        <th>Photo</th>
                        <th>Price</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $sales_sql = "SELECT purchases.purchase_date, users.username, photos.title, photos.price FROM purchases JOIN users ON purchases.user_id = users.id JOIN photos ON purchases.photo_id = photos.id ORDER BY purchases.purchase_date DESC ";
                    $sales = $conn->query($sales_sql);
                    if ($sales->num_rows > 0) {
                        while($row = $sales->fetch_assoc()) {
                            echo "<tr><td>" . date('Y-m-d', strtotime($row['purchase_date'])) . "</td><td>" . $row['username'] . "</td><td>" . $row['title'] . "</td><td>Rs. " . $row['price'] . "</td></tr>";
                        }
                    } else { echo "<tr><td colspan='4'>No sales yet.</td></tr>"; }
                    ?>
                </tbody>
            </table>

        <?php elseif ($tab == 'photos'): ?>
            <div style="display: flex; justify-content: space-between; align-items: center;">
                <h1>Photo Library</h1>
                <a href="upload.php" class="btn-add"><i class="fas fa-plus"></i> Add New Photo</a>
            </div>

            <div style="background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.1);">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th style="width: 80px;">Image</th>
                            <th>Title</th>
                            <th>Price</th>
                            <th>Uploaded Date</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        // මෙතන LIMIT නැති නිසා ඔක්කොම Photos පෙන්වනවා
                        $photos = $conn->query("SELECT * FROM photos ORDER BY id DESC");
                        
                        if ($photos->num_rows > 0) {
                            while($row = $photos->fetch_assoc()) {
                                echo "<tr>";
                                echo "<td><img src='uploads/" . $row['image_path'] . "' class='photo-thumb'></td>";
                                echo "<td><strong>" . $row['title'] . "</strong></td>";
                                echo "<td>Rs. " . number_format($row['price'], 2) . "</td>";
                                echo "<td>" . date('Y-m-d', strtotime($row['uploaded_at'])) . "</td>";
                                echo "<td><a href='delete_photo.php?id=" . $row['id'] . "' class='btn-delete' onclick='return confirm(\"Are you sure you want to delete this photo?\")'><i class='fas fa-trash'></i> Delete</a></td>";
                                echo "</tr>";
                            }
                        } else {
                            echo "<tr><td colspan='5' style='text-align:center; padding:20px;'>No photos found. Click 'Add New Photo' to start.</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>

        <?php elseif ($tab == 'messages'): ?>
            <h1>Customer Messages</h1>
            <div style="background: white; box-shadow: 0 2px 5px rgba(0,0,0,0.1); border-radius: 8px; overflow: hidden;">
                <ul class="inbox-list">
                    <?php
                    $msgs = $conn->query("SELECT * FROM contact_messages ORDER BY sent_at DESC");
                    if ($msgs->num_rows > 0) {
                        while($row = $msgs->fetch_assoc()) {
                            echo '<li class="inbox-item" onclick="window.location=\'admin.php?tab=read_msg&id='.$row['id'].'\'">';
                            echo '<div class="inbox-sender"><i class="fas fa-user-circle"></i> ' . $row['name'] . '</div>';
                            echo '<div class="inbox-msg">' . substr($row['message'], 0, 80) . '...</div>';
                            echo '<div class="inbox-date">' . date('M d', strtotime($row['sent_at'])) . '</div>';
                            echo '</li>';
                        }
                    } else { echo '<p style="padding:20px; text-align:center;">No messages found.</p>'; }
                    ?>
                </ul>
            </div>

        <?php elseif ($tab == 'read_msg' && isset($_GET['id'])): ?>
            <?php
                $msg_id = $_GET['id'];
                $msg_data = $conn->query("SELECT * FROM contact_messages WHERE id = $msg_id")->fetch_assoc();
            ?>
            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px;">
                <h1>Read Message</h1>
                <a href="admin.php?tab=messages" class="btn-back"><i class="fas fa-arrow-left"></i> Back to Inbox</a>
            </div>
            <?php if($msg_data): ?>
                <div class="msg-view">
                    <div class="msg-header">
                        <h2 style="margin:0 0 10px 0;"><?php echo $msg_data['name']; ?></h2>
                        <div class="msg-meta"><i class="fas fa-envelope"></i> <?php echo $msg_data['email']; ?></div>
                        <div class="msg-meta"><i class="far fa-clock"></i> <?php echo $msg_data['sent_at']; ?></div>
                    </div>
                    <div class="msg-body"><?php echo nl2br($msg_data['message']); ?></div>
                    <div style="margin-top: 30px; border-top: 1px solid #eee; padding-top: 20px; text-align: right;">
                        <a href="mailto:<?php echo $msg_data['email']; ?>" class="btn-back" style="background:#007bff; margin-right:10px;">Reply</a>
                        <a href="delete_message.php?id=<?php echo $msg_id; ?>" class="btn-delete" onclick="return confirm('Delete permanently?')">Delete</a>
                    </div>
                </div>
            <?php endif; ?>

        <?php endif; ?>

    </div>
</div>

</body>
</html>