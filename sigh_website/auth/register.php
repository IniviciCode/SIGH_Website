<?php
include("../config.php");

// If already logged in, redirect to home
if (isset($_SESSION['user_id'])) {
    header("Location: " . BASE_URL . "index.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = 'user'; // Default role for all new registrations

    // 1. Check if email already exists
    $check = $conn->prepare("SELECT user_id FROM user_table WHERE email = ?");
    $check->bind_param("s", $email);
    $check->execute();
    
    if ($check->get_result()->num_rows > 0) {
        $error = "This email is already registered. Please login.";
    } else {
        // 2. Insert new user with the 'user' role
        $stmt = $conn->prepare("INSERT INTO user_table (email, password, role) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $email, $password, $role);
        
        if ($stmt->execute()) {
            // Redirect using BASE_URL to avoid 404 errors
            header("Location: " . BASE_URL . "auth/login.php?success=registered");
            exit();
        } else {
            $error = "Registration failed. Please try again later.";
        }
    }
}

include("../header.php");
?>

<div class="login-container" style="max-width: 400px; margin: 50px auto;">
    <h2>Create Account</h2>
    <p>Join Super IT Great Haven today.</p>

    <?php if(isset($error)): ?>
        <p style="color: #dc2626; background: #fee2e2; padding: 10px; border-radius: 5px;"><?= $error ?></p>
    <?php endif; ?>

    <form method="POST" action="">
        <div class="form-group">
            <label>Email Address</label>
            <input type="email" name="email" required placeholder="example@mail.com">
        </div>

        <div class="form-group" style="margin-top: 15px;">
            <label>Password</label>
            <input type="password" name="password" required placeholder="Create a strong password">
        </div>

        <div style="margin-top: 20px;">
            <button type="submit" class="btn" style="width: 100%;">Register</button>
        </div>
    </form>

    <p style="margin-top: 15px; text-align: center;">
        Already have an account? <a href="<?= BASE_URL ?>auth/login.php">Login here</a>
    </p>
</div>

<?php include("../footer.php"); ?>