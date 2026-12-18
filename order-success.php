
<?php

require_once __DIR__ . '/includes/functions.php';

$pageTitle = "Order Successful";

$orderId = $_SESSION['last_order_id'] ?? null;

if (!$orderId) {
    header("Location: /D-s-Electronics/products.php");
    exit;
}

unset($_SESSION['last_order_id']);

require __DIR__ . '/includes/header.php';

?>

<section class="success-container">

    <div class="success-icon">✓</div>

    <h1>Thank You for Your Order!</h1>

    <p>
        Your order has been successfully submitted.
        We appreciate your shopping with D's Electronics.
    </p>

    <div class="order-number">
        Order Number: #<?= (int)$orderId ?>
    </div>

    <p>
        Your order is currently marked as Pending.
    </p>

    <a href="/D-s-Electronics/products.php"
       class="btn btn-primary">
        Continue Shopping
    </a>

</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
