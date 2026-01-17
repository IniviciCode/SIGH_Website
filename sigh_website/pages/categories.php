<?php include("../header.php"); ?>


    <h2>Product Categories</h2>

    <?php
    // Fetch all categories
    $cat_stmt = $conn->prepare("SELECT * FROM categories ORDER BY category_name ASC");
    $cat_stmt->execute();
    $categories = $cat_stmt->get_result();

    if ($categories->num_rows > 0) {
        while ($cat = $categories->fetch_assoc()):
            ?>
            <div class="category-section">
                <h3 style="border-bottom: 2px solid #2563eb; padding-bottom: 10px;">
                    <?= htmlspecialchars($cat['category_name']) ?>
                </h3>
                
                <div class="product-grid" style="display: flex; gap: 15px; flex-wrap: wrap;">
                    <?php
                    // Fetch products for this specific category
                    $prod_stmt = $conn->prepare("SELECT * FROM products WHERE category_id = ? AND stock_quantity > 0");
                    $prod_stmt->bind_param("i", $cat['category_id']);
                    $prod_stmt->execute();
                    $products = $prod_stmt->get_result();

                    if ($products->num_rows > 0):
                        while ($p = $products->fetch_assoc()):
                    ?>
                        <div class="product-card" style="width: 200px;">
                            <h4><?= htmlspecialchars($p['product_name']) ?></h4>
                            <p class="price">$<?= number_format($p['price'], 2) ?></p>
                            <a href="../cart/add_to_cart.php?id=<?= $p['product_id'] ?>" class="btn">Add to Cart</a>
                        </div>
                    <?php 
                        endwhile;
                    else:
                        echo "<p>No products available in this category.</p>";
                    endif;
                    ?>
                </div>
            </div>
            <br>
        <?php endwhile;
    } else {
        echo "<p>No categories found.</p>";
    }
    ?>


<?php include("../footer.php"); ?>