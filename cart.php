<?php
require_once __DIR__ . '/includes/db.php';
include __DIR__ . '/includes/header.php';

$cart = isset($_SESSION['cart']) ? $_SESSION['cart'] : [];
$products = [];
$total = 0;
$message = '';

// Récupérer les produits du panier
if ($cart) {
    $ids = implode(',', array_map('intval', array_keys($cart)));
    $stmt = $pdo->query("SELECT * FROM products WHERE id IN ($ids)");
    $products = $stmt->fetchAll();
}

// Mise à jour des quantités avec + et -
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Augmenter
    if (isset($_POST['increase'])) {
        foreach ($_POST['increase'] as $pid => $val) {
            if (isset($_SESSION['cart'][$pid])) {
                $_SESSION['cart'][$pid]++;
            }
        }
    }

    // Diminuer
    if (isset($_POST['decrease'])) {
        foreach ($_POST['decrease'] as $pid => $val) {
            if (isset($_SESSION['cart'][$pid]) && $_SESSION['cart'][$pid] > 1) {
                $_SESSION['cart'][$pid]--;
            } else {
                unset($_SESSION['cart'][$pid]); // Supprimer si quantité = 0
            }
        }
    }
}

// Confirmer la commande
if (isset($_POST['order']) && $cart && isset($_SESSION['user'])) {
    try {
        $pdo->beginTransaction();
        $pdo->prepare('INSERT INTO orders (user_id) VALUES (?)')->execute([$_SESSION['user']['id']]);
        $order_id = $pdo->lastInsertId();

        foreach ($cart as $pid => $qty) {
            // Vérifier le stock_quantity
            $stmt = $pdo->prepare("SELECT stock_quantity FROM products WHERE id = ?");
            $stmt->execute([$pid]);
            $stock_quantity = $stmt->fetchColumn();

            if ($stock_quantity < $qty) {
                throw new Exception("stock_quantity insuffisant pour le produit ID $pid");
            }

            // Insérer la ligne de commande
            $pdo->prepare('INSERT INTO order_items (order_id, product_id, quantity) VALUES (?, ?, ?)')
                ->execute([$order_id, $pid, $qty]);

            // Décrémenter le stock_quantity
            $pdo->prepare("UPDATE products SET stock_quantity = stock_quantity - ? WHERE id = ?")->execute([$qty, $pid]);
        }

        $pdo->commit();
        unset($_SESSION['cart']);
        $message = '<div class="alert alert-success">Commande confirmée !</div>';
    } catch (Exception $e) {
        $pdo->rollBack();
        $message = '<div class="alert alert-error">Erreur : ' . htmlspecialchars($e->getMessage()) . '</div>';
    }
}

// Annuler le panier
if (isset($_POST['cancel'])) {
    unset($_SESSION['cart']);
    $products = [];
    $message = '<div class="alert alert-error">Panier vidé.</div>';
}
?>

<div class="cart-page">
    <div class="container">
        <div class="page-header">
            <h1 class="page-title">Votre panier</h1>
        </div>
        <?php if ($message) echo $message; ?>
        <?php if ($products): ?>
            <form method="post">
                <div class="cart-items">
                    <?php foreach ($products as $prod): 
                        $qty = $cart[$prod['id']];
                        $subtotal = $qty * $prod['price'];
                        $total += $subtotal;
                    ?>
                    <div class="cart-item-full">
                        <img src="<?php echo htmlspecialchars($prod['image_url']); ?>" 
                             alt="<?php echo htmlspecialchars($prod['name']); ?>" 
                             class="cart-item-image-full">

                        <div class="cart-item-details">
                            <h3><?php echo htmlspecialchars($prod['name']); ?></h3>
                            <p><?php echo htmlspecialchars($prod['description']); ?></p>
                        </div>

                        <div class="item-price">
                            <?php echo number_format($prod['price'], 0, ',', ' '); ?> FCFA
                        </div>

                        <div class="item-total">
                            <?php echo number_format($subtotal, 0, ',', ' '); ?> FCFA
                        </div>

                        <div class="item-qty">
                            <button type="submit" name="decrease[<?php echo $prod['id']; ?>]" class="btn-qty">-</button>
                            <span><?php echo $qty; ?></span>
                            <button type="submit" name="increase[<?php echo $prod['id']; ?>]" class="btn-qty">+</button>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>

                <div class="cart-summary">
                    <div class="summary-card">
                        <div class="summary-line total">
                            <span>Total</span>
                            <span><?php echo number_format($total, 0, ',', ' '); ?> FCFA</span>
                        </div>
                        <div class="checkout-actions">
                            <button type="submit" name="order" class="btn btn-primary btn-full" 
                                <?php if (!isset($_SESSION['user'])) echo 'disabled'; ?>>
                                Confirmer la commande
                            </button>
                            <button type="submit" name="cancel" class="btn btn-outline btn-full">Annuler le panier</button>
                        </div>
                        <?php if (!isset($_SESSION['user'])): ?>
                            <div class="alert alert-info" style="margin-top:1rem;">
                                Vous devez être connecté pour commander.
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </form>
        <?php else: ?>
            <div class="empty-cart-page">
                <h2>Votre panier est vide.</h2>
                <a href="products.php" class="btn btn-primary">Voir les produits</a>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>

<style>
.btn-qty {
    padding: 4px 8px;
    margin: 0 3px;
    background: #eee;
    border: 1px solid #ccc;
    cursor: pointer;
}
.item-qty span {
    min-width: 30px;
    display: inline-block;
    text-align: center;
}
</style>
