<?php
session_start();
include 'db.php';

// --- Handle AJAX order request first ---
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
    exit; // Stop PHP here so HTML is not sent
}

// --- Rest of your code for dashboard follows here ---
