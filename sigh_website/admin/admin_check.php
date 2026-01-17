<?php
// Ensure session is started via config
include_once(__DIR__ . "/../config.php");

// If not logged in OR if the role is not 'admin', kick them out to login
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: " . BASE_URL . "auth/login.php");
    exit();
}
?>