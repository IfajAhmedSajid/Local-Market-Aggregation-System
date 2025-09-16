<?php
session_start();
include 'db.php';

// Only vendors allowed
if(!isset($_SESSION['role']) || $_SESSION['role'] != 'vendor') {
    header("Location: login.php");
    exit();
}

$vendor_id = $_SESSION['id'];
$success = "";

// Update stock if form submitted
if(isset($_POST['update_stock'])) {
    $product_id = $_POST['product_id'];
    $new_stock = $_POST['new_stock'];

    $stmt = $conn->prepare("UPDATE products SET stock = ? WHERE id = ? AND vendor_id = ?");
    $stmt->bind_param("iii", $new_stock, $product_id, $vendor_id);
    $stmt->execute();

    $success = "Stock updated successfully!";
}

// Fetch vendor's products
$stmt = $conn->prepare("SELECT * FROM products WHERE vendor_id = ?");
$stmt->bind_param("i", $vendor_id);
$stmt->execute();
$result = $stmt->get_result();
$products = $result->fetch_all(MYSQLI_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Stock</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(to right, #ffecd2, #fcb69f);
            padding: 50px 0;
            display: flex;
            justify-content: center;
        }
        .stock-box {
            background: white;
            padding: 30px 40px;
            border-radius: 12px;
            box-shadow: 0 0 20px rgba(0,0,0,0.2);
            width: 700px;
        }
        h2 {
            text-align: center;
            color: #ff6f61;
            margin-bottom: 25px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
        }
        table, th, td {
            border: 1px solid #ccc;
        }
        th, td {
            padding: 12px;
            text-align: center;
        }
        input[type="number"] {
            width: 80px;
            padding: 5px;
            border-radius: 5px;
            border: 1px solid #ccc;
        }
        input[type="submit"] {
            background: #ff6f61;
            color: white;
            padding: 5px 10px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        input[type="submit"]:hover {
            background: #ff4c3b;
        }
        .success {
            color: green;
            text-align: center;
            margin-bottom: 15px;
        }
        a {
            text-decoration: none;
            color: #ff6f61;
            font-weight: bold;
        }
        a:hover {
            color: #ff4c3b;
        }
    </style>
</head>
<body>
    <div class="stock-box">
        <h2>Manage Stock</h2>
        <?php if($success) echo "<p class='success'>$success</p>"; ?>

        <table>
            <tr>
                <th>Product Name</th>
                <th>Description</th>
                <th>Price</th>
                <th>Stock</th>
                <th>Action</th>
            </tr>
            <?php foreach($products as $product): ?>
            <tr>
                <form method="POST">
                    <td><?php echo $product['name']; ?></td>
                    <td><?php echo $product['description']; ?></td>
                    <td><?php echo $product['price']; ?></td>
                    <td>
                        <input type="number" name="new_stock" value="<?php echo $product['stock']; ?>" min="0" required>
                        <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                    </td>
                    <td><input type="submit" name="update_stock" value="Update"></td>
                </form>
            </tr>
            <?php endforeach; ?>
        </table>

        <div style="text-align:center;">
            <a href="vendor_dashboard.php">⬅ Back to Dashboard</a>
        </div>
    </div>
</body>
</html>
