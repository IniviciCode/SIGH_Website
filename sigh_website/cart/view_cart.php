<?php 
include("../header.php"); // This brings back the SIGH logo, navigation, and icons

$user_id = $_SESSION['user_id'];

// Join products and cart_items to show the name and price
$query = "SELECT p.product_name, p.price, ci.quantity, (p.price * ci.quantity) AS subtotal 
          FROM cart_item ci 
          JOIN products p ON ci.product_id = p.product_id 
          JOIN cart c ON ci.cart_id = c.cart_id 
          WHERE c.user_id = ?";

$stmt = $conn->prepare($query);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<div class="container" style="min-height: 500px; padding-top: 30px;">
    <h2><i class="fas fa-shopping-cart"></i> Your Shopping Cart</h2>
    <hr style="border: 1px solid #333; margin-bottom: 20px;">

    <?php if ($result->num_rows > 0): ?>
        <table style="width: 100%; color: white; border-collapse: collapse; background: #1e1e1e; border-radius: 8px;">
            <tr style="background: #2563eb; text-align: left;">
                <th style="padding: 15px;">Product</th>
                <th style="padding: 15px;">Price</th>
                <th style="padding: 15px;">Quantity</th>
                <th style="padding: 15px;">Total</th>
            </tr>
            <?php 
            $grand_total = 0;
            while($row = $result->fetch_assoc()): 
                $grand_total += $row['subtotal'];
            ?>
            <tr style="border-bottom: 1px solid #333;">
                <td style="padding: 15px;"><?= htmlspecialchars($row['product_name']) ?></td>
                <td style="padding: 15px;">$<?= number_format($row['price'], 2) ?></td>
                <td style="padding: 15px;"><?= $row['quantity'] ?></td>
                <td style="padding: 15px;">$<?= number_format($row['subtotal'], 2) ?></td>
            </tr>
            <?php endwhile; ?>
        </table>

        <div style="text-align: right; margin-top: 30px;">
            <h3 style="font-size: 1.5rem;">Grand Total: <span style="color: #4ade80;">$<?= number_format($grand_total, 2) ?></span></h3>
            <a href="../index.php" class="btn" style="background: #555;">Continue Shopping</a>
            <a href="checkout.php" class="btn" style="background: #2563eb; margin-left: 10px; text-decoration: none; display: inline-block;">Check Out</a>
        </div>
    <?php else: ?>
        <div style="text-align: center; padding: 100px 0;">
            <i class="fas fa-shopping-basket" style="font-size: 4rem; color: #333; margin-bottom: 20px;"></i>
            <p>Your cart is empty. Time to get some gear!</p>
            <a href="../index.php" class="btn" style="margin-top: 20px;">Back to Store</a>
        </div>
    <?php endif; ?>
</div>

<?php include("../footer.php"); // This brings back your social icons and payment methods ?>