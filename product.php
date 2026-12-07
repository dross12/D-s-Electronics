<?php

require_once __DIR__ . '/config/database.php';

$id = (int)($_GET['id'] ?? 0);

$stmt = $pdo->prepare(
    "SELECT * FROM products WHERE id = ?"
);

$stmt->execute([$id]);

$product = $stmt->fetch();

if (!$product) {
    exit("Product not found.");
}

$pageTitle = $product['name'];

require __DIR__ . '/includes/header.php';

?>

<div class="detail-layout">

<div class="detail-image">

<img src="<?= e($product['image']) ?>"
alt="<?= e($product['name']) ?>">

</div>

<div class="detail-copy">

<span class="eyebrow">
<?= e($product['category']) ?>
</span>

<h1><?= e($product['name']) ?></h1>

<h2><?= money($product['price']) ?></h2>

<p><?= e($product['description']) ?></p>

<p>Available stock: <?= (int)$product['stock'] ?></p>

<form method="POST" action="/D-s-Electronics/cart.php">

<input type="hidden" name="action" value="add">

<input type="hidden"
name="product_id"
value="<?= (int)$product['id'] ?>">

<label>Quantity</label>

<input type="number"
name="quantity"
value="1"
min="1"
max="<?= max(1, (int)$product['stock']) ?>">

<button class="btn btn-primary"
<?= $product['stock'] < 1 ? 'disabled' : '' ?>>
Add to Cart
</button>

</form>

</div>

</div>

<?php require __DIR__ . '/includes/footer.php'; ?>