
<?php

require_once __DIR__ . '/functions.php';

$pageTitle = $pageTitle ?? "D's Electronics";
$flash = getFlash();

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?= e($pageTitle) ?> | D's Electronics</title>

    <!-- Correct CSS location -->
    <link rel="stylesheet" href="/D-s-Electronics/css/style.css?v=43">
</head>

<body>

<div class="topbar">
    Grenada's Technology Store | Quality Electronics
</div>

<header class="site-header">

    <a href="/D-s-Electronics/index.php" class="brand">
        <span class="brand-mark">D</span>

        <span>
            D'S ELECTRONICS
            <small>TECHNOLOGY MADE SIMPLE</small>
        </span>
    </a>

    <button class="menu-toggle" id="menuToggle" type="button">
        ☰
    </button>

    <nav id="mainNav">
        <a href="/D-s-Electronics/index.php">Home</a>
        <a href="/D-s-Electronics/products.php">Shop</a>
        <a href="/D-s-Electronics/about.php">About</a>
        <a href="/D-s-Electronics/contact.php">Contact</a>

        <?php if (adminUser()): ?>
            <a href="/D-s-Electronics/admin/index.php">Dashboard</a>
        <?php endif; ?>
    </nav>

    <div class="header-actions">

        <a href="/D-s-Electronics/cart.php">
            Cart (<?= cartCount() ?>)
        </a>

        <?php if (loggedIn()): ?>
            <a href="/D-s-Electronics/account.php">Account</a>
            <a href="/D-s-Electronics/logout.php">Logout</a>
        <?php else: ?>
            <a href="/D-s-Electronics/login.php">Login</a>
        <?php endif; ?>

        <button
            type="button"
            id="darkModeToggle"
            class="theme-toggle"
            aria-label="Toggle dark mode">
            🌙 Dark Mode
        </button>

    </div>

</header>

<main>

<?php if ($flash): ?>
    <div class="container">
        <div class="alert <?= e($flash['type']) ?>">
            <?= e($flash['message']) ?>
        </div>
    </div>
<?php endif; ?>
