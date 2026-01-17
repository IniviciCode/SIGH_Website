<?php 
include("admin_check.php"); // Security check
include("../header.php"); //

// Fetch all orders from the database, joined with user info
$query = "SELECT o.*, u.email 
          FROM order_table o 
          JOIN user_table u ON o.user_id = u.user_id 
          ORDER BY o.order_date DESC";
$result = $conn->query($query);
?>

<div class="container" style="padding: 40px 0; color: white;">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <h2><i class="fas fa-clipboard-list"></i> Customer Orders</h2>
        <span style="color: #888;"><?= $result->num_rows ?> Total Orders</span>
    </div>
    
    <p style="color: #ccc; margin-bottom: 20px;">Below is a list of all transactions placed at Super IT Great Haven.</p>

    <div style="overflow-x: auto; background: #1e1e1e; border-radius: 8px; border: 1px solid #333;">
        <table style="width: 100%; border-collapse: collapse; text-align: left;">
            <thead style="background: #2563eb; color: white;">
                <tr>
                    <th style="padding: 15px;">Order ID</th>
                    <th style="padding: 15px;">Customer Email</th>
                    <th style="padding: 15px;">Date</th>
                    <th style="padding: 15px;">Total</th>
                    <th style="padding: 15px;">Status</th>
                    <th style="padding: 15px;">Action</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($result->num_rows > 0): ?>
                    <?php while($row = $result->fetch_assoc()): ?>
                    <tr style="border-bottom: 1px solid #333; transition: background 0.3s;" onmouseover="this.style.background='#252525'" onmouseout="this.style.background='none'">
                        <td style="padding: 15px; font-weight: bold;">#<?= $row['order_id'] ?></td>
                        <td style="padding: 15px;"><?= htmlspecialchars($row['email']) ?></td>
                        <td style="padding: 15px; font-size: 0.9em; color: #aaa;">
                            <?= date('M d, Y - H:i', strtotime($row['order_date'])) ?>
                        </td>
                        <td style="padding: 15px; color: #4ade80; font-weight: bold;">
                            $<?= number_format($row['total_amount'], 2) ?>
                        </td>
                        <td style="padding: 15px;">
                            <span class="status-pill <?= strtolower($row['status']) ?>">
                                <?= ucfirst($row['status']) ?>
                            </span>
                        </td>
                        <td style="padding: 15px;">
                            <a href="view_order_details.php?id=<?= $row['order_id'] ?>" class="btn-small">
                                <i class="fas fa-eye"></i> View Items
                            </a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6" style="padding: 40px; text-align: center; color: #888;">No orders found in the system.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<style>
    /* Status Pill Styling for Dark Theme */
    .status-pill {
        padding: 4px 10px;
        border-radius: 20px;
        font-size: 0.8em;
        font-weight: bold;
        display: inline-block;
    }
    /* Completed status color matching your checkout success */
    .completed { background: #065f46; color: #34d399; border: 1px solid #059669; }
    .pending { background: #78350f; color: #fbbf24; border: 1px solid #d97706; }
    .shipped { background: #1e3a8a; color: #93c5fd; border: 1px solid #2563eb; }

    .btn-small { 
        text-decoration: none; 
        background: #2563eb; 
        color: white; 
        padding: 6px 12px; 
        border-radius: 4px; 
        font-size: 0.85em; 
        display: inline-block;
        transition: 0.3s;
    }
    .btn-small:hover { background: #1d4ed8; }
</style>

<?php include("../footer.php"); ?>