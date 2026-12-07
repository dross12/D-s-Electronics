<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function e($value) {
    return htmlspecialchars(
        (string)($value ?? ''),
        ENT_QUOTES,
        'UTF-8'
    );
}

function loggedIn() {
    return isset($_SESSION['user_id']);
}

function adminUser() {
    return ($_SESSION['role'] ?? '') === 'admin';
}

function requireLogin() {

    if (!loggedIn()) {
        header("Location: /D-s-Electronics/login.php");
        exit;
    }

}

function requireAdmin() {

    if (!adminUser()) {
        header("Location: /D-s-Electronics/login.php");
        exit;
    }

}

function money($amount) {
    return 'EC$' . number_format((float)$amount, 2);
}

function cartCount() {
    return array_sum($_SESSION['cart'] ?? []);
}

function setFlash($message, $type = 'success') {
    $_SESSION['flash'] = [
        'message' => $message,
        'type' => $type
    ];
}

function getFlash() {

    $flash = $_SESSION['flash'] ?? null;

    unset($_SESSION['flash']);

    return $flash;
}