<?php

require_once __DIR__ . '/config/database.php';

$pageTitle = "Products";

$search = trim($_GET['q'] ?? '');

$sql = "SELECT * FROM products WHERE name LIKE ? OR category LIKE ?";

$stmt = $pdo->prepare($sql);

$stmt->execute([
    "%$search%",
    "%$search%"
]);

$products = $stmt->fetchAll();

require __DIR__ . '/includes/header.php';

?>

<section class="page-intro">

<h1>Our Products</h1>

<p>Find the technology you need.</p>

</section>

<form class="filter-bar" method="GET">

<input
type="search"
name="q"
placeholder="Search products..."
value="<?= e($search) ?>">

<button class="btn btn-primary">Search</button>

</form>

<div class="product-grid">

<?php foreach ($products as $product): ?>

<div class="product-card">

<img
src="<?= e($product['image']) ?>"
alt="<?= e($product['name']) ?>">

<div class="product-info">

<span class="category">
<?= e($product['category']) ?>
</span>

<h3><?= e($product['name']) ?></h3>

<strong><?= money($product['price']) ?></strong>

<a class="add-btn"
href="/D-s-Electronics/product.php?id=<?= (int)$product['id'] ?>">
View Details
</a>

</div>

</div>

<?php endforeach; ?>

</div>

<?php require __DIR__ . '/includes/footer.php'; ?>