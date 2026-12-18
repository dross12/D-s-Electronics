
<?php

require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/config/database.php';

$pageTitle = "Checkout";
$error = '';

if (empty($_SESSION['cart'])) {
    setFlash("Your shopping cart is empty.", "error");
    header("Location: /D-s-Electronics/cart.php");
    exit;
}

// Generate security token
if (empty($_SESSION['checkout_token'])) {
    $_SESSION['checkout_token'] = bin2hex(random_bytes(32));
}

// Load cart products from database
function getCheckoutItems($pdo) {

    $cart = $_SESSION['cart'] ?? [];

    if (!$cart) {
        return [];
    }

    $ids = array_map('intval', array_keys($cart));
    $ids = array_filter($ids, fn($id) => $id > 0);

    if (!$ids) {
        return [];
    }

    $placeholders = implode(',', array_fill(0, count($ids), '?'));

    $stmt = $pdo->prepare(
        "SELECT id, name, price, image, stock
         FROM products
         WHERE id IN ($placeholders)"
    );

    $stmt->execute($ids);

    return $stmt->fetchAll();
}

$items = getCheckoutItems($pdo);
$total = 0;

foreach ($items as $item) {
    $quantity = (int)($_SESSION['cart'][$item['id']] ?? 0);
    $total += $quantity * (float)$item['price'];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $customerName = trim($_POST['customer_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $address = trim($_POST['address'] ?? '');
    $token = $_POST['checkout_token'] ?? '';

    if (!hash_equals($_SESSION['checkout_token'], $token)) {

        $error = "Invalid checkout request. Please refresh the page.";

    } elseif (
        $customerName === '' ||
        !filter_var($email, FILTER_VALIDATE_EMAIL) ||
        $address === ''
    ) {

        $error = "Please complete all required fields correctly.";

    } else {

        try {

            $pdo->beginTransaction();

            // Recheck products and stock before creating order
            $verifiedItems = [];
            $verifiedTotal = 0;

            foreach ($_SESSION['cart'] as $productId => $quantity) {

                $productId = (int)$productId;
                $quantity = (int)$quantity;

                if ($productId <= 0 || $quantity <= 0) {
                    throw new Exception("Invalid cart item.");
                }

                $stmt = $pdo->prepare(
                    "SELECT id, name, price, stock
                     FROM products
                     WHERE id = ?
                     FOR UPDATE"
                );

                $stmt->execute([$productId]);

                $product = $stmt->fetch();

                if (!$product) {
                    throw new Exception("A product in your cart is no longer available.");
                }

                if ($quantity > (int)$product['stock']) {
                    throw new Exception(
                        $product['name'] . " does not have enough stock available."
                    );
                }

                $verifiedItems[] = [
                    'id' => $product['id'],
                    'name' => $product['name'],
                    'price' => $product['price'],
                    'quantity' => $quantity
                ];

                $verifiedTotal += $quantity * (float)$product['price'];
            }

            if (!$verifiedItems) {
                throw new Exception("Your cart is empty.");
            }

            // Save order
            $userId = $_SESSION['user_id'] ?? null;

            $stmt = $pdo->prepare(
                "INSERT INTO orders
                (user_id, customer_name, email, address, total, status)
                VALUES (?, ?, ?, ?, ?, 'Pending')"
            );

            $stmt->execute([
                $userId,
                $customerName,
                $email,
                $address,
                $verifiedTotal
            ]);

            $orderId = $pdo->lastInsertId();

            // Save order items and update stock
            $itemStmt = $pdo->prepare(
                "INSERT INTO order_items
                (order_id, product_id, product_name, quantity, unit_price)
                VALUES (?, ?, ?, ?, ?)"
            );

            $stockStmt = $pdo->prepare(
                "UPDATE products
                 SET stock = stock - ?
                 WHERE id = ?"
            );

            foreach ($verifiedItems as $item) {

                $itemStmt->execute([
                    $orderId,
                    $item['id'],
                    $item['name'],
                    $item['quantity'],
                    $item['price']
                ]);

                $stockStmt->execute([
                    $item['quantity'],
                    $item['id']
                ]);
            }

            $pdo->commit();

            // Clear cart and checkout token
            $_SESSION['cart'] = [];
            unset($_SESSION['checkout_token']);

            $_SESSION['last_order_id'] = $orderId;

            header("Location: /D-s-Electronics/order-success.php");
            exit;

        } catch (Exception $e) {

            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }

            $error = $e->getMessage();

        } catch (PDOException $e) {

            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }

            $error = "We could not process your order. Please check your database settings and try again.";
        }
    }
}

// Reload products after a failed submission
$items = getCheckoutItems($pdo);
$total = 0;

foreach ($items as $item) {
    $quantity = (int)($_SESSION['cart'][$item['id']] ?? 0);
    $total += $quantity * (float)$item['price'];
}

require __DIR__ . '/includes/header.php';

?>

<section class="page-intro">
    <h1>Checkout</h1>
    <p>Complete your details to place your order.</p>
</section>

<div class="checkout-layout">

    <div class="checkout-form">

        <h2>Delivery Information</h2>

        <?php if ($error): ?>
            <div class="alert error">
                <?= e($error) ?>
            </div>
        <?php endif; ?>

        <form method="POST">

            <input
                type="hidden"
                name="checkout_token"
                value="<?= e($_SESSION['checkout_token']) ?>"
            >

            <label>Full Name</label>
            <input
                type="text"
                name="customer_name"
                value="<?= e($_POST['customer_name'] ?? '') ?>"
                required
            >

            <label>Email Address</label>
            <input
                type="email"
                name="email"
                value="<?= e($_POST['email'] ?? '') ?>"
                required
            >

            <label>Delivery Address</label>
            <textarea
                name="address"
                rows="4"
                required
            ><?= e($_POST['address'] ?? '') ?></textarea>

            <h3>Payment Method</h3>

            <div class="payment-option">
                <strong>Demo Checkout</strong>
                <p>
                    This is a demonstration order.
                    No real payment will be collected.
                </p>
            </div>

            <button type="submit" class="btn btn-primary">
                Place Order
            </button>

        </form>

    </div>

    <aside class="checkout-summary">

        <h2>Your Order</h2>

        <?php foreach ($items as $item):

            $quantity = (int)($_SESSION['cart'][$item['id']] ?? 0);
            $subtotal = $quantity * (float)$item['price'];

        ?>

            <div class="checkout-item">

                <div>
                    <strong><?= e($item['name']) ?></strong>
                    <p>Quantity: <?= $quantity ?></p>
                </div>

                <strong><?= money($subtotal) ?></strong>

            </div>

        <?php endforeach; ?>

        <hr>

        <h3>Total: <?= money($total) ?></h3>

        <a href="/D-s-Electronics/cart.php">
            Return to Cart
        </a>

    </aside>

</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
