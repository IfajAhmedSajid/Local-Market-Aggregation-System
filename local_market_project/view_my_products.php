<?php
session_start();
include 'db.php';

// Only allow logged-in vendors
if(!isset($_SESSION['id']) || $_SESSION['role'] != 'vendor') {
    header("Location: login.php");
    exit();
}

$vendor_id = $_SESSION['id'];

// Handle Delete action
if(isset($_GET['delete'])) {
    $delete_id = intval($_GET['delete']);
    $stmt = $conn->prepare("DELETE FROM products WHERE id = ? AND vendor_id = ?");
    $stmt->bind_param("ii", $delete_id, $vendor_id);
    $stmt->execute();
    header("Location: manage_stock.php");
    exit();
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
            display: flex;
            justify-content: center;
            padding: 50px 0;
        }
        .product-box {
            background: white;
            padding: 30px 40px;
            border-radius: 12px;
            box-shadow: 0 0 20px rgba(0,0,0,0.2);
            width: 800px;
        }
        h2 {
            text-align: center;
            color: #ff6f61;
            margin-bottom: 25px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            padding: 10px;
            border-bottom: 1px solid #ccc;
            text-align: left;
        }
        th {
            background: #ff6f61;
            color: white;
        }
        a.button {
            padding: 6px 12px;
            background: #ff6f61;
            color: white;
            border-radius: 6px;
            text-decoration: none;
            font-size: 14px;
        }
        a.button:hover {
            background: #ff3b2e;
        }
    </style>
</head>
<body>
    <div class="product-box">
        <h2>Manage Stock</h2>
        <?php if(count($products) > 0): ?>
            <table>
                <tr>
                    <th>Name</th>
                    <th>Description</th>
                    <th>Price</th>
                    <th>Stock</th>
                    <th>Actions</th>
                </tr>
                <?php foreach($products as $product): ?>
                <tr>
                    <td><?php echo $product['name']; ?></td>
                    <td><?php echo $product['description']; ?></td>
                    <td><?php echo $product['price']; ?></td>
                    <td><?php echo $product['stock']; ?></td>
                    <td>
                        <a class="button" href="update_prices.php?id=<?php echo $product['id']; ?>">Edit</a>
<a class="button" href="delete_product1.php?id=<?php echo $product['id']; ?>">Delete</a>

                    </td>
                </tr>
                <?php endforeach; ?>
            </table>
        <?php else: ?>
            <p style="text-align:center;">You have not added any products yet.</p>
        <?php endif; ?>
        <br>
        <a href="vendor_dashboard.php">⬅ Back to Dashboard</a>
    </div>
</body>
</html>
