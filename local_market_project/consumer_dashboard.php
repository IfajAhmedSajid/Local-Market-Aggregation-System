<?php
session_start();
include 'db.php';

// Fetch all markets for filter dropdown
$market_result = $conn->query("SELECT * FROM markets ORDER BY name ASC");
$markets = $market_result->fetch_all(MYSQLI_ASSOC);

// Default search and filter
$search = "";
$market_filter = "";
$where = "1"; // always true

if (isset($_GET['search']) && $_GET['search'] != "") {
    $search = $_GET['search'];
    $where .= " AND p.name LIKE '%" . $conn->real_escape_string($search) . "%'";
}

if (isset($_GET['market']) && $_GET['market'] != "") {
    $market_filter = intval($_GET['market']);
    $where .= " AND m.id = $market_filter";
}

// Default sorting
$order = "p.id ASC";
if (isset($_GET['sort'])) {
    switch ($_GET['sort']) {
        case "name_asc": $order = "p.name ASC"; break;
        case "name_desc": $order = "p.name DESC"; break;
        case "price_low": $order = "p.price ASC"; break;
        case "price_high": $order = "p.price DESC"; break;
        case "newest": $order = "p.id DESC"; break;
        default: $order = "p.id ASC"; break;
    }
}

// Fetch all products with vendor and market info
$query = "SELECT p.*, v.name AS vendor_name, m.name AS market_name 
          FROM products p
          JOIN vendors v ON p.vendor_id = v.id
          JOIN markets m ON v.market_id = m.id
          WHERE $where
          ORDER BY $order";
$result = $conn->query($query);
$products = $result->fetch_all(MYSQLI_ASSOC);

// Function to fetch same product across markets
function comparePrices($conn, $product_name) {
    $stmt = $conn->prepare("SELECT p.name AS product_name, p.price, v.name AS vendor_name, m.name AS market_name
                            FROM products p
                            JOIN vendors v ON p.vendor_id = v.id
                            JOIN markets m ON v.market_id = m.id
                            WHERE p.name = ?");
    $stmt->bind_param("s", $product_name);
    $stmt->execute();
    $res = $stmt->get_result();
    return $res->fetch_all(MYSQLI_ASSOC);
}

// Handle AJAX order request
if(isset($_POST['place_order'])){
    $product_id = intval($_POST['product_id']);
    $quantity = intval($_POST['quantity']);

    $stmt = $conn->prepare("SELECT * FROM products WHERE id=?");
    $stmt->bind_param("i", $product_id);
    $stmt->execute();
    $res = $stmt->get_result();
    $product = $res->fetch_assoc();

    if($product && $quantity > 0){
        $stmt = $conn->prepare("INSERT INTO orders (product_id, vendor_id, consumer_name, quantity) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("iisi", $product_id, $product['vendor_id'], $_SESSION['name'], $quantity);
        if($stmt->execute()){
            echo json_encode(['status'=>'success','msg'=>'Order placed successfully!']);
        } else {
            echo json_encode(['status'=>'error','msg'=>'Failed to place order.']);
        }
    } else {
        echo json_encode(['status'=>'error','msg'=>'Invalid product or quantity.']);
    }
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Consumer Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { font-family: Arial, sans-serif; background: #f0f2f5; padding: 50px 0; }
        .container { max-width: 1200px; margin: auto; background: white; padding: 30px; border-radius: 12px; box-shadow: 0 0 20px rgba(0,0,0,0.1);}
        h2 { text-align: center; color: #007bff; margin-bottom: 20px; }
        .filter { display: flex; justify-content: space-between; margin-bottom: 15px; }
        input[type="text"], select { padding: 8px; border-radius: 5px; border: 1px solid #ccc; }
        input[type="submit"] { padding: 8px 12px; background: #007bff; color: white; border: none; border-radius: 5px; cursor: pointer; }
        input[type="submit"]:hover { background: #0056b3; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { border: 1px solid #ddd; padding: 12px; text-align: center; }
        th { background: #007bff; color: white; }
        tr:nth-child(even) { background-color: #f9f9f9; }
        tr:hover { background-color: #dfe6e9; }
        .compare-content { transition: max-height 0.4s ease, opacity 0.4s ease; max-height: 0; opacity: 0; overflow: hidden; }
        .compare-content.open { max-height: 500px; opacity: 1; }
        .compare-btn, .order-btn { padding: 4px 8px; border-radius: 4px; cursor: pointer; color:white; }
        .compare-btn { background: #00b894; }
        .compare-btn:hover { background: #01976a; }
        .order-btn { background: #6c5ce7; }
        .order-btn:hover { background: #341f97; }
        a.back-btn { display: block; width: 200px; margin: 30px auto 0 auto; text-align: center; padding: 10px 15px; background: #6c5ce7; color: white; text-decoration: none; border-radius: 6px; font-weight: bold; }
        a.back-btn:hover { background: #341f97; }
    </style>
</head>
<body>
<div class="container">
    <h2>Welcome, Consumer!</h2>
    <p style="text-align:center;">View products and compare prices across local markets</p>

    <div class="filter">
        <form method="GET">
            <input type="text" name="search" placeholder="Search product" value="<?php echo htmlspecialchars($search); ?>">
            <input type="submit" value="Search">
        </form>

        <form method="GET">
            <label>Market:</label>
            <select name="market" onchange="this.form.submit()">
                <option value="">All Markets</option>
                <?php foreach($markets as $market): ?>
                    <option value="<?php echo $market['id']; ?>" <?php if($market_filter==$market['id']) echo 'selected'; ?>>
                        <?php echo htmlspecialchars($market['name']); ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <label>Sort:</label>
            <select name="sort" onchange="this.form.submit()">
                <option value="newest" <?php if(($_GET['sort'] ?? '')=='newest') echo 'selected'; ?>>Newest First</option>
                <option value="name_asc" <?php if(($_GET['sort'] ?? '')=='name_asc') echo 'selected'; ?>>A-Z</option>
                <option value="name_desc" <?php if(($_GET['sort'] ?? '')=='name_desc') echo 'selected'; ?>>Z-A</option>
                <option value="price_low" <?php if(($_GET['sort'] ?? '')=='price_low') echo 'selected'; ?>>Price Low-High</option>
                <option value="price_high" <?php if(($_GET['sort'] ?? '')=='price_high') echo 'selected'; ?>>Price High-Low</option>
            </select>
        </form>
    </div>

    <?php if(count($products) > 0): ?>
        <table>
            <tr>
                <th style="display:none;">ID</th>
                <th>Product</th>
                <th>Description</th>
                <th>Price</th>
                <th>Vendor</th>
                <th>Market</th>
                <th>Compare</th>
                <th>Order</th>
            </tr>
            <?php foreach($products as $product): ?>
                <tr>
                    <td style="display:none;"><?php echo $product['id']; ?></td>
                    <td><?php echo htmlspecialchars($product['name']); ?></td>
                    <td><?php echo htmlspecialchars($product['description']); ?></td>
                    <td><?php echo $product['price']; ?></td>
                    <td><?php echo htmlspecialchars($product['vendor_name']); ?></td>
                    <td><?php echo htmlspecialchars($product['market_name']); ?></td>
                    <td>
                        <button class="compare-btn" onclick="toggleCompare(<?php echo $product['id']; ?>)">Compare Prices</button>
                    </td>
                    <td>
                        <button class="order-btn" onclick="openOrderModal(<?php echo $product['id']; ?>, '<?php echo htmlspecialchars(addslashes($product['name'])); ?>')">Place Order</button>
                    </td>
                </tr>
                <tr id="compare-<?php echo $product['id']; ?>">
                    <td colspan="8">
                        <div class="compare-content">
                            <strong>Price Comparison Across Markets:</strong>
                            <table class="table table-sm table-bordered mt-2">
                                <tr>
                                    <th>Market</th>
                                    <th>Vendor</th>
                                    <th>Price</th>
                                </tr>
                                <?php $comparisons = comparePrices($conn, $product['name']);
                                foreach($comparisons as $comp): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($comp['market_name']); ?></td>
                                        <td><?php echo htmlspecialchars($comp['vendor_name']); ?></td>
                                        <td><?php echo $comp['price']; ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </table>
                        </div>
                    </td>
                </tr>
            <?php endforeach; ?>
        </table>
    <?php else: ?>
        <p style="text-align:center;">No products available at the moment.</p>
    <?php endif; ?>

    <a href="index.php" class="back-btn">⬅ Back to Home</a>
</div>

<!-- Order Modal -->
<div class="modal" id="orderModal" tabindex="-1" style="display:none; position:fixed; top:0; left:0;width:100%;height:100%; background:rgba(0,0,0,0.5); justify-content:center; align-items:center;">
    <div style="background:white; padding:20px; border-radius:10px; min-width:300px; position:relative;">
        <h4 id="modalProductName"></h4>
        <label>Quantity:</label>
        <input type="number" id="orderQuantity" value="1" min="1">
        <button onclick="submitOrder()" style="padding:5px 10px; background:#6c5ce7;color:white;border:none;border-radius:5px;cursor:pointer;">Place Order</button>
        <p id="orderMessage" style="margin-top:10px;"></p>
        <button onclick="closeOrderModal()" style="position:absolute; top:5px; right:10px; background:red;color:white;border:none;border-radius:50%; width:25px;height:25px;">×</button>
    </div>
</div>

<script>
let currentlyOpen = null;
function toggleCompare(id){
    if(currentlyOpen && currentlyOpen !== id){
        document.querySelector('#compare-' + currentlyOpen + ' .compare-content').classList.remove('open');
    }
    let content = document.querySelector('#compare-' + id + ' .compare-content');
    if(content.classList.contains('open')){
        content.classList.remove('open');
        currentlyOpen = null;
    } else {
        content.classList.add('open');
        currentlyOpen = id;
    }
}

let currentProductId = null;

function openOrderModal(id, name){
    currentProductId = id;
    document.getElementById('modalProductName').innerText = name;
    document.getElementById('orderMessage').innerText = '';
    document.getElementById('orderQuantity').value = 1;
    document.getElementById('orderModal').style.display = 'flex';
}

function closeOrderModal(){
    document.getElementById('orderModal').style.display = 'none';
}

function submitOrder(){
    let quantity = document.getElementById('orderQuantity').value;
    fetch('', {
        method: 'POST',
        headers: {'Content-Type':'application/x-www-form-urlencoded'},
        body: 'place_order=1&product_id='+currentProductId+'&quantity='+quantity
    }).then(res => res.json())
      .then(data => {
          document.getElementById('orderMessage').innerText = data.msg;
          if(data.status === 'success'){
              setTimeout(closeOrderModal,1500);
          }
      });
}
</script>
</body>
</html>
