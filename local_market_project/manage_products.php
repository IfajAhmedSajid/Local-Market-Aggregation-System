<?php
session_start();
include 'db.php';

// Only allow admins
if(!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit();
}

// Handle update
if(isset($_POST['update'])) {
    $edit_id = (int)$_POST['edit_id']; // get ID from hidden input
    $name = $conn->real_escape_string($_POST['name']);
    $description = $conn->real_escape_string($_POST['description']);
    $price = (float)$_POST['price'];
    $stock = (int)$_POST['stock'];

    $conn->query("UPDATE products SET name='$name', description='$description', price=$price, stock=$stock WHERE id=$edit_id");
    header("Location: manage_products.php");
    exit();
}

// Handle deletion is now via delete_product.php

// Default search
$search = "";
$where = "1"; // always true

if (isset($_GET['search']) && $_GET['search'] != "") {
    $search = $_GET['search'];
    $where .= " AND p.name LIKE '%" . $conn->real_escape_string($search) . "%'";
}

// Default sorting
$order = "p.id ASC"; // ID ascending by default

if (isset($_GET['sort'])) {
    switch ($_GET['sort']) {
        case "name_asc":
            $order = "p.name ASC";  // A-Z
            break;
        case "name_desc":
            $order = "p.name DESC"; // Z-A
            break;
        case "oldest":
            $order = "p.id ASC";    // oldest first
            break;
        case "newest":
            $order = "p.id DESC";   // newest first
            break;
        default:
            $order = "p.id ASC";
            break;
    }
}

// Check if editing a product
$edit_product = null;
if(isset($_GET['edit'])) {
    $edit_id = (int)$_GET['edit'];
    $edit_result = $conn->query("SELECT * FROM products WHERE id=$edit_id");
    $edit_product = $edit_result->fetch_assoc();
}

// Fetch all products
$query = "SELECT p.*, v.name AS vendor_name, m.name AS market_name 
          FROM products p
          JOIN vendors v ON p.vendor_id = v.id
          JOIN markets m ON v.market_id = m.id
          WHERE $where
          ORDER BY $order";
$result = $conn->query($query);
$products = $result->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Manage Products</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(to right, #ffecd2, #fcb69f);
            padding: 30px;
        }
        .container {
            background: white;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 0 15px rgba(0,0,0,0.2);
        }
        h2, h3 {
            text-align: center;
            color: #ff6f61;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 12px;
            text-align: center;
        }
        th {
            background: #ff6f61;
            color: white;
        }
        tr:nth-child(even) {
            background: #f9f9f9;
        }
        .filter {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
        }
        select, input[type="text"] {
            padding: 8px;
            border-radius: 5px;
            border: 1px solid #ccc;
        }
        input[type="submit"], input[type="button"] {
            padding: 8px 12px;
            background: #ff6f61;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        input[type="submit"]:hover, input[type="button"]:hover {
            background: #ff3b2e;
        }
        a.back-btn, a.action-btn {
            display: inline-block;
            margin-top: 5px;
            padding: 5px 10px;
            background: #ff6f61;
            color: white;
            text-decoration: none;
            border-radius: 5px;
        }
        a.back-btn:hover, a.action-btn:hover {
            background: #ff3b2e;
        }
        form.edit-form {
            margin: 20px 0;
            text-align: center;
        }
        form.edit-form input[type="text"],
        form.edit-form input[type="number"] {
            margin: 5px;
        }
    </style>
</head>
<body>
<div class="container">
    <h2>Manage Products</h2>

    <?php if(isset($edit_product) && $edit_product): ?>
        <h3>Edit Product: <?php echo htmlspecialchars($edit_product['name']); ?></h3>
        <form method="POST" class="edit-form">
            <input type="hidden" name="edit_id" value="<?php echo $edit_product['id']; ?>">
            Name: <input type="text" name="name" value="<?php echo htmlspecialchars($edit_product['name']); ?>" required>
            Description: <input type="text" name="description" value="<?php echo htmlspecialchars($edit_product['description']); ?>" required>
            Price: <input type="number" step="0.01" name="price" value="<?php echo $edit_product['price']; ?>" required>
            Stock: <input type="number" name="stock" value="<?php echo $edit_product['stock']; ?>" required>
            <input type="submit" name="update" value="Update">
        </form>
        <hr>
    <?php endif; ?>

    <div class="filter">
        <form method="GET" action="">
            <input type="text" name="search" placeholder="Search by product name" value="<?php echo htmlspecialchars($search); ?>">
            <input type="submit" value="Search">
        </form>

        <form method="GET" action="">
            <label>Sort by: </label>
            <select name="sort" onchange="this.form.submit()">
                <option value="newest" <?php if(($_GET['sort'] ?? '') == 'newest') echo 'selected'; ?>>Newest First</option>
                <option value="oldest" <?php if(($_GET['sort'] ?? '') == 'oldest') echo 'selected'; ?>>Oldest First</option>
                <option value="name_asc" <?php if(($_GET['sort'] ?? '') == 'name_asc') echo 'selected'; ?>>Alphabetical (A-Z)</option>
                <option value="name_desc" <?php if(($_GET['sort'] ?? '') == 'name_desc') echo 'selected'; ?>>Alphabetical (Z-A)</option>
            </select>
        </form>
    </div>

    <table>
        <tr>
            <th>ID</th>
            <th>Product</th>
            <th>Description</th>
            <th>Price</th>
            <th>Stock</th>
            <th>Vendor</th>
            <th>Market</th>
            <th>Edit</th>
            <th>Delete</th>
        </tr>
        <?php foreach($products as $product): ?>
            <tr>
                <td><?php echo $product['id']; ?></td>
                <td><?php echo $product['name']; ?></td>
                <td><?php echo $product['description']; ?></td>
                <td><?php echo $product['price']; ?></td>
                <td><?php echo $product['stock']; ?></td>
                <td><?php echo $product['vendor_name']; ?></td>
                <td><?php echo $product['market_name']; ?></td>
                <td><a class="action-btn" href="?edit=<?php echo $product['id']; ?>">Edit</a></td>
                <td><a class="action-btn" href="delete_product.php?id=<?php echo $product['id'];?>">Delete</a></td>
            </tr>
        <?php endforeach; ?>
    </table>

    <a href="admin_dashboard.php" class="back-btn">⬅ Back to Dashboard</a>
</div>
</body>
</html>
