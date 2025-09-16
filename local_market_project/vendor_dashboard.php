<?php
session_start();
if(!isset($_SESSION['role']) || $_SESSION['role'] != 'vendor') {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Vendor Dashboard</title>
    <style>
        body 
      
        {
            font-family: Arial, sans-serif;
            background: linear-gradient(to right, #ff9a9e, #fad0c4);
            text-align: center;
            padding-top: 80px;
        }
        .box {
            background: white;
            padding: 40px;
            border-radius: 15px;
            display: inline-block;
            box-shadow: 0px 0px 15px rgba(0,0,0,0.3);
            width: 500px;
        }
        h1 {
            color: #ff6f61;
            margin-bottom: 20px;
        }
        .btn {
            display: block;
            margin: 15px auto;
            text-decoration: none;
            background: #ff6f61;
            color: white;
            padding: 12px 20px;
            border-radius: 8px;
            width: 250px;
            font-weight: bold;
        }
        .btn:hover {
            background: #ff3b2e;
        }
    </style>
</head>
<body>
    <div class="box">
        <h1>Welcome Vendor, <?php echo $_SESSION['name']; ?>!</h1>
        <p>Choose an action:</p>
        
        <a href="add_product.php" class="btn">Add Product</a>
        <a href="update_prices.php" class="btn">Update Prices</a>
        <a href="manage_stock.php" class="btn">Manage Stock</a>
        <a href="view_my_products.php" class="btn">View My Products</a>
        <a href="logout.php" class="btn">Logout</a>
    </div>
</body>
</html>
