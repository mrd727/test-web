<?php
include 'db.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$message = "";
$error = "";
$photo_id = isset($_GET['id']) ? $_GET['id'] : 0;

$sql = "SELECT * FROM photos WHERE id = $photo_id";
$result = $conn->query($sql);
$photo = $result->fetch_assoc();

if (!$photo) { die("Photo not found!"); }

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Payment Logic
    $card_number = str_replace(' ', '', $_POST['card_number']);
    $cvv = $_POST['cvv'];

    if (strlen($card_number) == 16 && is_numeric($card_number) && !empty($cvv)) {
        $user_id = $_SESSION['user_id'];
        $insert = "INSERT INTO purchases (user_id, photo_id) VALUES ('$user_id', '$photo_id')";
        if ($conn->query($insert)) {
            echo "<script>alert('Payment Successful!'); window.location.href = 'index.php';</script>";
        } else {
            $error = "Database Error!";
        }
    } else {
        $error = "Invalid Card Details!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - AR Photography</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <style>
        /* CSS Styles කෙලින්ම මෙතන දානවා */
        * {
            box-sizing: border-box;
        }
        body {
            margin: 0;
            padding: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            height: 100vh;
            overflow: hidden; /* Scroll bar නැති කරන්න */
        }
        
        .checkout-body {
            display: flex;
            height: 100%;
            width: 100%;
        }

        /* --- වම් පැත්ත (Blue Area) --- */
        .product-summary {
            flex: 1; /* භාගයක් ගන්න */
            background: linear-gradient(135deg, #0f2027, #203a43, #2c5364);
            color: white;
            padding: 50px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center; /* Center content */
            text-align: left;
        }

        .product-image-large img {
            width: 100%;
            max-width: 400px; /* පින්තූරේ ඕනවට වඩා ලොකු වීම නවත්වන්න */
            border-radius: 15px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.5);
            margin-bottom: 30px;
            object-fit: cover;
        }

        .product-info {
            width: 100%;
            max-width: 400px;
        }

        .product-title {
            font-size: 32px;
            font-weight: 600;
            margin-bottom: 10px;
        }

        .product-desc {
            font-size: 16px;
            color: #b0c4de;
            margin-bottom: 30px;
        }

        .total-price {
            font-size: 40px;
            font-weight: bold;
            margin-bottom: 20px;
            color: #fff;
        }

        .back-link {
            color: #b0c4de;
            text-decoration: none;
            font-size: 14px;
            transition: 0.3s;
        }
        .back-link:hover {
            color: white;
            text-decoration: underline;
        }

        /* --- දකුණු පැත්ත (White Area) --- */
        .payment-details {
            flex: 1; /* භාගයක් ගන්න */
            background: white;
            padding: 50px 80px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            overflow-y: auto; /* පොඩි ස්ක්‍රීන් වල ස්ක්‍රෝල් වෙන්න */
        }

        .payment-container {
            max-width: 500px;
            margin: 0 auto;
            width: 100%;
        }

        .payment-title {
            font-size: 28px;
            font-weight: bold;
            margin-bottom: 30px;
            color: #333;
        }

        .card-icons {
            margin-bottom: 30px;
        }
        .card-icons i {
            font-size: 32px;
            margin-right: 15px;
            cursor: pointer;
        }

        .form-group {
            margin-bottom: 25px;
        }

        .form-group label {
            display: block;
            font-weight: 600;
            margin-bottom: 10px;
            color: #555;
            font-size: 14px;
        }

        .input-with-icon {
            position: relative;
        }

        .input-with-icon i {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #888;
        }

        .input-with-icon input {
            width: 100%;
            padding: 15px 15px 15px 45px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 16px;
            background: #f9f9f9;
            transition: 0.3s;
        }

        .input-with-icon input:focus {
            background: #fff;
            border-color: #da3e38;
            outline: none;
            box-shadow: 0 0 0 4px rgba(218, 62, 56, 0.1);
        }

        .row {
            display: flex;
            gap: 20px;
        }
        .col { flex: 1; }

        .btn-pay {
            width: 100%;
            padding: 16px;
            background: linear-gradient(to right, #da3e38, #ff5f5f);
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 18px;
            font-weight: bold;
            cursor: pointer;
            box-shadow: 0 10px 20px rgba(218, 62, 56, 0.3);
            transition: transform 0.2s;
            margin-top: 10px;
        }

        .btn-pay:hover {
            transform: translateY(-2px);
            box-shadow: 0 15px 25px rgba(218, 62, 56, 0.4);
        }

        .error-msg {
            background: #ffe6e6;
            color: #d8000c;
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 20px;
            text-align: center;
            font-size: 14px;
        }

        /* Mobile Responsive */
        @media (max-width: 900px) {
            body { overflow: auto; height: auto; }
            .checkout-body { flex-direction: column; }
            .product-summary, .payment-details { padding: 40px 20px; flex: none; }
            .product-image-large img { max-width: 100%; }
        }
    </style>
</head>
<body>

<div class="checkout-body">
    
    <div class="product-summary">
        <div class="product-image-large">
            <img src="uploads/<?php echo $photo['image_path']; ?>" alt="Product Image">
        </div>
        <div class="product-info">
            <div class="product-title"><?php echo $photo['title']; ?></div>
            <div class="product-desc">High-Resolution Digital Download License</div>
            <div class="total-price">Rs. <?php echo number_format($photo['price'], 2); ?></div>
            <a href="index.php" class="back-link"><i class="fas fa-arrow-left"></i> Cancel and return to shop</a>
        </div>
    </div>

    <div class="payment-details">
        <div class="payment-container">
            <div class="payment-title">Payment Details</div>
            
            <div class="card-icons">
                <i class="fab fa-cc-visa" style="color:#1a1f71;"></i>
                <i class="fab fa-cc-mastercard" style="color:#eb001b;"></i>
                <i class="fab fa-cc-amex" style="color:#006fcf;"></i>
                <i class="fab fa-cc-discover" style="color:#f6841c;"></i>
            </div>

            <?php if($error) echo "<div class='error-msg'><i class='fas fa-exclamation-circle'></i> $error</div>"; ?>

            <form method="post">
                <div class="form-group">
                    <label>Cardholder Name</label>
                    <div class="input-with-icon">
                        <i class="far fa-user"></i>
                        <input type="text" name="card_name" placeholder="Saman Kumara" required>
                    </div>
                </div>

                <div class="form-group">
                    <label>Card Number</label>
                    <div class="input-with-icon">
                        <i class="far fa-credit-card"></i>
                        <input type="text" name="card_number" placeholder="0000 0000 0000 0000" maxlength="19" required>
                    </div>
                </div>

                <div class="row">
                    <div class="col form-group">
                        <label>Expiry Date</label>
                        <div class="input-with-icon">
                            <i class="far fa-calendar-alt"></i>
                            <input type="text" name="exp_date" placeholder="MM/YY" required>
                        </div>
                    </div>
                    <div class="col form-group">
                        <label>CVV / CVC</label>
                        <div class="input-with-icon">
                            <i class="fas fa-lock"></i>
                            <input type="password" name="cvv" placeholder="123" maxlength="4" required>
                        </div>
                    </div>
                </div>

                <button type="submit" class="btn-pay">
                    Pay Rs. <?php echo number_format($photo['price'], 2); ?> Securely
                </button>
            </form>
        </div>
    </div>
</div>

</body>
</html>