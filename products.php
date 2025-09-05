
<?php
require_once __DIR__ . '/includes/db.php';
include __DIR__ . '/includes/header.php';

// Recherche par nom ou catégorie
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$cat = isset($_GET['cat']) ? (int)$_GET['cat'] : 0;

$sql = 'SELECT p.*, c.name AS category FROM products p LEFT JOIN categories c ON p.category_id = c.id WHERE 1';
$params = [];
if ($search) {
        $sql .= ' AND p.name LIKE ?';
        $params[] = "%$search%";
}
if ($cat) {
        $sql .= ' AND p.category_id = ?';
        $params[] = $cat;
}
$sql .= ' ORDER BY p.name';
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$products = $stmt->fetchAll();

// Récupérer les catégories pour le filtre
$cats = $pdo->query('SELECT * FROM categories')->fetchAll();
?>

<div class="products-page">
    <div class="container">
        <div class="page-header">
            <h1 class="page-title">Nos Produits</h1>
        </div>
        <div class="products-layout">
            <aside class="filters-sidebar">
                <div class="filter-section">
                    <h3>Catégories</h3>
                    <div class="filter-group">
                        <label class="filter-option">
                            <input type="radio" name="cat" value="0" <?php if ($cat == 0) echo 'checked'; ?> onclick="window.location='products.php'">
                            <span>Toutes</span>
                        </label>
                        <?php foreach ($cats as $c): ?>
                            <label class="filter-option">
                                <input type="radio" name="cat" value="<?php echo $c['id']; ?>" <?php if ($cat == $c['id']) echo 'checked'; ?> onclick="window.location='products.php?cat=<?php echo $c['id']; ?>'">
                                <span><?php echo htmlspecialchars($c['name']); ?></span>
                            </label>
                        <?php endforeach; ?>
                    </div>
                </div>
            </aside>
            <div class="products-main">
                <form method="get" class="search-box" style="margin-bottom:2rem;">
                    <input type="text" name="search" placeholder="Rechercher..." value="<?php echo htmlspecialchars($search); ?>">
                    <input type="hidden" name="cat" value="<?php echo $cat; ?>">
                    <button type="submit">🔍</button>
                </form>
                <div class="products-controls">
                    <span class="results-count">
                        <?php echo count($products); ?> produit(s) trouvé(s)
                    </span>
                </div>
                <div class="products-grid">
                    <?php foreach ($products as $product): ?>
                        <div class="product-card fade-in">
                            <div class="product-image">
                                <img src="<?php echo htmlspecialchars($product['image_url']); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>">
                                <div class="product-badges">
                                    <?php if ($product['stock_quantity'] > 0): ?>
                                        <span class="badge in-stock"> <?php echo (int)$product['stock_quantity']; ?></span>
                                    <?php else: ?>
                                        <span class="badge out-of-stock">0</span>
                                    <?php endif; ?>
                                </div>
                            </div>
                            <div class="product-info">
                                <h3 class="product-name"><?php echo htmlspecialchars($product['name']); ?></h3>
                                <p class="product-description"><?php echo htmlspecialchars($product['description']); ?></p>
                                <div class="product-price">
                                    <span class="price"><?php echo number_format($product['price'], 0, ',', ' '); ?> FCFA</span>
                                </div>
                                <div class="product-actions">
                                    <a href="product.php?id=<?php echo $product['id']; ?>" class="view-product-btn">Voir</a>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                    <?php if (empty($products)): ?>
                        <p>Aucun produit trouvé.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
