<?php

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (!$name ||
        !filter_var($email, FILTER_VALIDATE_EMAIL) ||
        strlen($password) < 8) {

        $error = "Enter a valid name, email and password of at least 8 characters.";

    } else {

        try {

            $stmt = $pdo->prepare(
                "INSERT INTO users (name,email,password)
                 VALUES (?,?,?)"
            );

            $stmt->execute([
                $name,
                $email,
                password_hash($password, PASSWORD_DEFAULT)
            ]);

            setFlash("Account created successfully.");

            header("Location: /D-s-Electronics/login.php");
            exit;

        } catch (PDOException $e) {

            $error = "This email may already be registered.";

        }

    }

}

$pageTitle = "Register";

require __DIR__ . '/includes/header.php';

?>

<div class="auth-wrap">

<form method="POST" class="form-card auth-card">

<h1>Create Account</h1>

<?php if ($error): ?>

<div class="alert error"><?= e($error) ?></div>

<?php endif; ?>

<label>Full Name</label>
<input type="text" name="name" required>

<label>Email Address</label>
<input type="email" name="email" required>

<label>Password</label>
<input type="password" name="password" minlength="8" required>

<button class="btn btn-primary btn-block">
Register
</button>

<p>
Already have an account?
<a href="/D-s-Electronics/login.php">Login</a>
</p>

</form>

</div>

<?php require __DIR__ . '/includes/footer.php'; ?>