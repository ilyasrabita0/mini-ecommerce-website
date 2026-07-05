<?php
    session_start();
    require 'connexion.php';
    require 'header.php';
    if(!isset($_SESSION['id'])){
        header("Location:login/login.php");
        exit();
    }
    if(isset($_GET['search'])){
        $search = "%".$_GET['search']."%";

        $requete = $pdo->prepare("select * from products where title like ? ");
        $requete->execute([$search]);
        $products = $requete->fetchAll();
    }
    else {
        if (isset($_GET['cat'])) {
            $category = $_GET['cat'];

            if($category == "men"){
            $requete = $pdo->query("select * from products where category_id = 1");
            $products = $requete->fetchAll();
            }else{
                $requete = $pdo->query("select * from products where category_id = 2");
                $products = $requete->fetchAll();
            }
        }else{
            $requete = $pdo->query("select * from products");
            $products = $requete->fetchAll();
        }
    }
    ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SleekShop - Storefront</title>
    <link rel="stylesheet" href="homepage.css">
</head>
<body>
    <?php 
        if(isset($category)){
            if($category =="men"){
                echo "<img src='images/menslider.webp' class='slider'>";
            }else{
                echo "<img src='images/sliderwomen.webp' class='slider'>";
            }
        }else{
            echo "<img src='images/slider.webp' class='slider'>";
        }
        ?>
    <h2 class="all">ALL PRODUCTS</h2>
    <div class="products">
        <?php 
        foreach($products as $product){
        ?>
        <div class="product">
            <img class="img" src="<?=$product['image_url']?>">
            <p class="title"><?=$product['title']?></p>
            <p class="price"><?=$product['price']?> DH</p>
            <a  href="product_page.php?id=<?=$product['id']?>" class="view">Shop Now</a>
        </div>
        <?php
        }
        ?>
    </div>
</body>
</html>