<?php
session_start();
require 'connexion.php';

if ($_SESSION['role'] !== 'admin') {
    header("Location: homepage.php?error=you are not admin");
    exit;
}

// Intercept query string parameter references safely
if (isset($_GET['id']) && !empty($_GET['id'])) {
    $product_id = $_GET['id'];

    try {
        $sql = "DELETE FROM products WHERE id = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$product_id]);

        header("Location:dashboard.php?msg=Product purged successfully!");
        exit;

    } catch (PDOException $e) {
        die("Database Constraint Error: Cannot drop product. " . $e->getMessage());
    }
} else {
    header("Location:dashboard.php");
    exit;
}
?>