<?php
session_start();
include 'db.php';

// Only allow logged-in vendors
if(!isset($_SESSION['id']) || $_SESSION['role'] != 'vendor') {
    header("Location: login.php");
    exit();
}

$vendor_id = $_SESSION['id'];
$success = "";

// Update price if form submitted
if(isset($_POST['update_price'])) {
    $product_id = $_POST['product_id'];
    $new_price = $_POST['new_price'];

    $stmt = $conn->prepare("UPDATE products SET price = ? WHERE id = ? AND vendor_id = ?");
    $stmt->bind_param("dii", $new_price, $product_id, $vendor_id);
    $stmt->execute();

    $success = "Price updated successfully!";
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
    <title>Update Prices</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(to right, #ffecd2, #fcb69f);
            display: flex;
            justify-content: center;
            padding: 50px 0;
        }
        .update-box {
            background: white;
            padding: 30px 40px;
            border-radius: 12px;
            box-shadow: 0 0 20px rgba(0,0,0,0.2);
            width: 500px;
            text-align: center;
        }
        h2 {
            text-align: center;
            color: #ff6f61;
            margin-bottom: 25px;
        }
        select, input[type="number"] {
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
            border-radius: 5px;
            border: 1px solid #ccc;
        }
        input[type="submit"] {
            background: #ff6f61;
            color: white;
            padding: 10px 15px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            width: 100%;
        }
        input[type="submit"]:hover {
            background: #ff4c3b;
        }
        .success {
            color: green;
            text-align: center;
            margin-bottom: 15px;
        }
        .back-btn {
            display: inline-block;
            margin-top: 20px;
            padding: 10px 15px;
            background: #ff6f61;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            font-weight: bold;
        }
        .back-btn:hover {
            background: #e65c50;
        }
    </style>
</head>
<body>
    <div class="update-box">
        <h2>Update Product Prices</h2>
        <?php if($success) echo "<p class='success'>$success</p>"; ?>
        <form method="POST">
            <label>Select Product:</label>
            <select name="product_id" required>
                <option value="">-- Choose a product --</option>
                <?php foreach($products as $product): ?>
                    <option value="<?php echo $product['id']; ?>">
                        <?php echo $product['name'] . " (Current: " . $product['price'] . ")"; ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <label>New Price:</label>
            <input type="number" step="0.01" name="new_price" placeholder="Enter new price" required>

            <input type="submit" name="update_price" value="Update Price">
        </form>

        <!-- Back to Dashboard Button -->
        <a href="vendor_dashboard.php" class="back-btn">⬅ Back to Dashboard</a>
    </div>
</body>
</html>
