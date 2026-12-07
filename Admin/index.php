<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';

requireAdmin();

$productCount = $pdo->query("SELECT COUNT(*) FROM products")->fetchColumn();
$messageCount = $pdo->query("SELECT COUNT(*) FROM messages")->fetchColumn();
$userCount = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();

include __DIR__ . '/includes/header.php';
?>

<h1>Admin Dashboard</h1>

<div class="dashboard-grid">
    <div class="dashboard-card">
        <h2><?php echo $productCount; ?></h2>
        <p>Products</p>
        <a href="products.php">Manage Products</a>
    </div>

    <div class="dashboard-card">
        <h2><?php echo $messageCount; ?></h2>
        <p>Messages</p>
        <a href="messages.php">View Messages</a>
    </div>

    <div class="dashboard-card">
        <h2><?php echo $userCount; ?></h2>
        <p>Registered Users</p>
    </div>
</div>

<?php include '/includes/footer.php'; ?>