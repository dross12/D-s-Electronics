
<?php

require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/config/database.php';

$error = '';

$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($email === '' || $password === '') {

        $error = "Please enter your email and password.";

    } else {

        try {

            $stmt = $pdo->prepare(
                "SELECT id, name, email, password, role
                 FROM users
                 WHERE email = ?
                 LIMIT 1"
            );

            $stmt->execute([$email]);

            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            if (
                $user &&
                password_verify($password, $user['password'])
            ) {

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

        } catch (PDOException $e) {

            $error = "Unable to access your account. Please try again.";

        }

    }

}

$pageTitle = "Login";

require __DIR__ . '/includes/header.php';

?>

<div class="auth-wrap">

    <form method="POST"
          action="/D-s-Electronics/login.php"
          class="form-card auth-card">

        <h1>Welcome Back</h1>

        <p>Sign in to your D's Electronics account.</p>

        <?php if ($error): ?>

            <div class="alert error">
                <?= e($error) ?>
            </div>

        <?php endif; ?>

        <label for="email">Email Address</label>

        <input
            type="email"
            id="email"
            name="email"
            value="<?= e($email) ?>"
            autocomplete="email"
            required
        >

        <label for="password">Password</label>

        <input
            type="password"
            id="password"
            name="password"
            autocomplete="current-password"
            required
        >

        <button type="submit" class="btn btn-primary btn-block">
            Login
        </button>

        <p>
            Don't have an account?
            <a href="/D-s-Electronics/register.php">Register</a>
        </p>

    </form>

</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
