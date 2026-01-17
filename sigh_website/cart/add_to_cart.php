<?php
session_start();
include("../config.php");

if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$product_id = isset($_POST['product_id']) ? intval($_POST['product_id']) : 0;
// FIX: Capture the chosen quantity from the form
$chosen_qty = isset($_POST['quantity']) ? intval($_POST['quantity']) : 1;

if ($product_id > 0) {
    // 1. Check stock level
    $stock_stmt = $conn->prepare("SELECT stock_quantity FROM products WHERE product_id = ?");
    $stock_stmt->bind_param("i", $product_id);
    $stock_stmt->execute();
    $product_info = $stock_stmt->get_result()->fetch_assoc();

    // 2. Get/Create Cart
    $stmt = $conn->prepare("SELECT cart_id FROM cart WHERE user_id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $cart = $stmt->get_result()->fetch_assoc();
    $cart_id = $cart ? $cart['cart_id'] : null;

    if (!$cart_id) {
        $stmt = $conn->prepare("INSERT INTO cart (user_id) VALUES (?)");
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $cart_id = $conn->insert_id;
    }

    // 3. Update or Insert Cart Item with the NEW quantity
    $stmt = $conn->prepare("SELECT cart_item_id, quantity FROM cart_item WHERE cart_id = ? AND product_id = ?");
    $stmt->bind_param("ii", $cart_id, $product_id);
    $stmt->execute();
    $existing_item = $stmt->get_result()->fetch_assoc();

    if ($existing_item) {
        // Add the chosen quantity to the existing quantity
        $new_total_qty = $existing_item['quantity'] + $chosen_qty;
        
        // Safety check: Don't exceed warehouse stock
        if ($new_total_qty <= $product_info['stock_quantity']) {
            $update_stmt = $conn->prepare("UPDATE cart_item SET quantity = ? WHERE cart_item_id = ?");
            $update_stmt->bind_param("ii", $new_total_qty, $existing_item['cart_item_id']);
            $update_stmt->execute();
        } else {
            die("Error: Total quantity exceeds available stock.");
        }
    } else {
        // Check if initial chosen quantity is valid
        if ($chosen_qty <= $product_info['stock_quantity']) {
            $insert_stmt = $conn->prepare("INSERT INTO cart_item (cart_id, product_id, quantity) VALUES (?, ?, ?)");
            $insert_stmt->bind_param("iii", $cart_id, $product_id, $chosen_qty);
            $insert_stmt->execute();
        }
    }
}

header("Location: view_cart.php");
exit();
?>