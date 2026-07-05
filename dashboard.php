<?php
    session_start();
    require 'connexion.php';
    
    if($_SESSION['role']!=='admin'){
        header("Location:homepage.php?error=you are not admin");
        exit();
    }
    $requete = $pdo->query("select * from products");
    $products = $requete->fetchAll();
    $requete2 = $pdo->query("select * from orders");
    $orders = $requete2->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Simple Admin Dashboard</title>
    <link rel="stylesheet" href="dashboard.css">
</head>
<body>

    <!-- 1. Dashboard Header -->
    <header>
        <h1>Admin Dashboard</h1>
        <p>Welcome, Admin</p>
    </header>
    <hr>

    <!-- 2. Navigation Top Buttons -->
    <nav>
        <a href="#orders-section"><button type="button">All Orders</button></a>
        <a href="add_product.php"><button type="button">+ Add New Product</button></a>
        <a href="#products-section"><button type="button">All Products</button></a>
        <a href="homepage.php"><button type="button">go to home page</button></a>
        <a href="logout.php" ><button type="button" class="logout">logout</button></a>
    </nav>
    <br>
    <section id="products-section">
        <h2>All Products</h2>
        <table border="1" cellpadding="10" cellspacing="0">
            <thead>
                <tr>
                    <th>Product Name</th>
                    <th>Price</th>
                    <th>Stock</th>
                    <th>image url</th>
                    <th>Actions</th> <!-- End of column for links -->
                    
                </tr>
            </thead>
            <tbody>
                    <?php
                    foreach($products as $product){
                    ?>
                        <tr>
                            <td><?=$product['title']?></td>
                            <td><?=$product['price']?></td>
                            <td><?=$product['stock_quantity']?></td>
                            <td><?=$product['image_url']?></td>
                            <td class="actions">
                                <a href="update.php?id=<?=$product['id']?>" class="btn-action btn-update">Update</a> 
                                <a href="delete.php?id=<?=$product['id']?>" onclick="return confirm('Are you sure?')" class="btn-action btn-delete">Delete</a>
                            </td>
                    
                        </tr>
                    <?php } ?>
            </tbody>
        </table>
    </section>

    <br><br>

    <!-- ================= ORDERS TABLE VIEW ================= -->
    <section id="orders-section">
        <h2>All Orders</h2>
        <table border="1" cellpadding="10" cellspacing="0">
            <thead>
                <tr>
                    <th>id</th>
                    <th>quantity</th>
                    <th>Total Amount</th>
                    <th>Status</th>
                    <th>Shipping Address</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php
                    foreach($orders as $order){
                    ?>
                        <tr>
                            <td><?=$order['id']?></td>
                            <td><?=$order['quantity']?></td>
                            <td><?=$order['total_amount']?></td>
                            <td><?=$order['status']?></td>
                            <td><?=$order['shipping_address']?></td>
                            <td>
                                <a href="details.php?id=<?=$product['id']?>" class="details-btn">details</a>
                            </td>
                        </tr>
                    <?php } ?>
            </tbody>
        </table>
    </section>
</body>
</html>