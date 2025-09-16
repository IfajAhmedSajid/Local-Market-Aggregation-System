<?php
session_start();
include 'db.php';

// Only allow logged-in vendors
if(!isset($_SESSION['id']) || $_SESSION['role'] != 'vendor') {
    header("Location: login.php");
    exit();
}

$vendor_id = $_SESSION['id'];

// Check if ID is provided
if(isset($_GET['id'])){
    $id = intval($_GET['id']);

    // Fetch product details for confirmation
    $stmt = $conn->prepare("SELECT name FROM products WHERE id=? AND vendor_id=?");
    $stmt->bind_param("ii", $id, $vendor_id);
    $stmt->execute();
    $stmt->bind_result($productName);
    $stmt->fetch();
    $stmt->close();

    // If delete confirmed
    if(isset($_POST['confirm_delete'])){
        $stmt = $conn->prepare("DELETE FROM products WHERE id=? AND vendor_id=?");
        $stmt->bind_param("ii", $id, $vendor_id);
        if($stmt->execute()){
            $stmt->close();
            header("Location: view_my_products.php");
            exit();
        } else {
            $error = "Error deleting product: " . $stmt->error;
        }
    }
} else {
    header("Location: view_my_products.php");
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
        button {
            padding: 10px 20px;
            margin: 10px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        .confirm { background-color: #dc3545; color: white; }
        .cancel { background-color: #3498db; color: white; }
        .error { color: red; margin-top: 10px; }
    </style>
</head>
<body>
    <div class="container">
        <h2>Confirm Delete</h2>
        <p>Are you sure you want to delete the product: <strong><?php echo htmlspecialchars($productName); ?></strong>?</p>
        
        <form method="POST">
            <button type="submit" name="confirm_delete" class="confirm">Yes, Delete</button>
            <a href="view_my_products.php"><button type="button" class="cancel">Cancel</button></a>
        </form>

        <?php if(isset($error)) echo "<p class='error'>$error</p>"; ?>
    </div>
</body>
</html>
