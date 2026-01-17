<?php 
include("../header.php"); // Includes database connection and CSS link
$success_msg = "";
$error_msg = "";

// PHP Logic to handle the form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $subject = trim($_POST['subject']);
    $message = trim($_POST['message']);

    // Validate and Save to Database
    if (!empty($name) && !empty($email) && !empty($message)) {
        $stmt = $conn->prepare("INSERT INTO contact_messages (name, email, subject, message) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $name, $email, $subject, $message);
        
        if ($stmt->execute()) {
            $success_msg = "Your message has been received! Our team will get back to you soon.";
        } else {
            $error_msg = "System error. Please try again later.";
        }
    } else {
        $error_msg = "Please fill in all required fields.";
    }
}
?>

<div style="max-width: 600px; margin: 20px auto;">
    <h2>Contact Us</h2>
    <p style="margin-bottom: 25px; color: #888;">Have a question? We're here to help.</p>

    <?php if($success_msg): ?>
        <p style="color: #4ade80; background: #064e3b; padding: 15px; border-radius: 5px;"><?= $success_msg ?></p>
    <?php endif; ?>

    <?php if($error_msg): ?>
        <p style="color: #f87171; background: #450a0a; padding: 15px; border-radius: 5px;"><?= $error_msg ?></p>
    <?php endif; ?>

    <form method="POST" action="">
        <div class="form-group">
            <label>Name</label>
            <input type="text" name="name" required placeholder="Full Name">
        </div>

        <div class="form-group" style="margin-top: 15px;">
            <label>Email</label>
            <input type="email" name="email" required placeholder="email@example.com">
        </div>

        <div class="form-group" style="margin-top: 15px;">
            <label>Subject</label>
            <input type="text" name="subject" placeholder="What is this regarding?">
        </div>

        <div class="form-group" style="margin-top: 15px;">
            <label>Message</label>
            <textarea name="message" rows="6" required placeholder="How can we help you?"></textarea>
        </div>

        <button type="submit" class="btn" style="width: 100%; margin-top: 20px;">Send Message</button>
    </form>
</div>

<?php include("../footer.php"); // Closes the container and adds footer ?>