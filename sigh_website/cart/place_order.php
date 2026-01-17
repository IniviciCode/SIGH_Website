<?php
include("../config.php");

if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// 1. Get the cart and its items
$cart_query = $conn->prepare("SELECT cart_id FROM cart WHERE user_id = ?");
$cart_query->bind_param("i", $user_id);
$cart_query->execute();
$cart = $cart_query->get_result()->fetch_assoc();

if (!$cart) {
    die("Your cart is empty.");
}

$cart_id = $cart['cart_id'];
$items_query = $conn->prepare("SELECT ci.*, p.price, p.stock_quantity FROM cart_item ci JOIN products p ON ci.product_id = p.product_id WHERE ci.cart_id = ?");
$items_query->bind_param("i", $cart_id);
$items_query->execute();
$items_result = $items_query->get_result();

if ($items_result->num_rows == 0) {
    die("Your cart is empty.");
}

// 2. Start a Transaction to ensure data integrity
$conn->begin_transaction();

try {
    $total = 0;
    $order_items = [];
    
    while ($item = $items_result->fetch_assoc()) {
        if ($item['quantity'] > $item['stock_quantity']) {
            throw new Exception("Not enough stock for " . $item['product_id']);
        }
        $total += $item['price'] * $item['quantity'];
        $order_items[] = $item;
    }

    // 3. Create the Order
    $order_stmt = $conn->prepare("INSERT INTO order_table (user_id, total_amount, order_date) VALUES (?, ?, NOW())");
    $order_stmt->bind_param("id", $user_id, $total);
    $order_stmt->execute();
    $order_id = $conn->insert_id;

    // 4. Move items and Update Stock
    foreach ($order_items as $item) {
        $oi_stmt = $conn->prepare("INSERT INTO order_items (order_id, product_id, quantity, price_at_purchase) VALUES (?, ?, ?, ?)");
        $oi_stmt->bind_param("iiid", $order_id, $item['product_id'], $item['quantity'], $item['price']);
        $oi_stmt->execute();

        $stock_stmt = $conn->prepare("UPDATE products SET stock_quantity = stock_quantity - ? WHERE product_id = ?");
        $stock_stmt->bind_param("ii", $item['quantity'], $item['product_id']);
        $stock_stmt->execute();
    }

    // 5. Clear the Cart
    $clear_stmt = $conn->prepare("DELETE FROM cart_item WHERE cart_id = ?");
    $clear_stmt->bind_param("i", $cart_id);
    $clear_stmt->execute();

    $conn->commit();
    header("Location: ../index.php?order=success");
} catch (Exception $e) {
    $conn->rollback();
    die("Order failed: " . $e->getMessage());
}
?>