<?php
include("../header.php"); //

// Ensure only admins can access this page
if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit();
}

$order_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Fetch order details and customer info
$order_query = "SELECT o.*, u.email FROM order_table o 
                JOIN user_table u ON o.user_id = u.user_id 
                WHERE o.order_id = ?";
$stmt = $conn->prepare($order_query);
$stmt->bind_param("i", $order_id);
$stmt->execute();
$order = $stmt->get_result()->fetch_assoc();

if (!$order) {
    die("<div class='container' style='color:white; padding:50px;'>Order not found.</div>");
}

// Fetch items within this order
$items_query = "SELECT oi.*, p.product_name 
                FROM order_items oi 
                JOIN products p ON oi.product_id = p.product_id 
                WHERE oi.order_id = ?";
$items_stmt = $conn->prepare($items_query);
$items_stmt->bind_param("i", $order_id);
$items_stmt->execute();
$items_result = $items_stmt->get_result();
?>

<div class="container" style="padding: 50px 0; color: white;">
    <div style="background: #1e1e1e; padding: 30px; border-radius: 8px;">
        <h2 style="margin-bottom: 20px; border-bottom: 1px solid #333; padding-bottom: 10px;">
            Order Details: #<?= $order['order_id'] ?>
        </h2>
        
        <p><strong>Customer:</strong> <?= $order['email'] ?></p>
        <p><strong>Date:</strong> <?= date('M d, Y - H:i', strtotime($order['order_date'])) ?></p>
        <p><strong>Status:</strong> <span style="color: #4ade80;"><?= $order['status'] ?></span></p>

        <table style="width: 100%; border-collapse: collapse; margin-top: 30px; text-align: left;">
            <thead style="background: #2563eb; color: white;">
                <tr>
                    <th style="padding: 12px;">Product Name</th>
                    <th style="padding: 12px;">Quantity</th>
                    <th style="padding: 12px;">Price (at purchase)</th>
                    <th style="padding: 12px;">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($item = $items_result->fetch_assoc()): ?>
                <tr style="border-bottom: 1px solid #333;">
                    <td style="padding: 12px;"><?= $item['product_name'] ?></td>
                    <td style="padding: 12px;"><?= $item['quantity'] ?></td>
                    <td style="padding: 12px;">$<?= number_format($item['price_at_purchase'], 2) ?></td>
                    <td style="padding: 12px;">$<?= number_format($item['price_at_purchase'] * $item['quantity'], 2) ?></td>
                </tr>
                <?php endwhile; ?>
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="3" style="text-align: right; padding: 20px; font-weight: bold;">Grand Total:</td>
                    <td style="padding: 20px; font-weight: bold; color: #4ade80; font-size: 1.2rem;">
                        $<?= number_format($order['total_amount'], 2) ?>
                    </td>
                </tr>
            </tfoot>
        </table>

        <div style="margin-top: 30px;">
            <a href="view_orders.php" class="btn" style="background: #444;">Back to Orders</a>
        </div>
    </div>
</div>

<?php include("../footer.php"); ?>