<?php
include("../config.php");

// Security: Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: " . BASE_URL . "auth/login.php");
    exit();
}

// Get the item ID from the URL
$cart_item_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($cart_item_id > 0) {
    // Delete the specific item from the cart_item table
    $stmt = $conn->prepare("DELETE FROM cart_item WHERE cart_item_id = ?");
    $stmt->bind_param("i", $cart_item_id);
    
    if ($stmt->execute()) {
        // Redirect back to the cart with a success message
        header("Location: view_cart.php?status=removed");
        exit();
    } else {
        die("Error: Could not remove item.");
    }
} else {
    header("Location: view_cart.php");
    exit();
}
?>