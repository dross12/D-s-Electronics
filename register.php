<?php
require_once 'config/database.php';
require_once 'includes/functions.php';

$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 8) {
        $error = "Enter a valid name and email. Password must be at least 8 characters.";
    } else {
        try {
            $hash = password_hash($password, PASSWORD_DEFAULT);

            $stmt = $pdo->prepare(
                "INSERT INTO users (name, email, password) VALUES (?, ?, ?)"
            );

            $stmt->execute([$name, $email, $hash]);

            header("Location: login.php");
            exit;
        } catch (PDOException $e) {
            $error = "That email address may already be registered.";
        }
    }
}

include 'includes/header.php';
?>

<h1>Create an Account</h1>

<?php if ($error): ?>
    <p class="error"><?php echo clean($error); ?></p>
<?php endif; ?>

<form method="POST" class="form-card">
    <label>Full Name</label>
    <input type="text" name="name" required>

    <label>Email Address</label>
    <input type="email" name="email" required>

    <label>Password</label>
    <input type="password" name="password" minlength="8" required>

    <button class="btn" type="submit">Register</button>
</form>

<?php include 'includes/footer.php'; ?>