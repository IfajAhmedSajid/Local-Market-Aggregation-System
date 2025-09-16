<?php
include 'db.php';

if(!isset($_GET['action']) || !isset($_GET['id'])){
    header("Location: manage_vendors.php");
    exit();
}

$action = $_GET['action'];
$id = intval($_GET['id']);
$confirm = $_GET['confirm'] ?? '';

// Define action messages
$action_messages = [
    'verify' => 'verify this vendor',
    'unverify' => 'unverify this vendor',
    'reject' => 'reject this vendor',
    'restore' => 'restore this vendor',
    'delete' => 'delete this vendor'
];

// If confirmed
if($confirm == 'yes') {
    switch($action){
        case 'verify':
            $stmt = $conn->prepare("UPDATE vendors SET status='verified' WHERE id=?");
            $stmt->bind_param("i", $id);
            $stmt->execute();
            $msg = "Vendor verified successfully!";
            break;
        case 'unverify':
            $stmt = $conn->prepare("UPDATE vendors SET status='pending' WHERE id=?");
            $stmt->bind_param("i", $id);
            $stmt->execute();
            $msg = "Vendor unverified successfully!";
            break;
        case 'reject':
            $stmt = $conn->prepare("UPDATE vendors SET status='rejected' WHERE id=?");
            $stmt->bind_param("i", $id);
            $stmt->execute();
            $msg = "Vendor rejected successfully!";
            break;
        case 'restore':
            $stmt = $conn->prepare("UPDATE vendors SET status='pending' WHERE id=?");
            $stmt->bind_param("i", $id);
            $stmt->execute();
            $msg = "Vendor restored successfully!";
            break;
        case 'delete':
            $stmt = $conn->prepare("DELETE FROM vendors WHERE id=?");
            $stmt->bind_param("i", $id);
            $stmt->execute();
            $msg = "Vendor deleted successfully!";
            break;
        default:
            header("Location: manage_vendors.php");
            exit();
    }

    header("Location: manage_vendors.php?message=" . urlencode($msg));
    exit();
}

// Show confirmation page
?>
<!DOCTYPE html>
<html>
<head>
    <title>Confirm Action</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f0f2f5;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        .confirm-box {
            background: white;
            padding: 30px 40px;
            border-radius: 10px;
            text-align: center;
            box-shadow: 0 0 20px rgba(0,0,0,0.2);
        }
        h2 { color: #e74c3c; margin-bottom: 20px; }
        a {
            padding: 10px 20px;
            border-radius: 5px;
            text-decoration: none;
            margin: 0 10px;
            color: white;
            font-weight: bold;
        }
        .yes { background: #20bf6b; }
        .no { background: #eb3b5a; }
        .yes:hover { opacity: 0.85; }
        .no:hover { opacity: 0.85; }
    </style>
</head>
<body>
    <div class="confirm-box">
        <h2>Are you sure you want to <?php echo htmlspecialchars($action_messages[$action]); ?>?</h2>
        <a class="yes" href="confirm_vendor_action.php?action=<?php echo $action; ?>&id=<?php echo $id; ?>&confirm=yes">Yes</a>
        <a class="no" href="manage_vendors.php">Cancel</a>
    </div>
</body>
</html>
