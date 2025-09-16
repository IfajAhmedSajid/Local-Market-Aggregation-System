<?php
include 'db.php';

$status_filter = isset($_GET['status']) ? $_GET['status'] : '';
$vendor_filter = isset($_GET['vendor']) ? $_GET['vendor'] : '';
$sort_by = isset($_GET['sort_by']) ? $_GET['sort_by'] : 'order_date';
$sort_order = isset($_GET['sort_order']) ? $_GET['sort_order'] : 'DESC';

$query = "SELECT * FROM orders WHERE 1";
if ($status_filter != '') $query .= " AND status='$status_filter'";
if ($vendor_filter != '') $query .= " AND vendor_id='$vendor_filter'";

$allowed_sorts = ['order_date', 'total', 'product_name'];
if (!in_array($sort_by, $allowed_sorts)) $sort_by = 'order_date';
$sort_order = strtoupper($sort_order) == 'ASC' ? 'ASC' : 'DESC';
$query .= " ORDER BY $sort_by $sort_order";

$result = $conn->query($query);

$total_orders = 0;
$total_revenue = 0;
?>

<!DOCTYPE html>
<html>
<head>
    <title>View Reports</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: #f4f7f8; margin: 0; padding: 20px; }
        h2 { text-align: center; color: #333; }
        .container { max-width: 1200px; margin: auto; background: #fff; padding: 30px; box-shadow: 0 4px 12px rgba(0,0,0,0.1); border-radius: 10px; }
        .filters { display: flex; gap: 15px; flex-wrap: wrap; margin-bottom: 20px; }
        select, button { padding: 8px 12px; border-radius: 5px; border: 1px solid #ccc; }
        button { background: #4CAF50; color: #fff; border: none; cursor: pointer; transition: 0.3s; }
        button:hover { background: #45a049; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; box-shadow: 0 2px 8px rgba(0,0,0,0.1); }
        th, td { padding: 12px 15px; text-align: left; }
        th { background-color: #007BFF; color: #fff; border-bottom: 2px solid #0056b3; }
        tr:nth-child(even) { background-color: #f9f9f9; }
        tr:hover { background-color: #f1f1f1; }
        .status-pending { color: #ff9800; font-weight: bold; }
        .status-completed { color: #4CAF50; font-weight: bold; }
        .status-canceled { color: #f44336; font-weight: bold; }
        .summary { margin-top: 20px; font-weight: bold; font-size: 16px; text-align: right; }
        @media(max-width: 768px){
            .filters { flex-direction: column; }
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Order Reports</h2>

    <div class="filters">
        <form method="GET" style="display: flex; flex-wrap: wrap; gap: 10px;">
            <label>Status:</label>
            <select name="status">
                <option value="">All</option>
                <option value="pending" <?php if($status_filter=='pending') echo 'selected'; ?>>Pending</option>
                <option value="completed" <?php if($status_filter=='completed') echo 'selected'; ?>>Completed</option>
                <option value="canceled" <?php if($status_filter=='canceled') echo 'selected'; ?>>Canceled</option>
            </select>

            <label>Sort By:</label>
            <select name="sort_by">
                <option value="order_date" <?php if($sort_by=='order_date') echo 'selected'; ?>>Date</option>
                <option value="total" <?php if($sort_by=='total') echo 'selected'; ?>>Total</option>
                <option value="product_name" <?php if($sort_by=='product_name') echo 'selected'; ?>>Product</option>
            </select>

            <select name="sort_order">
                <option value="ASC" <?php if($sort_order=='ASC') echo 'selected'; ?>>Ascending</option>
                <option value="DESC" <?php if($sort_order=='DESC') echo 'selected'; ?>>Descending</option>
            </select>

            <button type="submit">Apply</button>
        </form>
    </div>

    <table>
        <tr>
            <th>ID</th>
            <th>Customer</th>
            <th>Vendor</th>
            <th>Product</th>
            <th>Quantity</th>
            <th>Price</th>
            <th>Total</th>
            <th>Order Date</th>
            <th>Status</th>
        </tr>
        <?php
        if($result->num_rows > 0){
            while($row = $result->fetch_assoc()){
                $total_orders++;
                $total_revenue += $row['total'];
                $status_class = "";
                if($row['status']=='pending') $status_class='status-pending';
                elseif($row['status']=='completed') $status_class='status-completed';
                elseif($row['status']=='canceled') $status_class='status-canceled';

                echo "<tr>
                    <td>{$row['id']}</td>
                    <td>{$row['customer_id']}</td>
                    <td>{$row['vendor_id']}</td>
                    <td>{$row['product_name']}</td>
                    <td>{$row['quantity']}</td>
                    <td>{$row['price']}</td>
                    <td>{$row['total']}</td>
                    <td>{$row['order_date']}</td>
                    <td class='$status_class'>{$row['status']}</td>
                </tr>";
            }
        } else {
            echo "<tr><td colspan='9' style='text-align:center;'>No orders found.</td></tr>";
        }
        ?>
    </table>
<div style="text-align:center; margin-top: 30px;">
    <a href="admin_dashboard.php">
        <button style="padding:10px 25px; font-size:16px; cursor:pointer; background-color:#4CAF50; color:white; border:none; border-radius:5px;">
            Back to Dashboard
        </button>
    </a>
</div>


    <div class="summary">
        Total Orders: <?php echo $total_orders; ?> &nbsp;&nbsp;|&nbsp;&nbsp; Total Revenue: <?php echo $total_revenue; ?>
    </div>
</div>

</body>
</html>
