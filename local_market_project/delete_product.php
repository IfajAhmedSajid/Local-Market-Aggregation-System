<?php
session_start();
include 'db.php';

// Only allow admin
if(!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit();
}

// Check if ID is provided
if(isset($_GET['id'])){
    $id = intval($_GET['id']);

    // Fetch product details (for showing name in confirmation)
    $stmt = $conn->prepare("SELECT name FROM products WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->bind_result($productName);
    $stmt->fetch();
    $stmt->close();

    // If delete confirmed
    if(isset($_POST['confirm_delete'])){
        $stmt = $conn->prepare("DELETE FROM products WHERE id=?");
        $stmt->bind_param("i", $id);
        if($stmt->execute()){
            $stmt->close();
            // Redirect back with a success message
            header("Location: manage_products.php?msg=deleted");
            exit();
        } else {
            $error = "Error deleting product: " . $stmt->error;
        }
    }
} else {
    header("Location: manage_products.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Delete Product</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f1f2f6;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        .container {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0px 0px 15px rgba(0,0,0,0.2);
            text-align: center;
        }
        button.confirm {
            padding: 10px 20px;
            margin: 10px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            background-color: #dc3545;
            color: white;
        }
        button.confirm:hover {
            background-color: #c82333;
        }
        a.cancel {
            display: inline-block;
            padding: 10px 20px;
            background-color: #3498db;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            margin: 10px;
        }
        a.cancel:hover {
            background-color: #2980b9;
        }
        .error { color: red; margin-top: 10px; }
    </style>
</head>
<body>
    <div class="container">
        <h2>Confirm Delete</h2>
        <p>Are you sure you want to delete the product: <strong><?php echo htmlspecialchars($productName); ?></strong>?</p>
        
        <form method="POST">
            <button type="submit" name="confirm_delete" class="confirm">Yes, Delete</button>
            <a href="manage_products.php" class="cancel">Cancel</a>
        </form>

        <?php if(isset($error)) echo "<p class='error'>$error</p>"; ?>
    </div>
</body>
</html>
