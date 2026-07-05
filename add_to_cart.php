<?php 
    session_start();
    require 'connexion.php';
    if(!isset($_SESSION['id'])){
        header("Location:login/login.php");
        exit();
    }
    

    if (isset($_GET['quantity']) and isset($_GET['id'])){
        $id = $_GET['id']; 
        $quantity = $_GET['quantity'];

        if(!isset($_SESSION['orders'])){
            $_SESSION['orders'] = [];
        }
        if(isset($_SESSION['orders'][$id])){
            $_SESSION['orders'][$id] += $quantity;
        }else{
            $_SESSION['orders'][$id] = $quantity;
        }
        if(!isset($_SESSION['count'])){
            $_SESSION['count'] = 1 ;
        }else{
            $_SESSION['count'] += 1;
        }
        header("Location:homepage.php");
    }