<?php 
include("admin_check.php"); 
include("../header.php"); 
?>

<div class="admin-dashboard">
    <h2>Administrator Dashboard</h2>
    <p>Welcome, Admin. Use the tools below to manage the SIGH warehouse.</p>
    
    <div class="admin-grid" style="display: flex; gap: 20px; margin-top: 20px;">
        
        <div class="admin-card" style="padding: 20px; border: 1px solid #444; border-radius: 8px; flex: 1; text-align: center; background: #1e1e1e;">
            <h3>Products</h3>
            <p style="margin-bottom: 20px;">Manage stock and pricing.</p>
            <a href="manage_products.php" class="btn">Manage Products</a>
        </div>
        
        <div class="admin-card" style="padding: 20px; border: 1px solid #444; border-radius: 8px; flex: 1; text-align: center; background: #1e1e1e;">
            <h3>Orders</h3>
            <p style="margin-bottom: 20px;">View and process customer orders.</p>
            <a href="view_orders.php" class="btn">View Orders</a>
        </div>

        <div class="admin-card" style="padding: 20px; border: 1px solid #444; border-radius: 8px; flex: 1; text-align: center; background: #1e1e1e;">
            <h3>Inquiries</h3>
            <p style="margin-bottom: 20px;">Read customer contact messages.</p>
            <a href="view_messages.php" class="btn">View Messages</a>
        </div>

    </div>
</div>

<?php include("../footer.php"); ?>