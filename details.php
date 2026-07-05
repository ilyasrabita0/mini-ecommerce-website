<?php
    require 'connexion.php';
    session_start();

    if($_SESSION['role'] !== "admin"){
        header("Location:login/login.php");
        exit();
    }
    if(isset($_GET['id'])){
        $id = $_GET['id'];

        $requete = $pdo->prepare("select * from orders where id = ?");
        $requete->execute([$id]);
        $order = $requete->fetch();
    }