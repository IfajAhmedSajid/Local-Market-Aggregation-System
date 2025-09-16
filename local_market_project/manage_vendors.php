<?php
include 'db.php';

// Message to show notifications
$message = '';
if(isset($_GET['message'])){
    $message = $_GET['message'];
}

// Fetch all vendors
$result = $conn->query("SELECT * FROM vendors ORDER BY id ASC");
$vendors = [];
if($result->num_rows > 0){
    while($row = $result->fetch_assoc()){
        $vendors[] = $row;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Vendors</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f1f2f6;
        }
        h2 {
            text-align: center;
            margin: 30px 0;
            color: #2f3640;
        }
        table {
            width: 90%;
            margin: 20px auto;
            border-collapse: collapse;
            background: #fff;
            box-shadow: 0px 0px 15px rgba(0,0,0,0.1);
            border-radius: 8px;
            overflow: hidden;
        }
        th, td {
            padding: 12px;
            text-align: center;
            border-bottom: 1px solid #ddd;
        }
        th {
            background-color: #4b7bec;
            color: white;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }
        tr:hover {
            background-color: #dff9fb;
        }
        a.button {
            display: inline-block;
            padding: 8px 12px;
            border-radius: 5px;
            color: #fff;
            text-decoration: none;
            font-weight: 500;
            margin: 0 2px;
            transition: 0.3s;
        }
        a.verify { background-color: #20bf6b; }   /* Green */
        a.reject { background-color: #eb3b5a; }   /* Red */
        a.unverify, a.restore { background-color: #fdcb6e; color: #2d3436; } /* Yellow */
        a.delete { background-color: #e74c3c; }  /* Trash button Red */
        a.button:hover { opacity: 0.85; }

        .message {
            width: 90%;
            margin: 20px auto;
            padding: 12px;
            border-radius: 5px;
            text-align: center;
            color: white;
            font-weight: bold;
        }
        .success { background-color: #2ecc71; }
        .error { background-color: #e74c3c; }

        .back-btn {
            display: inline-block;
            background-color: #4b7bec;
            color: #fff;
            padding: 10px 20px;
            border-radius: 5px;
            text-decoration: none;
            font-weight: bold;
            margin-top: 20px;
            transition: 0.3s;
        }
        .back-btn:hover { opacity: 0.85; }
    </style>
</head>
<body>
    <h2>Manage Vendors</h2>

    <?php if($message != ''): ?>
        <div class="message <?php echo (strpos($message,'rejected')!==false ? 'error':'success'); ?>">
            <?php echo htmlspecialchars($message); ?>
        </div>
    <?php endif; ?>

    <table>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Status</th>
            <th>Action</th>
        </tr>
        <?php if(count($vendors) > 0): ?>
            <?php foreach($vendors as $vendor): ?>
                <tr>
                    <td><?php echo $vendor['id']; ?></td>
                    <td><?php echo $vendor['name']; ?></td>
                    <td><?php echo $vendor['email']; ?></td>
                    <td><?php echo ucfirst($vendor['status']); ?></td>
                    <td>
                        <?php if($vendor['status'] == 'pending'): ?>
                            <a class="button verify" href="confirm_vendor_action.php?action=verify&id=<?php echo $vendor['id']; ?>">Verify</a>
                            <a class="button reject" href="confirm_vendor_action.php?action=reject&id=<?php echo $vendor['id']; ?>">Reject</a>
                        <?php elseif($vendor['status'] == 'verified'): ?>
                            <a class="button unverify" href="confirm_vendor_action.php?action=unverify&id=<?php echo $vendor['id']; ?>">Unverify</a>
                        <?php elseif($vendor['status'] == 'rejected'): ?>
                            <a class="button restore" href="confirm_vendor_action.php?action=restore&id=<?php echo $vendor['id']; ?>">Restore</a>
                        <?php endif; ?>
                        <!-- Delete button with trash icon -->
                        <a class="button delete" href="confirm_vendor_action.php?action=delete&id=<?php echo $vendor['id']; ?>" title="Delete Vendor">
                            <i class="bi bi-trash"></i>
                        </a>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr>
                <td colspan="5">No vendors found.</td>
            </tr>
        <?php endif; ?>
    </table>

    <div style="width:90%; text-align:center;">
        <a class="back-btn" href="admin_dashboard.php">Back to Dashboard</a>
    </div>
</body>
</html>
