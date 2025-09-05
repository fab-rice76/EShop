
<?php
require_once __DIR__ . '/includes/db.php';
include __DIR__ . '/includes/header.php';

if (!isset($_SESSION['user'])) {
        echo '<div class="alert alert-error">Vous devez être connecté pour voir vos commandes.</div>';
        include __DIR__ . '/includes/footer.php';
        exit;
}
$user_id = $_SESSION['user']['id'];
$stmt = $pdo->prepare('SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC');
$stmt->execute([$user_id]);
$orders = $stmt->fetchAll();
?>

<div class="orders-page">
    <div class="container">
        <div class="page-header">
            <h1 class="page-title">Mes commandes</h1>
        </div>
        <?php if ($orders): ?>
            <?php foreach ($orders as $order): ?>
                <div class="order-card">
                    <div class="order-header">
                        <div class="order-info">
                            <h3>Commande n°<?php echo $order['id']; ?></h3>
                            <p>Date : <?php echo htmlspecialchars($order['created_at']); ?></p>
                        </div>
                    </div>
                    <div class="order-items">
                        <?php
                        $stmt2 = $pdo->prepare('SELECT oi.quantity, p.name FROM order_items oi JOIN products p ON oi.product_id = p.id WHERE oi.order_id = ?');
                        $stmt2->execute([$order['id']]);
                        $items = $stmt2->fetchAll();
                        foreach ($items as $item): ?>
                            <div class="order-item-row">
                                <div class="order-item-info-small">
                                    <h4><?php echo htmlspecialchars($item['name']); ?></h4>
                                    <p>Quantité : <?php echo $item['quantity']; ?></p>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="no-orders">
                <h2>Vous n'avez pas encore passé de commande.</h2>
                <a href="products.php" class="btn btn-primary">Voir les produits</a>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
