<?php
session_start();
require 'connexion.php';

// if ($_SESSION['role'] !== 'admin') {
//     header("Location: homepage.php?error=you are not admin");
//     exit;
// }

$catQuery = $pdo->query("SELECT * FROM categories");
$categories = $catQuery->fetchAll();

if (isset($_GET['id'])) {
    $product_id = (int)$_GET['id'];

    $selectSql = "SELECT * FROM products WHERE id = ?";
    $selectStmt = $pdo->prepare($selectSql);
    $selectStmt->execute([$product_id]);
    $product = $selectStmt->fetch();

    if (!$product) {
        die("Target record entry allocation not found within database.");
    }
}
else {
    header("Location:dashboard.php");
}


if (isset($_POST['modifier'])) {
    $category_id    = trim($_POST['category_id']);
    $title          = trim($_POST['title']);
    $description    = trim($_POST['description']);
    $price          = floatval($_POST['price']);
    $stock_quantity = (int)$_POST['stock_quantity'];
    $image_url      = trim($_POST['image_url']);

    if (!empty($title) or !empty($category_id) or !empty($description) or !empty($price) or !empty($stock_quantity) or !empty($image_url)) {
        try {
            $sql = "UPDATE products SET category_id = ?, title = ?, description = ?, price = ?, stock_quantity = ?, image_url = ? WHERE id = ?";
            
            $requete = $pdo->prepare($sql);
            $requete->execute([
                $category_id, 
                $title, 
                $description, 
                $price, 
                $stock_quantity, 
                $image_url, 
                $product_id
            ]);

            header("Location:dashboard.php?msg=Product configuration updated successfully!");
            exit;

        } catch (PDOException $e) {
            die("Database Error while adjusting properties: " . $e->getMessage());
        }
    } else {
        $error_msg = "Product Title field is required.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modify Product Properties</title>
    <!-- Google Fonts: Poppins -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="update.css">
</head>
<body>

    <div class="auth-card">
        <div class="form-container">
            <p class="subtitle">Management Panel</p>
            <h1 class="title">Update Product</h1>
            
            <?php if (isset($error_msg)): ?>
                <div class="error-banner"><?= $error_msg ?></div>
            <?php endif; ?>
            
            <form action="update.php?id=<?= $product_id ?>" method="POST">
                
                <!-- Product Title Row Configuration -->
                <div class="input-group">
                    <label class="input-label">Product Title</label>
                    <input type="text" name="title" value="<?= $product['title'] ?>" required>
                </div>

                <!-- Product Categorization Selection Menu -->
                <div class="input-group">
                    <label class="input-label">Product Category</label>
                    <select name="category_id" required>
                        <?php foreach($categories as $category) { 
                            $selected = ($category['id'] == $product['category_id']) ? 'selected' : '';
                        ?>
                            <option value="<?= $category['id'] ?>" <?= $selected ?>><?= $category['name']?></option>
                        <?php } ?>
                    </select>
                </div>
                
                <!-- Product Cost Metric -->
                <div class="input-group">
                    <label class="input-label">Unit Price (DH)</label>
                    <input type="number" step="0.01" name="price" value="<?= $product['price']?>" required>
                </div>

                <!-- Product Stock Level Quantity -->
                <div class="input-group">
                    <label class="input-label">Stock Volume Quantity</label>
                    <input type="number" name="stock_quantity" value="<?= $product['stock_quantity'] ?>" required>
                </div>

                <!-- Product Target Graphic URL asset -->
                <div class="input-group">
                    <label class="input-label">Resource Image Location Link (URL)</label>
                    <input type="text" name="image_url" value="<?= $product['image_url'] ?>">
                </div>

                <!-- Product Description Narrative block -->
                <div class="input-group">
                    <label class="input-label">Item Descriptions Context</label>
                    <textarea name="description" rows="4"><?= $product['description']?></textarea>
                </div>
                
                <button type="submit" class="btn-primary" name="modifier">Commit Modifications</button>
            </form>
            
            <p class="switch-form-text">
                <a href="dashboard.php">&larr; Back to Dashboard</a>
            </p>
        </div>
    </div>

</body>
</html>