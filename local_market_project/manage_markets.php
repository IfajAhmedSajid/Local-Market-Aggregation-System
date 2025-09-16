<?php
session_start();
include 'db.php';

// Only allow admin
if(!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit();
}

$message = "";

// Add Market
if(isset($_POST['add_market'])) {
    $name = $_POST['name'];
    $location = $_POST['location'];

    $stmt = $conn->prepare("INSERT INTO markets (name, location) VALUES (?, ?)");
    $stmt->bind_param("ss", $name, $location);

    if($stmt->execute()) {
        $message = "✅ Market added successfully!";
    } else {
        $message = "❌ Error: " . $stmt->error;
    }
}

// Fetch all markets
$result = $conn->query("SELECT * FROM markets");
$markets = $result->fetch_all(MYSQLI_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Markets</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(to right, #cfd9df, #e2ebf0);
            padding: 50px;
        }
        .container {
            max-width: 800px;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 0 20px rgba(0,0,0,0.1);
        }
        h2 {
            text-align: center;
            color: #007bff;
            margin-bottom: 25px;
        }
        input {
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
            border-radius: 6px;
            border: 1px solid #ccc;
        }
        button {
            width: 100%;
            padding: 10px;
            border: none;
            background: #007bff;
            color: white;
            border-radius: 6px;
            cursor: pointer;
        }
        button:hover {
            background: #0056b3;
        }
        .msg {
            text-align: center;
            margin-bottom: 15px;
            font-weight: bold;
            color: green;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 25px;
            border-radius: 8px;
            overflow: hidden;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 12px;
            text-align: center;
        }
        th {
            background: #007bff;
            color: white;
        }
        tr:nth-child(even) { background-color: #f9f9f9; }
        tr:hover { background-color: #dfe6e9; }
        a.button {
            padding: 6px 12px;
            border-radius: 5px;
            color: white;
            text-decoration: none;
            margin: 0 2px;
            font-weight: 500;
        }
        a.button.edit { background-color: #20bf6b; }
        a.button.delete { background-color: #eb3b5a; }
        a.button:hover { opacity: 0.85; }
        .back-btn {
            display: block;
            width: 200px;
            margin: 30px auto 0 auto;
            text-align: center;
            padding: 10px 15px;
            background: #6c5ce7;
            color: white;
            text-decoration: none;
            border-radius: 6px;
            font-weight: bold;
        }
        .back-btn:hover { background: #341f97; }
    </style>
</head>
<body>
    <div class="container">
        <h2>Manage Markets</h2>
        <?php if($message != "") echo "<p class='msg'>$message</p>"; ?>

        <!-- Add Market Form -->
        <form method="POST">
            <input type="text" name="name" placeholder="Market Name" required>
            <input type="text" name="location" placeholder="Location" required>
            <button type="submit" name="add_market">Add Market</button>
        </form>

        <!-- Markets Table -->
<table>
    <tr>
        <th>Name</th>
        <th>Location</th>
        <th>Actions</th>
    </tr>
    <?php foreach($markets as $market): ?>
    <tr>
        <td><?php echo $market['name']; ?></td>
        <td><?php echo $market['location']; ?></td>
        <td>
            <!-- Edit button -->
            <a class="button edit" href="edit_market.php?id=<?php echo $market['id']; ?>">Edit</a>
            
            <!-- Delete button links to delete_market.php -->
            <a href="delete_market.php?id=<?php echo $market['id']; ?>" class="button delete">Delete</a>
        </td>
    </tr>
    <?php endforeach; ?>
</table>


        <a href="admin_dashboard.php" class="back-btn">⬅ Back to Dashboard</a>
    </div>
    
</body>
</html>
