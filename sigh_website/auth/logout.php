<?php
// Include config to get session_start() and BASE_URL
include("../config.php");

// 1. Clear all session variables
$_SESSION = array();

// 2. Destroy the session cookie in the browser
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// 3. Destroy the session on the server
session_destroy();

// 4. Redirect to home page with a logout success message
header("Location: " . BASE_URL . "index.php?status=logged_out");
exit();
?>