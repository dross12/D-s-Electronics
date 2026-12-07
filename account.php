<?php

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';

requireLogin();

requireLogin();

$stmt = $pdo->prepare(
    "SELECT * FROM orders
     WHERE user_id = ?
     ORDER BY created_at DESC"
);

$stmt->execute([$_SESSION['user_id']]);

$orders = $stmt->fetchAll();

$pageTitle = "My Account";

require __DIR__ . '/includes/header.php';

?>

<h1>Welcome, <?= e($_SESSION['name']) ?></h1>

<h2>Your Orders</h2>

<div class="form-card">

<?php if (!$orders): ?>

<p>You have not placed any orders yet.</p>

<?php else: ?>

<div class="table-wrap">

<table>

<tr>
<th>Order</th>
<th>Date</th>
<th>Total</th>
<th>Status</th>
</tr>

<?php foreach ($orders as $order): ?>

<tr>

<td>#<?= (int)$order['id'] ?></td>

<td><?= e($order['created_at']) ?></td>

<td><?= money($order['total']) ?></td>

<td><?= e($order['status']) ?></td>

</tr>

<?php endforeach; ?>

</table>

</div>

<?php endif; ?>

</div>

<?php require __DIR__ . '/includes/footer.php'; ?>