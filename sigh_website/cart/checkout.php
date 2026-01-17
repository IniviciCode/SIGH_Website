<?php
include("../header.php"); //
$user_id = $_SESSION['user_id'];

// 1. Get cart items to process
$query = "SELECT ci.product_id, ci.quantity, p.price, p.stock_quantity 
          FROM cart_item ci 
          JOIN products p ON ci.product_id = p.product_id 
          JOIN cart c ON ci.cart_id = c.cart_id 
          WHERE c.user_id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$cart_items = $stmt->get_result();

$total_amount = 0;
$order_processed = false;

if ($cart_items->num_rows > 0) {
    $items_to_save = [];
    while ($item = $cart_items->fetch_assoc()) {
        $total_amount += ($item['price'] * $item['quantity']);
        $items_to_save[] = $item;
    }

    // 2. Record the main order in order_table
    $order_stmt = $conn->prepare("INSERT INTO order_table (user_id, total_amount, status) VALUES (?, ?, 'Completed')");
    $order_stmt->bind_param("id", $user_id, $total_amount);
    $order_stmt->execute();
    $order_id = $conn->insert_id;

    // 3. Record individual items and reduce warehouse stock
    foreach ($items_to_save as $item) {
        $oi_stmt = $conn->prepare("INSERT INTO order_items (order_id, product_id, quantity, price_at_purchase) VALUES (?, ?, ?, ?)");
        $oi_stmt->bind_param("iiid", $order_id, $item['product_id'], $item['quantity'], $item['price']);
        $oi_stmt->execute();

        $new_stock = $item['stock_quantity'] - $item['quantity'];
        $upd_stmt = $conn->prepare("UPDATE products SET stock_quantity = ? WHERE product_id = ?");
        $upd_stmt->bind_param("ii", $new_stock, $item['product_id']);
        $upd_stmt->execute();
    }

    // 4. Empty the cart
    $del_stmt = $conn->prepare("DELETE ci FROM cart_item ci JOIN cart c ON ci.cart_id = c.cart_id WHERE c.user_id = ?");
    $del_stmt->bind_param("i", $user_id);
    $del_stmt->execute();
    
    $order_processed = true;
}
?>

<div class="container" style="text-align: center; padding: 100px 0; min-height: 500px; color: white;">
    <?php if ($order_processed): ?>
        <div style="background: #1e1e1e; padding: 40px; border-radius: 10px; display: inline-block; border-top: 4px solid #4ade80;">
            <i class="fas fa-check-circle" style="font-size: 5rem; color: #4ade80; margin-bottom: 20px;"></i>
            <h1>Order Confirmed!</h1>
            <p style="margin: 20px 0; color: #ccc;">
                Your payment of <span style="color: #4ade80; font-weight: bold;">$<?= number_format($total_amount, 2) ?></span> was successful.
            </p>
            <p style="color: #888; font-size: 0.9em;">Your order ID is: #<?= $order_id ?></p>
            <a href="../index.php" class="btn" style="margin-top: 30px; display: inline-block;">Return to Shop</a>
        </div>
    <?php else: ?>
        <div style="background: #1e1e1e; padding: 40px; border-radius: 10px; display: inline-block; border-top: 4px solid #ef4444;">
            <i class="fas fa-exclamation-triangle" style="font-size: 5rem; color: #ef4444; margin-bottom: 20px;"></i>
            <h1>No Items Found</h1>
            <p style="margin: 20px 0; color: #ccc;">It looks like your cart was already processed or is empty.</p>
            <a href="../index.php" class="btn" style="margin-top: 30px; display: inline-block;">Go Shopping</a>
        </div>
    <?php endif; ?>
</div>

<?php include("../footer.php"); ?>