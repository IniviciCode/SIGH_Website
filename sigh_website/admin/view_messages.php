<?php 
include("admin_check.php"); 
include("../header.php"); 

// Fetch all messages, newest first
$result = $conn->query("SELECT * FROM contact_messages ORDER BY sent_at DESC");
?>

<h2>Customer Support Messages</h2>

<table border="1" style="width: 100%; border-collapse: collapse; margin-top: 20px;">
    <thead style="background: #1e3a8a;">
        <tr>
            <th>Date</th>
            <th>From</th>
            <th>Email</th>
            <th>Subject</th>
            <th>Message</th>
        </tr>
    </thead>
    <tbody>
        <?php while($msg = $result->fetch_assoc()): ?>
        <tr style="background: <?= $msg['is_read'] ? '#121212' : '#1e1e1e' ?>;">
            <td style="padding: 10px; font-size: 0.8em;"><?= date('M d, H:i', strtotime($msg['sent_at'])) ?></td>
            <td style="padding: 10px; font-weight: bold;"><?= htmlspecialchars($msg['name']) ?></td>
            <td style="padding: 10px;"><?= htmlspecialchars($msg['email']) ?></td>
            <td style="padding: 10px;"><?= htmlspecialchars($msg['subject']) ?></td>
            <td style="padding: 10px; font-size: 0.9em;"><?= nl2br(htmlspecialchars($msg['message'])) ?></td>
        </tr>
        <?php endwhile; ?>
    </tbody>
</table>

<?php include("../footer.php"); ?>