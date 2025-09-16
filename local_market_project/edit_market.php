<?php
include 'db.php';

if(!isset($_GET['id'])) {
    header("Location: manage_markets.php");
    exit();
}

$id = intval($_GET['id']);
$message = "";

// Fetch existing market data
$result = $conn->query("SELECT * FROM markets WHERE id=$id");
if($result->num_rows == 0){
    header("Location: manage_markets.php");
    exit();
}
$market = $result->fetch_assoc();

// Handle form submission
if(isset($_POST['update_market'])){
    $name = $_POST['name'];
    $location = $_POST['location'];

    $stmt = $conn->prepare("UPDATE markets SET name=?, location=? WHERE id=?");
    $stmt->bind_param("ssi", $name, $location, $id);

    if($stmt->execute()){
        $message = "✅ Market updated successfully!";
    } else {
        $message = "❌ Error: " . $stmt->error;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Market</title>
    <style>
        body { font-family: Arial; background: #f1f2f6; padding: 50px; }
        .container { max-width: 500px; margin: auto; background: #fff; padding: 30px; border-radius: 10px; box-shadow: 0 0 15px rgba(0,0,0,0.1); }
        input { width: 100%; padding: 10px; margin: 10px 0; border-radius: 5px; border: 1px solid #ccc; }
        button { width: 100%; padding: 10px; background: #007bff; color: white; border: none; border-radius: 5px; cursor: pointer; }
        button:hover { background: #0056b3; }
        .msg { text-align: center; margin-bottom: 10px; color: green; }
        a { text-decoration: none; display: inline-block; margin-top: 10px; color: #007bff; }
    </style>
</head>
<body>
    <div class="container">
        <h2>Edit Market</h2>
        <?php if($message != "") echo "<p class='msg'>$message</p>"; ?>
        <form method="POST">
            <input type="text" name="name" value="<?php echo htmlspecialchars($market['name']); ?>" required>
            <input type="text" name="location" value="<?php echo htmlspecialchars($market['location']); ?>" required>
            <button type="submit" name="update_market">Update Market</button>
        </form>
        <a href="manage_markets.php">⬅ Back to Manage Markets</a>
    </div>
</body>
</html>
