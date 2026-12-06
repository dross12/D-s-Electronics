<?php
require_once 'config/database.php';
require_once 'includes/functions.php';

$success = "";
$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $subject = trim($_POST['subject'] ?? '');
    $message = trim($_POST['message'] ?? '');

    if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || $message === '') {
        $error = "Please enter a valid name, email and message.";
    } else {
        $stmt = $pdo->prepare(
            "INSERT INTO messages (name, email, subject, message)
             VALUES (?, ?, ?, ?)"
        );

        $stmt->execute([$name, $email, $subject, $message]);
        $success = "Your message has been sent successfully.";
    }
}

include 'includes/header.php';
?>

<h1>Contact Us</h1>
<p>Have a question? Send us a message.</p>

<?php if ($success): ?>
    <p class="success"><?php echo clean($success); ?></p>
<?php endif; ?>

<?php if ($error): ?>
    <p class="error"><?php echo clean($error); ?></p>
<?php endif; ?>

<form method="POST" class="form-card">
    <label>Your Name</label>
    <input type="text" name="name" required>

    <label>Email Address</label>
    <input type="email" name="email" required>

    <label>Subject</label>
    <input type="text" name="subject">

    <label>Message</label>
    <textarea name="message" rows="6" required></textarea>

    <button type="submit" class="btn">Send Message</button>
</form>

<?php include 'includes/footer.php'; ?>