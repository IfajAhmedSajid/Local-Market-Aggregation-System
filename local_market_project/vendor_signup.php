<?php
session_start();
include 'db.php';

$success = "";
$error = "";

if(isset($_POST['signup'])){
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);
    $market_id = intval($_POST['market']);

    // Check if email already exists
    $stmt = $conn->prepare("SELECT * FROM vendors WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if($result->num_rows > 0){
        $error = "Email already registered!";
    } else {
        // Insert new vendor with pending status
        $stmt = $conn->prepare("INSERT INTO vendors (name, email, password, market_id, status) VALUES (?, ?, ?, ?, 'pending')");
        $stmt->bind_param("sssi", $name, $email, $password, $market_id);
        if($stmt->execute()){
            $success = "Sign-up successful! Wait for admin verification.";
        } else {
            $error = "Error occurred! Try again.";
        }
    }
}

// Fetch all markets for dropdown
$market_result = $conn->query("SELECT * FROM markets ORDER BY name ASC");
$markets = $market_result->fetch_all(MYSQLI_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Vendor Sign-Up</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f0f2f5; display: flex; justify-content: center; align-items: center; height: 100vh; }
        .signup-box { background: white; padding: 30px; border-radius: 10px; width: 400px; box-shadow: 0 0 15px rgba(0,0,0,0.2); }
        h2 { text-align: center; margin-bottom: 20px; color: #ff6f61; }
        input, select { width: 100%; padding: 10px; margin-bottom: 15px; border-radius: 5px; border: 1px solid #ccc; }
        input[type="submit"] { background: #ff6f61; color: white; border: none; cursor: pointer; }
        input[type="submit"]:hover { background: #ff4c3b; }
        .success { color: green; text-align: center; margin-bottom: 10px; }
        .error { color: red; text-align: center; margin-bottom: 10px; }
        a { text-decoration: none; color: #007bff; display: block; text-align: center; margin-top: 10px; }
        a:hover { color: #0056b3; }
    </style>
</head>
<body>
    <div class="signup-box">
        <h2>Vendor Sign-Up</h2>
        <?php if($success) echo "<p class='success'>$success</p>"; ?>
        <?php if($error) echo "<p class='error'>$error</p>"; ?>

        <form method="POST">
            <input type="text" name="name" placeholder="Full Name" required>
            <input type="email" name="email" placeholder="Email" required>
            <input type="password" name="password" placeholder="Password" required>
            <select name="market" required>
                <option value="">Select Market</option>
                <?php foreach($markets as $market): ?>
                    <option value="<?php echo $market['id']; ?>"><?php echo htmlspecialchars($market['name']); ?></option>
                <?php endforeach; ?>
            </select>
            <input type="submit" name="signup" value="Sign Up">
        </form>
        <a href="login.php">Back to Login</a>
    </div>
</body>
</html>
