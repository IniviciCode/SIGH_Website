<?php 
include("../header.php"); 

// Get the Category ID from the URL (e.g., category_view.php?id=2)
$cat_id = isset($_GET['id']) ? intval($_GET['id']) : 1;

// Fetch the Category Name
$cat_stmt = $conn->prepare("SELECT category_name FROM categories WHERE category_id = ?");
$cat_stmt->bind_param("i", $cat_id);
$cat_stmt->execute();
$cat_result = $cat_stmt->get_result();
$category = $cat_result->fetch_assoc();

// Fetch Products for this specific category
$prod_stmt = $conn->prepare("SELECT * FROM products WHERE category_id = ?");
$prod_stmt->bind_param("i", $cat_id);
$prod_stmt->execute();
$products = $prod_stmt->get_result();
?>

<div class="container">
    <h2><?= htmlspecialchars($category['category_name']) ?></h2>
    <hr style="border: 1px solid #333; margin-bottom: 30px;">

    <div class="product-grid">
        <?php if ($products->num_rows > 0): ?>
            <?php while($row = $products->fetch_assoc()): ?>
                <div class="product-card">
                    <h3><?= htmlspecialchars($row['product_name']) ?></h3>
                    <p class="price">$<?= number_format($row['price'], 2) ?></p>
                    <p>In Stock: <?= $row['stock_quantity'] ?></p>
                    <form action="../cart/add_to_cart.php" method="POST" style="display: flex; flex-direction: column; gap: 10px;">
                        <input type="hidden" name="product_id" value="<?= $row['product_id'] ?>">
                        
                        <div style="display: flex; align-items: center; justify-content: center; gap: 10px;">
                            <label for="qty" style="color: #ccc; font-size: 0.9em;">Qty:</label>
                            <input type="number" name="quantity" value="1" min="1" max="<?= $row['stock_quantity'] ?>" 
                                style="width: 60px; padding: 5px; background: #222; border: 1px solid #444; color: white; border-radius: 4px;">
                        </div>

                        <button type="submit" class="btn">Add to Cart</button>
                    </form>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p>No products currently available in this category.</p>
        <?php endif; ?>
    </div>
</div>

<?php include("../footer.php"); ?>