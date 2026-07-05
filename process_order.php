<?php 
    require 'connexion.php';
    session_start();
    if(!isset($_SESSION['id'])){
        header("Location:login/login.php");
        exit();
    }
    if(isset($_POST['full_name'])){
        
        $full_name = $_POST['full_name'] ?? "";
        $tel = $_POST['phone'] ?? "";
        $city = $_POST['city'] ?? "";
        $address = $_POST['address'] ?? "";
        $ids = array_keys($_SESSION['orders']);


        foreach($ids as $id){
            $requete1 = $pdo->prepare("select * from products where id = ?");
            $requete1->execute([$id]);
            $product = $requete1->fetch();
            $total = $_SESSION['orders'][$id] * $product['price'];
            $requete = $pdo->prepare("INSERT INTO orders 
            (user_id, product_id, quantity, total_amount, status, shipping_address, created_at, full_name, tel, city) 
            VALUES (?, ?, ?, ?, 'Pending', ?, NOW(), ?, ?, ?)");

            $requete->execute([
                $_SESSION['id'], 
                $id, 
                $_SESSION['orders'][$id], 
                $total, 
                $address, 
                $full_name, 
                $tel, 
                $city
            ]);
            $sum = 0;
            
        }
        $_SESSION['orders'] = [];
        unset($_SESSION['count']);
        header("Location:success.php");
    }
