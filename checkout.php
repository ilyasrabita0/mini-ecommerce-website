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
    <title>Checkout - Complete Your Order</title>
    <!-- Importing Outfit font for that premium look -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="chekout.css">
</head>
<body>
    <div class="container">
        <main class="checkout-container">
            <!-- LEFT COLUMN: Shipping Form -->
            <section class="checkout-left">
                <h2>Shipping Information</h2>
                <p class="subtitle">Please provide your real information to confirm your order (Cash on Delivery).</p>
                
                <form action="process_order.php" method="POST" class="shipping-form">
                    <div class="form-group">
                        <label for="full_name">Full Name</label>
                        <input type="text" id="full_name" name="full_name" placeholder="e.g., Mohamed El Alami" required>
                    </div>

                    <div class="form-group">
                        <label for="phone">Phone Number</label>
                        <input type="tel" id="phone" name="phone" placeholder="e.g., 0612345678" required>
                    </div>

                    <div class="form-group">
                        <label for="city">City</label>
                        <select id="city" name="city" required>
                            <option value="" disabled selected>Select your city</option>
                            <option value="Casablanca">Casablanca</option>
                            <option value="Rabat">Rabat</option>
                            <option value="Marrakech">Marrakech</option>
                            <option value="Tangier">Tangier</option>
                            <option value="Agadir">Agadir</option>
                            <option value="Other">Other City</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="address">Shipping Address</label>
                        <textarea id="address" name="address" rows="4" placeholder="Neighborhood, Street, Apartment number..." required></textarea>
                    </div>

                    <button type="submit" name="place_order" class="btn-submit">Confirm Order</button>
                </form>
            </section>
        </main>
    <div>

</body>
</html>