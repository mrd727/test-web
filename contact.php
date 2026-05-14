<?php
include 'db.php';
session_start();
$current_page = basename($_SERVER['PHP_SELF']);

$msg_status = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $message = $_POST['message'];

    // Database එකට Save කිරීම
    $sql = "INSERT INTO contact_messages (name, email, message) VALUES ('$name', '$email', '$message')";
    
    if ($conn->query($sql) === TRUE) {
        $msg_status = "Thank you! Your message has been sent to Admin.";
    } else {
        $msg_status = "Error: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us - AR Photography</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <style>
        /* Contact Page Styles */
        .contact-section {
            padding: 60px 0;
            background: #f9f9f9;
        }

        .contact-container {
            display: flex;
            max-width: 1000px;
            margin: 0 auto;
            background: white;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            border-radius: 12px;
            overflow: hidden;
        }

        /* Left Side (Info) */
        .contact-info {
            flex: 1;
            background: linear-gradient(135deg, #da3e38, #b3241f); /* Red Theme */
            color: white;
            padding: 50px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .contact-info h2 { font-size: 32px; margin-bottom: 20px; }
        .contact-info p { color: #ffcccc; margin-bottom: 40px; }

        .info-item {
            display: flex;
            align-items: center;
            margin-bottom: 25px;
        }
        .info-item i {
            font-size: 24px;
            margin-right: 15px;
            background: rgba(255,255,255,0.2);
            padding: 10px;
            border-radius: 50%;
        }

        /* Right Side (Form) */
        .contact-form {
            flex: 1.5;
            padding: 50px;
        }

        .contact-form h2 { color: #333; margin-bottom: 30px; }

        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; margin-bottom: 8px; font-weight: 600; color: #555; }
        
        .form-control {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 15px;
            box-sizing: border-box;
        }
        .form-control:focus { border-color: #da3e38; outline: none; }

        textarea.form-control { resize: none; height: 120px; }

        .btn-send {
            background-color: #da3e38;
            color: white;
            padding: 12px 25px;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.3s;
        }
        .btn-send:hover { background-color: #b3241f; transform: translateY(-2px); }

        .success-msg {
            background: #d4edda; color: #155724; padding: 15px;
            border-radius: 5px; margin-bottom: 20px; text-align: center;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .contact-container { flex-direction: column; }
            .contact-info, .contact-form { padding: 30px; }
        }
    </style>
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

<section class="contact-section">
    <div class="contact-container">
        
        <div class="contact-info">
            <h2>Get in Touch</h2>
            <p>Have questions about downloading photos or custom orders? We're here to help!</p>
            
            <div class="info-item">
                <i class="fas fa-map-marker-alt"></i>
                <span>No. 123, Galle Road, Colombo 03, Sri Lanka</span>
            </div>
            <div class="info-item">
                <i class="fas fa-phone-alt"></i>
                <span>+94 77 123 4567</span>
            </div>
            <div class="info-item">
                <i class="fas fa-envelope"></i>
                <span>support@arphotography.lk</span>
            </div>
        </div>

        <div class="contact-form">
            <h2>Send us a Message</h2>
            
            <?php if($msg_status): ?>
                <div class="success-msg"><i class="fas fa-check-circle"></i> <?php echo $msg_status; ?></div>
            <?php endif; ?>

            <form method="post">
                <div class="form-group">
                    <label>Your Name</label>
                    <input type="text" name="name" class="form-control" placeholder="Saman Kumara" required>
                </div>

                <div class="form-group">
                    <label>Email Address</label>
                    <input type="email" name="email" class="form-control" placeholder="saman@example.com" required>
                </div>

                <div class="form-group">
                    <label>Message</label>
                    <textarea name="message" class="form-control" placeholder="How can we help you?" required></textarea>
                </div>

                <button type="submit" class="btn-send">Send Message</button>
            </form>
        </div>

    </div>
</section>

<footer> <p>&copy; 2025 AR Photography. All Rights Reserved.</p> </footer>

</body>
</html>