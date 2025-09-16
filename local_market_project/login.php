<?php
session_start();
include 'db.php'; // your db.php file

if(isset($_POST['login'])) {
    $role = $_POST['role'] ?? '';
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    if($role == 'admin') {
        $stmt = $conn->prepare("SELECT * FROM admin WHERE username = ? AND password = ?");
        $stmt->bind_param("ss", $username, $password);
        $stmt->execute();
        $result = $stmt->get_result();
        if($result->num_rows == 1) {
            $admin = $result->fetch_assoc();
            $_SESSION['role'] = 'admin';
            $_SESSION['name'] = $admin['username'];
            $_SESSION['id'] = $admin['id'];
            header("Location: admin_dashboard.php");
            exit();
        } else {
            $error = "Invalid admin username or password!";
        }
    } elseif($role == 'vendor') {
        // Check vendor exists by email & password
        $stmt = $conn->prepare("SELECT * FROM vendors WHERE email = ? AND password = ?");
        $stmt->bind_param("ss", $username, $password);
        $stmt->execute();
        $result = $stmt->get_result();

        if($result->num_rows == 1) {
            $vendor = $result->fetch_assoc();
            if($vendor['verified'] == 1) {
                $_SESSION['role'] = 'vendor';
                $_SESSION['name'] = $vendor['name'];
                $_SESSION['id'] = $vendor['id'];
                header("Location: vendor_dashboard.php");
                exit();
            } else {
                $error = "Your account is not verified yet!";
            }
        } else {
            $error = "Invalid vendor email or password!";
        }
    }
}

// Guest login (no credentials needed)
if(isset($_POST['guest_login'])) {
    $_SESSION['role'] = 'guest';
    $_SESSION['name'] = 'Guest';
    header("Location: consumer_dashboard.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login - Local Market Aggregation System</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(to right, #ffecd2, #fcb69f);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        .login-box {
            background: white;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0px 0px 15px rgba(0,0,0,0.3);
            width: 350px;
        }
        h2 {
            text-align: center;
            margin-bottom: 30px;
            color: #ff6f61;
        }
        input[type="text"], input[type="password"], select {
            width: 100%;
            padding: 12px;
            margin-bottom: 20px;
            border-radius: 5px;
            border: 1px solid #ccc;
        }
        input[type="submit"] {
            width: 100%;
            background: #ff6f61;
            color: white;
            padding: 12px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            margin-bottom: 10px;
        }
        input[type="submit"]:hover {
            background: #ff4c3b;
        }
        .error { color: red; text-align: center; margin-bottom: 10px; }
        .guest-btn {
            background: #3498db;
        }
        .guest-btn:hover {
            background: #2980b9;
        }
    </style>
</head>
<body>
    <div class="login-box">
        <h2>Login</h2>
        <?php if(isset($error)) echo "<p class='error'>$error</p>"; ?>

        <!-- Admin/Vendor Login -->
        <form method="POST" action="">
            <input type="text" name="username" placeholder="Username or Email" required>
            <input type="password" name="password" placeholder="Password" required>
            <select name="role" required>
                <option value="">Select Role</option>
                <option value="admin">Admin</option>
                <option value="vendor">Vendor</option>
            </select>
            <input type="submit" name="login" value="Login">
        </form>

        <!-- Guest Login -->
        <form method="POST" action="">
            <input type="submit" name="guest_login" value="Login as Consumer" class="guest-btn">
        </form>
    </div>
</body>
</html>
