<?php
require_once '../config/database.php';
require_once '../includes/functions.php';

requireAdmin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $price = $_POST['price'] ?? '';
    $category = trim($_POST['category'] ?? '');

    if ($name !== '' && is_numeric($price) && $price >= 0) {
        $stmt = $pdo->prepare(
            "INSERT INTO products (name, description, price, category)
             VALUES (?, ?, ?, ?)"
        );

        $stmt->execute([$name, $description, $price, $category]);
    }

    header("Location: products.php");
    exit;
}

if (isset($_GET['delete'])) {
    $stmt = $pdo->prepare("DELETE FROM products WHERE id = ?");
    $stmt->execute([(int) $_GET['delete']]);

    header("Location: products.php");
    exit;
}

$products = $pdo->query("SELECT * FROM products ORDER BY id DESC")
                ->fetchAll(PDO::FETCH_ASSOC);

include '../includes/header.php';
?>

<h1>Manage Products</h1>

<form method="POST" class="form-card">
    <label>Product Name</label>
    <input type="text" name="name" required>

    <label>Description</label>
    <textarea name="description"></textarea>

    <label>Price</label>
    <input type="number" name="price" min="0" step="0.01" required>

    <label>Category</label>
    <input type="text" name="category">

    <button class="btn" type="submit">Add Product</button>
</form>

<h2>Existing Products</h2>

<?php foreach ($products as $product): ?>
    <div class="admin-item">
        <strong><?php echo clean($product['name']); ?></strong>
        <span>$<?php echo number_format($product['price'], 2); ?></span>
        <a href="?delete=<?php echo $product['id']; ?>"
           onclick="return confirm('Delete this product?')">Delete</a>
    </div>
<?php endforeach; ?>

<?php include '../includes/footer.php'; ?>