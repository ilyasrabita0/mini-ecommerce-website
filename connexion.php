<?php
$host     = 'localhost';
$db_name  = 'ecommercedb'; 
$username = 'root';               
$password = 'root';              

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db_name",$username,$password);
    
} catch (PDOException $e) {
    echo "Database connection failed: " . $e->getMessage();
}
?>