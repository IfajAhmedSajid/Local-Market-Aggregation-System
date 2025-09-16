<?php
session_start();
if(!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(to right, #00c6ff, #0072ff);
            color: white;
            text-align: center;
            padding-top: 80px;
        }
        .box {
            background: rgba(255, 255, 255, 0.15);
            padding: 40px;
            border-radius: 15px;
            display: inline-block;
            box-shadow: 0px 0px 15px rgba(0,0,0,0.4);
            width: 500px;
        }
        h1 { margin-bottom: 20px; }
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
        <h1>Welcome Admin, <?php echo $_SESSION['name']; ?>!</h1>
        <p>Choose an action:</p>
        
        <a href="manage_markets.php" class="btn">Manage Markets</a>
        <a href="manage_products.php" class="btn">Manage Products</a>
        <a href="manage_vendors.php" class="btn">Manage Vendors</a>
        <a href="view_reports.php" class="btn">View Reports</a>
        <a href="logout.php" class="btn">Logout</a>
    </div>
</body>
</html>
