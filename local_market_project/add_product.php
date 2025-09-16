<?php
session_start();
include 'db.php';

// Only allow logged-in vendors
if(!isset($_SESSION['id']) || $_SESSION['role'] != 'vendor') {
    header("Location: login.php");
    exit();
}

$vendor_id = $_SESSION['id'];
$message = "";

// Add product if form submitted
if(isset($_POST['add_product'])) {
    $name = $_POST['name'];
    $description = $_POST['description'];
    $price = $_POST['price'];
    $stock = $_POST['stock'];

    $stmt = $conn->prepare("INSERT INTO products (vendor_id, name, description, price, stock) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("issdi", $vendor_id, $name, $description, $price, $stock);

    if($stmt->execute()) {
        $message = "✅ Product added successfully!";
    } else {
        $message = "❌ Error: " . $stmt->error;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Product</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(to right, #ffecd2, #fcb69f);
            display: flex;
            justify-content: center;
            padding: 50px 0;
        }
        .form-box {
            background: white;
            padding: 30px 40px;
            border-radius: 12px;
            box-shadow: 0 0 20px rgba(0,0,0,0.2);
            width: 500px;
        }
        h2 {
            text-align: center;
            color: #ff6f61;
            margin-bottom: 25px;
        }
        input, textarea {
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
            border-radius: 5px;
            border: 1px solid #ccc;
        }
        button {
            background: #ff6f61;
            color: white;
            padding: 10px 15px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            width: 100%;
        }
        button:hover {
            background: #ff4c3b;
        }
        .msg {
            text-align: center;
            margin-bottom: 15px;
            font-weight: bold;
            color: green;
        }
        .back-link {
            display: block;
            text-align: center;
            margin-top: 15px;
            text-decoration: none;
            color: #ff6f61;
            font-weight: bold;
        }
        .back-link:hover {
            color: #ff4c3b;
        }
    </style>
</head>
<body>
    <div class="form-box">
        <h2>Add Product</h2>
        <?php if($message != "") echo "<p class='msg'>$message</p>"; ?>
        <form method="POST" action="">
            <input type="text" name="name" placeholder="Product Name" required>
            <textarea name="description" placeholder="Description"></textarea>
            <input type="number" step="0.01" name="price" placeholder="Price" required>
            <input type="number" name="stock" placeholder="Stock" required>
            <button type="submit" name="add_product">Add Product</button>
        </form>
        <a href="vendor_dashboard.php" class="back-link">⬅ Back to Dashboard</a>
    </div>
</body>
</html>
