<?php

require_once __DIR__ . '/config/database.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    $stmt = $pdo->prepare(
        "SELECT * FROM users WHERE email = ?"
    );

    $stmt->execute([$email]);

    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {

        session_regenerate_id(true);

        $_SESSION['user_id'] = $user['id'];
        $_SESSION['name'] = $user['name'];
        $_SESSION['email'] = $user['email'];
        $_SESSION['role'] = $user['role'];

        if ($user['role'] === 'admin') {

            header("Location: /D-s-Electronics/admin/index.php");

        } else {

            header("Location: /D-s-Electronics/account.php");

        }

        exit;

    } else {

        $error = "Incorrect email or password.";

    }

}

$pageTitle = "Login";

require __DIR__ . '/includes/header.php';

?>

<div class="auth-wrap">

<form method="POST" class="form-card auth-card">

<h1>Welcome Back</h1>

<?php if ($error): ?>

<div class="alert error"><?= e($error) ?></div>

<?php endif; ?>

<label>Email Address</label>

<input type="email" name="email" required>

<label>Password</label>

<input type="password" name="password" required>

<button class="btn btn-primary btn-block">
Login
</button>

<p>
Don't have an account?
<a href="/D-s-Electronics/register.php">Register</a>
</p>

</form>

</div>

<?php require __DIR__ . '/includes/footer.php'; ?>