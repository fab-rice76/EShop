
<?php
require_once __DIR__ . '/includes/db.php';
include __DIR__ . '/includes/header.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if (!$id) {
        echo '<div class="alert alert-error">Produit introuvable.</div>';
        include __DIR__ . '/includes/footer.php';
        exit;
}
$stmt = $pdo->prepare('SELECT p.*, c.name AS category FROM products p LEFT JOIN categories c ON p.category_id = c.id WHERE p.id = ?');
$stmt->execute([$id]);
$product = $stmt->fetch();
if (!$product) {
        echo '<div class="alert alert-error">Produit introuvable.</div>';
        include __DIR__ . '/includes/footer.php';
        exit;
}
// Gestion du panier (ajout)
$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        if (!isset($_SESSION['cart'])) $_SESSION['cart'] = [];
        $pid = $product['id'];
        if (!isset($_SESSION['cart'][$pid])) {
                $_SESSION['cart'][$pid] = 1;
        } else {
                $_SESSION['cart'][$pid]++;
        }
        $message = '<div class="alert alert-success">Produit ajouté au panier !</div>';
}
?>

<div class="product-detail">
    <div class="container">
        <div class="breadcrumb">
            <a href="index.php">Accueil</a>
            <span>/</span>
            <a href="products.php">Produits</a>
            <span>/</span>
            <span><?php echo htmlspecialchars($product['name']); ?></span>
        </div>
        <?php if ($message) echo $message; ?>
        <div class="product-detail-grid">
            <div class="product-detail-image">
                <img src="<?php echo htmlspecialchars($product['image_url']); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>">
            </div>
            <div class="product-detail-info">
                <h1><?php echo htmlspecialchars($product['name']); ?></h1>
                <p class="product-category"><?php echo htmlspecialchars($product['category'] ?? ''); ?></p>
                <div class="product-price-section">
                    <span class="price"><?php echo number_format($product['price'], 0,',', ' '); ?>FCFA</span>
                    <div class="product-badges">
                        <?php if ($product['stock_quantity'] > 0): ?>
                            <span class="badge in-stock">En stock (<?php echo (int)$product['stock_quantity']; ?>)</span>
                        <?php else: ?>
                            <span class="badge out-of-stock">Rupture de stock</span>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="product-description-section">
                    <h3>Description</h3>
                    <p><?php echo htmlspecialchars($product['description']); ?></p>
                </div>
                <div class="add-to-cart-section">
                    <form method="post">
                        <button type="submit" class="btn btn-primary add-to-cart-large">Ajouter au panier</button>
                    </form>
                </div>
                <a href="products.php" class="btn btn-outline">&larr; Retour à la boutique</a>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
