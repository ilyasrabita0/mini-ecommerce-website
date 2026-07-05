<?php
    session_start();
    require 'connexion.php';
    require 'header.php';
    if(!isset($_SESSION['id'])){
        header("Location:login/login.php");
        exit();
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Confirmed - Thank You</title>
    <!-- Importing Outfit font for consistency -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="success.css">
</head>
<body>
    <div class="container">
        <main class="success-container">
            <div class="success-card">
                <!-- Elegant Checkmark Badge -->
                <div class="checkmark-badge">
                    <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" fill="currentColor" viewBox="0 0 16 16">
                        <path d="M12.736 3.97a.733.733 0 0 1 1.047 0c.286.289.29.756.01 1.05L7.88 12.01a.733.733 0 0 1-1.065.02L3.217 8.384a.757.757 0 0 1 0-1.06.733.733 0 0 1 1.047 0l3.052 3.093 5.4-6.425z"/>
                    </svg>
                </div>

                <h2>Thank you for your order!</h2>
                <p class="subtitle">Your order has been placed successfully and is currently being processed.</p>

                <!-- Order Information Info Box -->
                <div class="info-box">
                    <div class="info-row">
                        <span class="label">Payment Method:</span>
                        <span class="value">Cash on Delivery (COD)</span>
                    </div>
                    <div class="info-row">
                        <span class="label">Order Status:</span>
                        <span class="value status-pending">Pending Confirmation</span>
                    </div>
                </div>

                <p class="notice">Our team will call you shortly on your phone number to confirm your shipping details before delivery.</p>

                <!-- Back Button -->
                <a href="homepage.php" class="btn-home">Continue Shopping</a>
            </div>
        </main>
    </div>
</body>
</html>