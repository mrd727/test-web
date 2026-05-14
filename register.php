<?php
include 'db.php';

$error = ""; // Error message පෙන්වීමට

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password']; // 1. Confirm Password එක ගන්නවා
    $role = 'customer';

    // 2. මුලින්ම බලනවා Password දෙක සමානද කියලා
    if ($password !== $confirm_password) {
        $error = "Passwords do not match! Please try again.";
    } else {
        // 3. සමානයි නම්, Username එක check කරනවා
        $check_sql = "SELECT * FROM users WHERE username = '$username'";
        $result = $conn->query($check_sql);

        if ($result->num_rows > 0) {
            $error = "Username already taken! Please choose another.";
        } else {
            // 4. ඔක්කොම හරි නම් Register කරනවා
            $sql = "INSERT INTO users (username, password, role) VALUES ('$username', '$password', '$role')";
            
            if ($conn->query($sql) === TRUE) {
                echo "<script>alert('Registration Successful! Please Login.'); window.location.href='login.php';</script>";
            } else {
                $error = "Error: " . $conn->error;
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - AR Photography</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <style>
        /* Styles (කලින් දුන්න ලස්සන Design එකමයි) */
        body {
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh; /* min-height දැම්මා form එක දිග වැඩි වුනොත් scroll වෙන්න */
            background-color: #f0f2f5;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 20px; /* Mobile වලදි වටේට ඉඩ තියන්න */
        }

        .register-container {
            background: white;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
            width: 100%;
            max-width: 350px;
            text-align: center;
        }

        .register-container h2 {
            margin-bottom: 20px;
            color: #333;
            font-size: 28px;
            margin-top: 0;
        }

        .form-group {
            margin-bottom: 20px;
            text-align: left;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #555;
            font-size: 14px;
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
            border-radius: 5px;
            box-sizing: border-box;
            font-size: 15px;
            transition: 0.3s;
        }

        .input-group input:focus {
            border-color: #da3e38;
            outline: none;
            box-shadow: 0 0 0 3px rgba(218, 62, 56, 0.1);
        }

        .btn-register {
            width: 100%;
            background-color: #da3e38;
            color: white;
            border: none;
            padding: 12px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            font-weight: bold;
            transition: 0.3s;
        }

        .btn-register:hover {
            background-color: #b3241f;
            transform: translateY(-2px);
        }

        .error-msg {
            background-color: #ffe6e6;
            color: #d8000c;
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 20px;
            font-size: 14px;
            text-align: left;
        }

        .login-link {
            margin-top: 20px;
            font-size: 14px;
            color: #666;
        }

        .login-link a {
            color: #da3e38;
            text-decoration: none;
            font-weight: bold;
        }

        .login-link a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

<div class="register-container">
    <h2>Create Account</h2>
    
    <?php if($error) echo "<div class='error-msg'><i class='fas fa-exclamation-circle'></i> $error</div>"; ?>

    <form method="post">
        <div class="form-group">
            <label>Username</label>
            <div class="input-group">
                <i class="fas fa-user"></i>
                <input type="text" name="username" placeholder="Choose a username" required>
            </div>
        </div>

        <div class="form-group">
            <label>Password</label>
            <div class="input-group">
                <i class="fas fa-lock"></i>
                <input type="password" name="password" placeholder="Create a password" required>
            </div>
        </div>

        <div class="form-group">
            <label>Confirm Password</label>
            <div class="input-group">
                <i class="fas fa-lock"></i>
                <input type="password" name="confirm_password" placeholder="Re-enter password" required>
            </div>
        </div>

        <button type="submit" class="btn-register">Sign Up</button>
        
        <div class="login-link">
            Already have an account? <a href="login.php">Login here</a>
        </div>
    </form>
</div>

</body>
</html>