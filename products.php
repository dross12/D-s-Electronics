<?php
require_once 'config/database.php';
require_once 'includes/functions.php';
include 'includes/header.php';

$stmt = $pdo->query("SELECT * FROM products ORDER BY name ASC");
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<h1>Our Products</h1>
<p>Browse the electronics available at D's Electronics.</p>

<div class="product-grid">
    <?php foreach ($products as $product): ?>
        <div class="product-card">
            <div class="product-placeholder">
                <?php echo clean($product['category']); ?>
            </div>

            <h3><?php echo clean($product['name']); ?></h3>
            <p><?php echo clean($product['description']); ?></p>
            <strong>$<?php echo number_format($product['price'], 2); ?></strong>
        </div>
    <?php endforeach; ?>
</div>

<?php include 'includes/footer.php'; ?>