<?php
    session_start();
    require 'connexion.php';

    // if ($_SESSION['role'] !== 'admin') {
    //     header("Location: homepage.php?error=you are not admin");
    //     exit;
    // }

    $catQuery = $pdo->query("SELECT * FROM categories");
    $categories = $catQuery->fetchAll();


    if (isset($_POST['valider'])) {
    
        $category_id    = !empty($_POST['category_id']) ? (int)$_POST['category_id'] : null;
        $title          = trim($_POST['title']);
        $description    = trim($_POST['description']);
        $price          = floatval($_POST['price']);
        $stock_quantity = (int)$_POST['stock_quantity'];
        $image_url      = trim($_POST['image_url']);

    if (!empty($title) or !empty($category_id) or !empty($description) or !empty($price) or !empty($stock_quantity) or !empty($image_url)) {
        
        try {
            $sql = "INSERT INTO products (category_id, title, description, price, stock_quantity, image_url, created_at) 
                    VALUES (?,?,?,?,?,?,NOW())";
            
            $stmt = $pdo->prepare($sql);
            
            $stmt->execute([$category_id,$title,$description,$price,$stock_quantity,$image_url]);

            header("Location:dashboard.php?msg=Product added successfully!");
            exit;

        } catch (PDOException $e) {
            die("Database Error while creating entry: " . $e->getMessage());
        }

    } else {
        header("Location:add_product.php?error=Missing required data fields");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add New Product</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="add_product.css">
</head>
<body>

    <div class="auth-card">
        <div class="form-container">
            <p class="subtitle">Management Panel</p>
            <h1 class="title">Add New Product</h1>
            
            <form action="<?= $_SERVER['PHP_SELF']?>" method="POST">
                
                <div class="input-group">
                    <input type="text" name="title" placeholder="Product Title" required>
                </div>

                <div class="input-group">
                    <select name="category_id" required >
                        <option value="" disabled selected>Select Category</option>
                        <?php foreach($categories as $category) { ?>
                            <option value="<?= $category['id'] ?>"><?= $category['name'] ?></option>
                        <?php } ?>
                    </select>
                </div>
                
                <div class="input-group">
                    <input type="number" step="0.1"  name="price" placeholder="Price (DH)" required>
                </div>

                <!-- 4. Match Field: stock_quantity -->
                <div class="input-group">
                    <input type="number" name="stock_quantity" placeholder="Stock Quantity" required>
                </div>

                <div class="input-group">
                    <input type="text" name="image_url" placeholder="Image URL (https://example.com/image.jpg)">
                </div>

                <div class="input-group">
                    <textarea name="description" placeholder="Product Description..." rows="4" style="width: 100%; padding: 14px 16px; border: 1px solid #d0d5dd; border-radius: 8px; font-size: 15px; color: #1d2939; font-family: 'Poppins', sans-serif; outline: none; resize: none;"></textarea>
                </div>
                
                <button type="submit" class="btn-primary" name="valider">Save Product</button>
            </form>
            
            <p class="switch-form-text">
                <a href="dashboard.php">&larr; Back to Dashboard</a>
            </p>
        </div>
    </div>

</body>
</html>