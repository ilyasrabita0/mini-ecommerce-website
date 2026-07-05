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
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Mon Panier d'Achat</title>
    <link rel="stylesheet" href="cart.css">
</head>
<body>
    
    <main>
        <div class="left">
            <h1> your cart </h1>
        <?php 
            require 'connexion.php';
            $sum = 0;

            if(!empty($_SESSION['orders'])){
                $ids = array_keys($_SESSION['orders']);

                foreach($ids as $id){

                    $requete = $pdo->prepare("select * from products where id = ?");
                    $requete->execute([$id]);
                    $product = $requete->fetch();
            ?>
            <div class="product">
                <div class="img"><img src="<?=$product['image_url']?>" ></div>
                <p><?=$product['title']?></p>
                <p><?=$product['price']?></p>
                <p><?=$_SESSION['orders'][$id]?></p>
            </div>

            <?php
                $sum += $_SESSION['orders'][$id] * $product['price'];
                }
            }
            ?>
        </div>
        <div class="right">
            <p class="code">Promo code </p>
            <form action="promo.php">
                <div class="apply">
                    <input type="text" placeholder="type here..." name="promo" class="promo">
                    <button type="submit" id="btn-apply"> Apply </button>
                </div>
            </form>
            <hr>
            <div class="same">
                <p class="subtotal">subtotal</p>
                <p class="amount amount1">$<?= $sum ?></p>
            </div>
            <div class="same">
                <p class="discount">discount</p>
                <p class="amount amount1">-0.00$</p>
            </div>
            <div class="same">
                <p class="total">total</p>
                <p class="amount">$<?= $sum ?></p>
            </div><br>
            <a href="checkout.php" class="chekckout">continue to checkout</a>
        <div>
    </main>
</body>
</html>
    