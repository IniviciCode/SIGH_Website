<?php
// Database configuration
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "sigh";

$conn = new mysqli($host, $user, $pass, $dbname);

// Improved Error Reporting: Shows actual DB errors instead of white screen
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// --- DYNAMIC URL FIX ---
// This automatically finds the folder name (e.g., /sigh_website/ or /my_project/)
// so you don't have to manually change it.
$script_name = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME']));
$dir_name = str_replace('\\', '/', __DIR__);

// If config.php is in the root folder, we use that path.
// This logic ensures BASE_URL always points to your project root.
$project_root = str_replace($_SERVER['DOCUMENT_ROOT'], '', $dir_name);
define('BASE_URL', $project_root . '/');
?>