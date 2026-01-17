<?php
include("../config.php");

// If already logged in, redirect them away from login page
if (isset($_SESSION['user_id'])) {
    if ($_SESSION['role'] === 'admin') {
        header("Location: ../admin/dashboard.php");
    } else {
        header("Location: ../index.php");
    }
    exit();
}

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    // 1. Prepared Statement to prevent SQL Injection
    $stmt = $conn->prepare("SELECT user_id, password, role FROM user_table WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();

    // 2. Verify password and role
    if ($user && password_verify($password, $user['password'])) {
        // Regenerate session ID for security
        session_regenerate_id();
        
        $_SESSION['user_id'] = $user['user_id'];
        $_SESSION['role'] = $user['role'];

        // 3. Redirect based on role (as per your Project Requirements)
        if ($user['role'] === 'admin') {
            header("Location: ../admin/dashboard.php");
        } else {
            header("Location: ../index.php");
        }
        exit();
    } else {
        $error = "Invalid email or password. Please try again.";
    }
}

include("../header.php"); // This will now show the fixed header
?>

<div class="login-container" style="max-width: 400px; margin: 50px auto;">
    <h2>Login to SIGH</h2>
    
    <?php if ($error): ?>
        <p style="color: #dc2626; background: #fee2e2; padding: 10px; border-radius: 5px;"><?= $error ?></p>
    <?php endif; ?>

    <form method="POST" action="">
        <div class="form-group">
            <label>Email Address</label>
            <input type="email" name="email" required placeholder="name@example.com">
        </div>

        <div class="form-group" style="margin-top: 15px;">
            <label>Password</label>
            <input type="password" name="password" required placeholder="Enter your password">
        </div>

        <div style="margin-top: 20px;">
            <button type="submit" class="btn" style="width: 100%;">Login</button>
        </div>
    </form>
    
    <p style="margin-top: 15px; text-align: center;">
        Don't have an account? <a href="register.php">Register here</a>
    </p>
</div>

<?php include("../footer.php"); ?>