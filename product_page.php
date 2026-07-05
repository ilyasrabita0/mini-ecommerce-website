<?php
    session_start();
    require 'connexion.php';
    require 'header.php';
    if(!isset($_SESSION['id'])){
        header("Location:login/login.php");
        exit();
    }
    if(isset($_GET['id'])){
        $id = $_GET['id'];
        
        $requete = $pdo->prepare("select * from products where id = ?");
        $requete->execute([$id]);
        $product = $requete->fetch();
        
        $requete2 = $pdo->prepare("select * from categories where id = ?");
        $requete2->execute([$product['category_id']]);
        $category = $requete2->fetch();
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SleekShop - Storefront</title>
    <link rel="stylesheet" href="product.css">
</head>
<body>
    <?php if (isset($product) and isset($category)){ ?>
        <main class="product-container">
            
            <!-- Left Column: Product Image -->
            <div class="product-image-side">
                <img src="<?=$product['image_url']?>" alt="<?=$product['title']?>">
            </div>

            <!-- Right Column: Product Details -->
            <div class="product-details-side">
                <span class="category-tag"><?=$category['name']?></span>
                <h1 class="product-title"><?=$product['title']?></h1>
                <div class="prices">
                    <div class="product-price"><?=$product['price']?> DH</div>
                    <div class="old-price"><?=$product['old_price']?> DH</div>
                </div>
                
                <p class="product-description"><?=$product['description']?></p>
                <form action="add_to_cart.php" method="get">
                    <label class="quantity-label" for="quantity">
                        quantity
                    </label><br>
                    <select name="quantity" id="quantity">
                        <option value="nothing">Quantity</option>
                        <option value="1">1</option>
                        <option value="2">2</option>
                        <option value="3">3</option>
                        <option value="4">4</option>
                        <option value="5">5</option>
                    </select><br>
                    <input type="hidden" name="id" value="<?=$id?>">
                    <!-- Simple Add to Cart Placeholder to match the design -->
                    <button class="add-to-cart-btn"> Add to Cart</button>
                </form>
            </div>

        </main>
    <?php } ?>

</body>
</html>
