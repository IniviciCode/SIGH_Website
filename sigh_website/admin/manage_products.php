<?php 
include("admin_check.php"); 
include("../header.php"); 

// Fetch all products with their category names
$query = "SELECT p.*, c.category_name 
          FROM products p 
          LEFT JOIN categories c ON p.category_id = c.category_id";
$result = $conn->query($query);
?>

<h2>Manage Warehouse Stock</h2>
<table border="1" style="width: 100%; border-collapse: collapse; margin-top: 20px;">
    <thead style="background: #eee;">
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Category</th>
            <th>Price</th>
            <th>Stock Level</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php while($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?= $row['product_id'] ?></td>
            <td><?= htmlspecialchars($row['product_name']) ?></td>
            <td><?= htmlspecialchars($row['category_name']) ?></td>
            <td>$<?= number_format($row['price'], 2) ?></td>
            <td style="color: <?= ($row['stock_quantity'] < 5) ? 'red' : 'black' ?>;">
                <?= $row['stock_quantity'] ?>
            </td>
            <td>
                <a href="edit_product.php?id=<?= $row['product_id'] ?>" style="color: #93c5fd;">Edit</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </tbody>
</table>

<?php include("../footer.php"); ?>