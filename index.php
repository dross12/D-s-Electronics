<?php

require_once __DIR__ . '/config/database.php';

$pageTitle = "Home";

$products = $pdo->query(
    "SELECT * FROM products
     WHERE featured = 1
     ORDER BY created_at DESC
     LIMIT 4"
)->fetchAll();

require __DIR__ . '/includes/header.php';

?>

<section class="hero">

<div class="hero-content">

<span class="eyebrow">WELCOME TO D'S ELECTRONICS</span>

<h1>
Technology that
<span>moves you forward.</span>
</h1>

<p>
Discover quality electronics, computers,
smartphones and accessories at D's Electronics.
</p>

<a href="/D-s-Electronics/products.php"
class="btn btn-primary">
Explore Products
</a>

</div>

<div class="hero-image">

<img
src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRIKk7Xwfzkbiq5jE3fOWKN9p4ShRGAjde1tzQ33LLQwQ&s=10"
alt="Electronics collection">

</div>

</section>

<section class="benefits">

<div>
<h3>Quality Products</h3>
<p>Carefully selected electronics.</p>
</div>

<div>
<h3>Easy Shopping</h3>
<p>A simple shopping experience.</p>
</div>

<div>
<h3>Customer Support</h3>
<p>We are here to help.</p>
</div>

</section>

<section class="section-heading">

<div>
<span class="eyebrow">OUR COLLECTION</span>
<h2>Featured Products</h2>
<p>Explore some of our popular products.</p>
</div>

<a href="/D-s-Electronics/products.php" class="text-link">
View All Products →
</a>

</section>

<div class="product-grid">

<?php foreach ($products as $product): ?>

<div class="product-card">

<a href="/D-s-Electronics/product.php?id=<?= (int)$product['id'] ?>">

<img
src="<?= e($product['image']) ?>"
alt="<?= e($product['name']) ?>">

</a>

<div class="product-info">

<span class="category">
<?= e($product['category']) ?>
</span>

<h3><?= e($product['name']) ?></h3>

<strong><?= money($product['price']) ?></strong>

<a class="add-btn"
href="/D-s-Electronics/product.php?id=<?= (int)$product['id'] ?>">
View Product
</a>

</div>

</div>

<?php endforeach; ?>

</div>

<section class="promo">

<h2>Upgrade Your Technology Today</h2>

<p>Discover products that make everyday life easier.</p>

<a href="/D-s-Electronics/products.php"
class="btn btn-light">
Shop Now
</a>

</section>

<?php require __DIR__ . '/includes/footer.php'; ?>