<?php
include 'db.php';
session_start();

// Admin කෙනෙක්ද කියලා Check කරනවා (Security)
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit();
}

$message = "";
$msg_type = ""; // success or error

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = $_POST['title'];
    $price = $_POST['price'];
    
    // File Upload Logic
    $target_dir = "uploads/";
    $target_file = $target_dir . basename($_FILES["photo"]["name"]);
    $imageFileType = strtolower(pathinfo($target_file,PATHINFO_EXTENSION));
    
    // Check if image file is a actual image or fake image
    $check = getimagesize($_FILES["photo"]["tmp_name"]);
    
    if($check !== false) {
        if (move_uploaded_file($_FILES["photo"]["tmp_name"], $target_file)) {
            $filename = basename($_FILES["photo"]["name"]);
            $sql = "INSERT INTO photos (title, price, image_path) VALUES ('$title', '$price', '$filename')";
            
            if ($conn->query($sql) === TRUE) {
                $message = "Photo uploaded successfully!";
                $msg_type = "success";
            } else {
                $message = "Database Error: " . $conn->error;
                $msg_type = "error";
            }
        } else {
            $message = "Sorry, there was an error uploading your file.";
            $msg_type = "error";
        }
    } else {
        $message = "File is not an image.";
        $msg_type = "error";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upload Photo - Admin Panel</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f0f2f5;
            margin: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 20px;
        }

        .upload-container {
            background: white;
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
            width: 100%;
            max-width: 500px;
        }

        .header-section {
            text-align: center;
            margin-bottom: 30px;
        }

        .header-section h2 {
            margin: 0;
            color: #333;
            font-size: 28px;
        }

        .header-section p {
            color: #666;
            margin-top: 5px;
        }

        /* Form Styles */
        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #555;
        }

        .input-group {
            position: relative;
        }

        .input-group i {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #aaa;
        }

        .input-group input {
            width: 100%;
            padding: 12px 12px 12px 40px;
            border: 1px solid #ddd;
            border-radius: 6px;
            box-sizing: border-box;
            font-size: 15px;
            transition: 0.3s;
        }

        .input-group input:focus {
            border-color: #da3e38;
            outline: none;
            box-shadow: 0 0 0 3px rgba(218, 62, 56, 0.1);
        }

        /* File Upload Area */
        .file-upload-wrapper {
            border: 2px dashed #ddd;
            border-radius: 8px;
            padding: 20px;
            text-align: center;
            cursor: pointer;
            transition: 0.3s;
            position: relative;
        }

        .file-upload-wrapper:hover {
            border-color: #da3e38;
            background-color: #fffdfd;
        }

        .file-upload-wrapper input[type="file"] {
            position: absolute;
            width: 100%;
            height: 100%;
            top: 0;
            left: 0;
            opacity: 0;
            cursor: pointer;
        }

        .upload-icon {
            font-size: 40px;
            color: #da3e38;
            margin-bottom: 10px;
        }

        .upload-text {
            color: #666;
            font-size: 14px;
        }

        /* Image Preview */
        #img-preview {
            max-width: 100%;
            max-height: 200px;
            margin-top: 15px;
            border-radius: 8px;
            display: none; /* මුලින් පේන්න නැහැ */
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }

        /* Submit Button */
        .btn-upload {
            width: 100%;
            background-color: #da3e38;
            color: white;
            border: none;
            padding: 14px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 16px;
            font-weight: bold;
            margin-top: 10px;
            transition: 0.3s;
        }

        .btn-upload:hover {
            background-color: #b3241f;
            transform: translateY(-2px);
        }

        /* Alerts */
        .alert {
            padding: 12px;
            border-radius: 6px;
            margin-bottom: 20px;
            text-align: center;
            font-size: 14px;
        }
        .success { background-color: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .error { background-color: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }

        .back-link {
            display: block;
            text-align: center;
            margin-top: 20px;
            color: #666;
            text-decoration: none;
        }
        .back-link:hover { color: #333; }
    </style>
</head>
<body>

<div class="upload-container">
    <div class="header-section">
        <h2>Upload New Photo</h2>
        <p>Add fresh content to your gallery</p>
    </div>

    <?php if($message): ?>
        <div class="alert <?php echo $msg_type; ?>">
            <?php echo $message; ?>
        </div>
    <?php endif; ?>

    <form action="upload.php" method="post" enctype="multipart/form-data">
        
        <div class="form-group">
            <label>Photo Title</label>
            <div class="input-group">
                <i class="fas fa-heading"></i>
                <input type="text" name="title" placeholder="e.g. Sunset in Colombo" required>
            </div>
        </div>

        <div class="form-group">
            <label>Price (Rs)</label>
            <div class="input-group">
                <i class="fas fa-tag"></i>
                <input type="number" name="price" step="0.01" placeholder="e.g. 500.00" required>
            </div>
        </div>

        <div class="form-group">
            <label>Choose Image</label>
            <div class="file-upload-wrapper">
                <input type="file" name="photo" id="photo-input" accept="image/*" required onchange="previewImage(event)">
                <div class="upload-icon"><i class="fas fa-cloud-upload-alt"></i></div>
                <div class="upload-text">Drag & Drop or Click to Browse</div>
            </div>
            <img id="img-preview" src="#" alt="Image Preview">
        </div>

        <button type="submit" class="btn-upload"><i class="fas fa-upload"></i> Publish Photo</button>
        
        <a href="admin.php" class="back-link"><i class="fas fa-arrow-left"></i> Back to Dashboard</a>
    </form>
</div>

<script>
    function previewImage(event) {
        var reader = new FileReader();
        reader.onload = function(){
            var output = document.getElementById('img-preview');
            output.src = reader.result;
            output.style.display = 'block'; // පින්තූරේ තේරුවම විතරක් පෙන්නන්න
        }
        reader.readAsDataURL(event.target.files[0]);
    }
</script>

</body>
</html>