<?php
require_once __DIR__ . '/functions.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>D's Electronics</title>
    <link rel="stylesheet" href="/css/style.css">
</head>
<body>

<header class="header">
    <a href="/index.php" class="logo">D's <span>Electronics</span></a>

    <nav>
        <a href="/index.php">Home</a>
        <a href="/products.php">Products</a>
        <a href="/about.php">About</a>
        <a href="/contact.php">Contact</a>

        <?php if (isLoggedIn()): ?>
            <?php if (isAdmin()): ?>
                <a href="/admin/index.php">Admin</a>
            <?php endif; ?>
            <a href="/logout.php">Logout</a>
        <?php else: ?>
            <a href="/login.php">Login</a>
            <a href="/register.php">Register</a>
        <?php endif; ?>
    </nav>
</header>

<main class="container">