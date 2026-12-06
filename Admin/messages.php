<?php
require_once '../config/database.php';
require_once '../includes/functions.php';

requireAdmin();

$messages = $pdo->query(
    "SELECT * FROM messages ORDER BY created_at DESC"
)->fetchAll(PDO::FETCH_ASSOC);

include '../includes/header.php';
?>

<h1>Customer Messages</h1>

<?php foreach ($messages as $message): ?>
    <div class="message-card">
        <h3><?php echo clean($message['subject']); ?></h3>
        <p><strong>Name:</strong> <?php echo clean($message['name']); ?></p>
        <p><strong>Email:</strong> <?php echo clean($message['email']); ?></p>
        <p><?php echo nl2br(clean($message['message'])); ?></p>
        <small><?php echo clean($message['created_at']); ?></small>
    </div>
<?php endforeach; ?>

<?php include '../includes/footer.php'; ?>