
<?php

require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/config/database.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $subject = trim($_POST['subject'] ?? '');
    $message = trim($_POST['message'] ?? '');

    if (
        $name !== '' &&
        filter_var($email, FILTER_VALIDATE_EMAIL) &&
        $message !== ''
    ) {

        $stmt = $pdo->prepare(
            "INSERT INTO messages (name, email, subject, message)
             VALUES (?, ?, ?, ?)"
        );

        $stmt->execute([
            $name,
            $email,
            $subject,
            $message
        ]);

        setFlash("Your message was sent successfully.");

        header("Location: /D-s-Electronics/contact.php");
        exit;

    } else {

        $error = "Please complete all required fields correctly.";

    }
}

$pageTitle = "Contact";

require __DIR__ . '/includes/header.php';

?>

<section class="page-intro">
    <h1>Contact Us</h1>
    <p>We would love to hear from you.</p>
</section>

<form method="POST" class="form-card contact-form">

    <?php if ($error): ?>
        <div class="alert error">
            <?= e($error) ?>
        </div>
    <?php endif; ?>

    <label>Your Name</label>
    <input type="text" name="name" required>

    <label>Email Address</label>
    <input type="email" name="email" required>

    <label>Subject</label>
    <input type="text" name="subject">

    <label>Message</label>
    <textarea name="message" rows="6" required></textarea>

    <button type="submit" class="btn btn-primary">
        Send Message
    </button>

</form>

<?php require __DIR__ . '/includes/footer.php'; ?>
