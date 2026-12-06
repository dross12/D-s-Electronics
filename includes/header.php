<?php
require_once __DIR__ . '/functions.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>D's Electronics</title>
    <link rel="stylesheet" href="/ds-electronics/assets/css/style.css">
</head>
<body>

<header class="header">
    <a href="/ds-electronics/index.php" class="logo">D's <span>Electronics</span></a>

    <nav>
        <a href="/ds-electronics/index.php">Home</a>
        <a href="/ds-electronics/products.php">Products</a>
        <a href="/ds-electronics/about.php">About</a>
        <a href="/ds-electronics/contact.php">Contact</a>

        <?php if (isLoggedIn()): ?>
            <?php if (isAdmin()): ?>
                <a href="/ds-electronics/admin/index.php">Admin</a>
            <?php endif; ?>
            <a href="/ds-electronics/logout.php">Logout</a>
        <?php else: ?>
            <a href="/ds-electronics/login.php">Login</a>
            <a href="/ds-electronics/register.php">Register</a>
        <?php endif; ?>
    </nav>
</header>

<main class="container">