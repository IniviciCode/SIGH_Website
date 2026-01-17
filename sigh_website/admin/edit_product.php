<?php 
include("admin_check.php"); 
include("../header.php"); 

$product_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$message = "";

// Handle the update request
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['product_name'];
    $price = $_POST['price'];
    $stock = $_POST['stock'];
    $cat_id = $_POST['category_id'];

    $update_stmt = $conn->prepare("UPDATE products SET product_name=?, price=?, stock_quantity=?, category_id=? WHERE product_id=?");
    $update_stmt->bind_param("sdiii", $name, $price, $stock, $cat_id, $product_id);
    
    if ($update_stmt->execute()) {
        $message = "Product updated successfully!";
    } else {
        $message = "Error updating product.";
    }
}

// Fetch current product data
$stmt = $conn->prepare("SELECT * FROM products WHERE product_id = ?");
$stmt->bind_param("i", $product_id);
$stmt->execute();
$product = $stmt->get_result()->fetch_assoc();

// Fetch categories for the dropdown
$categories = $conn->query("SELECT * FROM categories");

if (!$product) {
    die("Product not found.");
}
?>

<div style="max-width: 500px; margin: auto;">
    <h2>Edit Product: <?= htmlspecialchars($product['product_name']) ?></h2>
    <a href="manage_products.php">&larr; Back to Warehouse</a>

    <?php if($message) echo "<p style='background: #1e3a8a; padding: 10px; margin-top: 15px;'>$message</p>"; ?>

    <form method="POST" style="margin-top: 20px;">
        <label>Product Name</label>
        <input type="text" name="product_name" value="<?= htmlspecialchars($product['product_name']) ?>" required>

        <label>Category</label>
        <select name="category_id">
            <?php while($cat = $categories->fetch_assoc()): ?>
                <option value="<?= $cat['category_id'] ?>" <?= ($cat['category_id'] == $product['category_id']) ? 'selected' : '' ?>>
                    <?= htmlspecialchars($cat['category_name']) ?>
                </option>
            <?php endwhile; ?>
        </select>

        <label>Price ($)</label>
        <input type="number" step="0.01" name="price" value="<?= $product['price'] ?>" required>

        <label>Stock Quantity</label>
        <input type="number" name="stock" value="<?= $product['stock_quantity'] ?>" required>

        <button type="submit" class="btn" style="width: 100%; margin-top: 10px;">Update Product</button>
    </form>
</div>

<?php include("../footer.php"); ?>