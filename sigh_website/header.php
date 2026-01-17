<?php include_once(__DIR__ . "/config.php"); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIGH - Super IT Great Haven</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>

<header>
<nav>
    <div class="nav-left">
        <a href="<?= BASE_URL ?>index.php" style="font-weight: 800; font-size: 1.5em; color: #fff;">
            <i class="fas fa-microchip" style="color: #93c5fd;"></i> SIGH
        </a>

        <div class="dropdown">
            <a href="#" class="dropbtn"><i class="fas fa-list"></i> Categories <i class="fas fa-caret-down"></i></a>
            <div class="dropdown-content">
                <a href="<?= BASE_URL ?>pages/category_view.php?id=1"><i class="fas fa-desktop"></i> Desktop PCs</a>
                <a href="<?= BASE_URL ?>pages/category_view.php?id=2"><i class="fas fa-laptop"></i> Laptops</a>
                <a href="<?= BASE_URL ?>pages/category_view.php?id=3"><i class="fas fa-tools"></i> Parts</a>
                <a href="<?= BASE_URL ?>pages/category_view.php?id=4"><i class="fas fa-keyboard"></i> Peripherals</a>
                <a href="<?= BASE_URL ?>pages/category_view.php?id=5"><i class="fas fa-gamepad"></i> Controllers</a>
            </div>
        </div>

        <a href="<?= BASE_URL ?>pages/about.php"><i class="fas fa-info-circle"></i> About Us</a>
        <a href="<?= BASE_URL ?>pages/contact.php"><i class="fas fa-envelope"></i> Contact</a>
    </div>

    <div class="nav-right">
    <?php if (isset($_SESSION['user_id'])): ?>
        <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
            <a href="<?= BASE_URL ?>admin/dashboard.php" style="color: #fbbf24; font-weight: bold;">
                <i class="fas fa-user-shield"></i> Admin Panel
            </a>
        <?php endif; ?>
        
        <a href="<?= BASE_URL ?>cart/view_cart.php"><i class="fas fa-shopping-cart"></i> Cart</a>
        <a href="<?= BASE_URL ?>auth/logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
    <?php else: ?>
        <a href="<?= BASE_URL ?>auth/login.php"><i class="fas fa-user"></i> Login</a>
    <?php endif; ?>
</div>
</nav>
</header>

<div class="container">
