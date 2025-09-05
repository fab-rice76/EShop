
<?php
require_once __DIR__ . '/includes/db.php';
include __DIR__ . '/includes/header.php';

// Récupérer 4 produits populaires
$stmt = $pdo->query('SELECT * FROM products ORDER BY RAND() LIMIT 4');
$products = $stmt->fetchAll();
?>

<section class="hero">
    <div class="container">
        <div class="hero-content">
            <h1>Découvrez nos produits exceptionnels</h1>
            <p>
                Une sélection premium d'appareils électroniques et d'accessoires
                pour améliorer votre quotidien avec style et performance.
            </p>
            <div class="hero-image">
             <img src="https://images.pexels.com/photos/230544/pexels-photo-230544.jpeg" alt="Shopping">
            </div>
            <a href="products.php" class="btn btn-primary btn-large">Découvrir nos produits</a>
        </div>
    </div>
</section>

<section class="featured-products">
    <div class="container">
        <div class="section-header">
            <h2 class="section-title">Produits Populaires</h2>
            <a href="products.php" class="view-all">Voir tout →</a>
        </div>
        <div class="products-grid">
            <?php foreach ($products as $product): ?>
                <div class="product-card fade-in">
                    <div class="product-image">
                        <img src="<?php echo htmlspecialchars($product['image_url']); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>">
                        <div class="product-badges">
                            <div class="product-badges">
                                <?php if ($product['stock_quantity'] > 0): ?>
                                    <span class="badge in-stock"><?php echo (int)$product['stock_quantity']; ?></span>
                                <?php else: ?>
                                    <span class="badge out-of-stock">0</span>
                                <?php endif; ?>
                            </div>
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
        </div>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
