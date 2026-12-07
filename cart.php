<?php

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if ($_SERVER['REQUEST_METHOD'] === 'POST'
    && ($_POST['action'] ?? '') === 'add') {

    $id = (int)($_POST['product_id'] ?? 0);
    $quantity = max(1, (int)($_POST['quantity'] ?? 1));

    $stmt = $pdo->prepare(
        "SELECT stock FROM products WHERE id = ?"
    );

    $stmt->execute([$id]);

    $product = $stmt->fetch();

    if ($product && $product['stock'] > 0) {

        $_SESSION['cart'][$id] = min(
            (int)$product['stock'],
            ($_SESSION['cart'][$id] ?? 0) + $quantity
        );

        setFlash("Product added to cart.");

    } else {

        setFlash("Product is unavailable.", "error");

    }

    header("Location: /D-s-Electronics/cart.php");
    exit;
}

if (isset($_GET['remove'])) {

    unset($_SESSION['cart'][(int)$_GET['remove']]);

    header("Location: /D-s-Electronics/cart.php");
    exit;
}

$pageTitle = "Shopping Cart";

$items = [];
$total = 0;

if (!empty($_SESSION['cart'])) {

    $ids = array_map('intval', array_keys($_SESSION['cart']));

    $placeholders = implode(',', array_fill(0, count($ids), '?'));

    $stmt = $pdo->prepare(
        "SELECT * FROM products WHERE id IN ($placeholders)"
    );

    $stmt->execute($ids);

    $items = $stmt->fetchAll();

}

require __DIR__ . '/includes/header.php';

?>

<h1>Shopping Cart</h1>

<?php if (!$items): ?>

<div class="empty-state">

<h2>Your cart is empty.</h2>

<a href="/D-s-Electronics/products.php"
class="btn btn-primary">
Start Shopping
</a>

</div>

<?php else: ?>

<?php foreach ($items as $item):

$quantity = (int)$_SESSION['cart'][$item['id']];

$subtotal = $quantity * $item['price'];

$total += $subtotal;

?>

<div class="cart-item">

<img src="<?= e($item['image']) ?>" alt="">

<div>

<h3><?= e($item['name']) ?></h3>

<p>Quantity: <?= $quantity ?></p>

<strong><?= money($subtotal) ?></strong>

<a class="remove-link"
href="?remove=<?= (int)$item['id'] ?>">
Remove
</a>

</div>

</div>

<?php endforeach; ?>

<div class="order-summary">

<h2>Order Summary</h2>

<h3>Total: <?= money($total) ?></h3>

<a href="/D-s-Electronics/checkout.php"
class="btn btn-primary">
Checkout
</a>

</div>

<?php endif; ?>

<?php require __DIR__ . '/includes/footer.php'; ?>