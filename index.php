<?php
require_once "config/database.php";
require_once "includes/functions.php";
include "includes/header.php";

$stmt = $pdo->query("SELECT * FROM products ORDER BY id DESC LIMIT 4");
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<section class="hero">
    <div>
        <p class="eyebrow">WELCOME TO D'S ELECTRONICS</p>
        <h1>Technology for<br>Everyday Life.</h1>
        <p>Discover electronics, accessories and devices at D's Electronics.</p>
        <a href="products.php" class="btn">Explore Products</a>
    </div>
</section>

<section>
    <h2>Featured Products</h2>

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
</section>

<?php include 'includes/footer.php'; ?>