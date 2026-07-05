<?php 
    require 'connexion.php';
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
    <title>SleekShop - Storefront</title>
    <link rel="stylesheet" href="header.css">
</head>
<body>

    <!-- Navigation Bar Header -->
    <header class="main-header">
        <div class="header-container">
            
                <!-- Brand Logo -->
                <div class="brand-logo">
                    <a href="homepage.php" id="logo">EVERLANE</a>
                </div>
                <form action="homepage.php" method="GET" class="search-form">
                    <input type="text" name="search" placeholder="Search for products..." value="<?= isset($_GET['search']) ? htmlspecialchars($_GET['search']) : '' ?>">
                    <button type="submit">Search</button>
                </form>

                <!-- Navigation Controls -->
                <nav class="nav-navigation">
                    <ul class="nav-list">
                        <li><a href="homepage.php">home page</a></li>
                        <li><a href="homepage.php?cat=men">Men</a></li>
                        <li><a href="homepage.php?cat=women">women</a></li>
                        <li id="basket"><a href="cart.php">Basket</a>
                        <?php if(isset($_SESSION['count'])){?>
                        <a class="test" href="cart.php"><div id="div"><?= $_SESSION['count'];  ?></div></a><?php }?>
                        </li>
                        <li><a href="logout.php" class="logout-button">Log Out</a></li>
                        <?php 
                        if($_SESSION['role']== "admin"){
                            echo "<li><a href='dashboard.php' class='dashboard'>dashboard</a></li>";
                        }
                        ?>
                    </ul>
                </nav>
        </div>
    </header>