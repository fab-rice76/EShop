<?php
require_once __DIR__ . '/includes/db.php';
include __DIR__ . '/includes/header.php';

if (!isset($_SESSION['user']) || ($_SESSION['user']['is_admin'] != 1 && $_SESSION['user']['is_admin'] !== '1')) {
    echo '<div class="alert alert-error">Accès réservé à l\'administrateur.</div>';
    include __DIR__ . '/includes/footer.php';
    exit;
}

$message = '';

// --- Traitement ajout produit avec Uploadcare ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['addprod'])) {
    $name = trim($_POST['name'] ?? '');
    $desc = trim($_POST['description'] ?? '');
    $price = floatval($_POST['price'] ?? 0);
    $cat = intval($_POST['category_id'] ?? 0);
    if ($cat === 0) {
        $cat = null;
    }
    $stock = intval($_POST['stock_quantity'] ?? 0);
    $image_url = trim($_POST['image_url'] ?? '');

    if ($name && $price > 0 && $image_url) {
        $pdo->prepare('INSERT INTO products (name, description, price, image_url, stock_quantity, category_id) VALUES (?, ?, ?, ?, ?, ?)')
            ->execute([$name, $desc, $price, $image_url, $stock, $cat]);
        $message = '<div class="alert alert-success">Produit ajouté.</div>';
    }
}

// --- Mise à jour du stock ---
if (isset($_POST['update_stock_id'], $_POST['new_stock'])) {
    $id = (int)$_POST['update_stock_id'];
    $newStock = (int)$_POST['new_stock'];
    $stmt = $pdo->prepare("UPDATE products SET stock_quantity=? WHERE id=?");
    $stmt->execute([$newStock, $id]);
    $message = '<div class="alert alert-success">Stock mis à jour !</div>';
    header("Refresh:0");
    exit;
}

// --- Suppression produit ---
if (isset($_GET['delprod'])) {
    $pid = (int)$_GET['delprod'];
    $pdo->prepare('DELETE FROM products WHERE id = ?')->execute([$pid]);
    $message = '<div class="alert alert-error">Produit supprimé.</div>';
}

// --- Chargement des données ---
$prods = $pdo->query('SELECT p.*, c.name AS category FROM products p LEFT JOIN categories c ON p.category_id = c.id')->fetchAll();
$cats = $pdo->query('SELECT * FROM categories')->fetchAll();
$orders = $pdo->query('SELECT o.*, u.username, u.phone FROM orders o LEFT JOIN users u ON o.user_id = u.id ORDER BY o.created_at DESC')->fetchAll();
$users = $pdo->query('SELECT * FROM users')->fetchAll();
?>

<!-- Uploadcare Widget -->
<script src="https://ucarecdn.com/libs/widget/3.x/uploadcare.full.min.js"></script>

<div class="admin-page">
    <div class="container">
        <div class="page-header">
            <h1 class="page-title">Admin - Gestion du site</h1>
        </div>
        <?php if ($message) echo $message; ?>
        <div class="admin-nav">
            <button class="admin-nav-btn active" type="button">Produits</button>
            <button class="admin-nav-btn" type="button">Commandes</button>
            <button class="admin-nav-btn" type="button">Utilisateurs</button>
        </div>
<script>
// JS simple pour navigation admin (affichage des sections)
document.addEventListener('DOMContentLoaded', function() {
    const navBtns = document.querySelectorAll('.admin-nav-btn');
    const sections = document.querySelectorAll('.admin-section');
    navBtns.forEach((btn, idx) => {
        btn.addEventListener('click', function() {
            navBtns.forEach(b => b.classList.remove('active'));
            btn.classList.add('active');
            sections.forEach((sec, i) => {
                if (i === idx) sec.classList.add('active');
                else sec.classList.remove('active');
            });
        });
    });
});
</script>
        <div class="admin-section active">
            <div class="section-header">
                <h2>Produits</h2>
            </div>
            <!-- Formulaire d'ajout de produit avec Uploadcare -->
            <form method="post" class="product-form" style="margin-bottom:2rem;">
                <input type="hidden" name="addprod" value="1">
                <div class="form-grid">
                    <div class="form-group">
                        <label>Nom :</label>
                        <input type="text" name="name" required>
                    </div>
                    <div class="form-group">
                        <label>Description :</label>
                        <input type="text" name="description">
                    </div>
                    <div class="form-group">
                        <label>Prix :</label>
                        <input type="number" step="0.01" name="price" required>
                    </div>
                    <div class="form-group">
                        <label>Stock :</label>
                        <input type="number" name="stock_quantity" min="0" required>
                    </div>
                    <div class="form-group">
                        <label>Catégorie :</label>
                        <select name="category_id">
                            <option value="0">Aucune</option>
                            <?php foreach ($cats as $c): ?>
                                <option value="<?php echo $c['id']; ?>"><?php echo htmlspecialchars($c['name']); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Image (Uploadcare) :</label>
                        <input type="hidden"
                               role="uploadcare-uploader"
                               name="image_url"
                               data-public-key="b2f8a618e38571474884"
                               data-images-only="true"
                               data-crop="free"
                               required />
                    </div>
                </div>
                <button type="submit" class="btn btn-primary">Ajouter</button>
            </form>
            <!-- Tableau des produits avec gestion du stock -->
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Image</th>
                        <th>Nom</th>
                        <th>Prix</th>
                        <th>Stock</th>
                        <th>Catégorie</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($prods as $p): ?>
                    <tr>
                        <td><?php echo $p['id']; ?></td>
                        <td>
                            <?php if (!empty($p['image_url'])): ?>
                                <img src="<?php echo htmlspecialchars($p['image_url']); ?>" alt="" class="product-image-small">
                            <?php endif; ?>
                        </td>
                        <td><?php echo htmlspecialchars($p['name']); ?></td>
                        <td><?php echo number_format($p['price'], 2, ',', ' '); ?> €</td>
                        <td>
                            <?php echo (int)($p['stock_quantity'] ?? 0); ?>
                            <form method="post" style="display:inline;">
                                <input type="hidden" name="update_stock_id" value="<?php echo $p['id']; ?>">
                                <input type="number" name="new_stock" value="<?php echo (int)($p['stock_quantity'] ?? 0); ?>" min="0" style="width:60px;">
                                <button type="submit" class="btn btn-outline btn-small">OK</button>
                            </form>
                        </td>
                        <td><?php echo htmlspecialchars($p['category'] ?? ''); ?></td>
                        <td>
                            <a href="admin.php?delprod=<?php echo $p['id']; ?>" class="btn btn-danger btn-small" onclick="return confirm('Supprimer ce produit ?');">Supprimer</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
       <div class="admin-section">
    <div class="section-header">
        <h2>Commandes</h2>
    </div>
    <table class="admin-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Utilisateur</th>
                <th>Téléphone</th>
                <th>Date</th>
                <th>Produits</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($orders as $order): ?>
            <tr>
                <td><?php echo $order['id']; ?></td>
                <td><?php echo htmlspecialchars($order['username']); ?></td>
                <td><?php echo !empty($order['phone']) ? htmlspecialchars($order['phone']) : '-'; ?></td>
                <td><?php echo htmlspecialchars($order['created_at']); ?></td>
                <td>
                    <ul style="margin:0;padding-left:18px;">
                    <?php
                        $stmt2 = $pdo->prepare('SELECT oi.quantity, p.name 
                                                FROM order_items oi 
                                                JOIN products p ON oi.product_id = p.id 
                                                WHERE oi.order_id = ?');
                        $stmt2->execute([$order['id']]);
                        $items = $stmt2->fetchAll();
                        foreach ($items as $item): ?>
                            <li><?php echo $item['quantity']; ?> × <?php echo htmlspecialchars($item['name']); ?></li>
                    <?php endforeach; ?>
                    </ul>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>

        <div class="admin-section">
            <div class="section-header">
                <h2>Utilisateurs</h2>
            </div>
            <table class="admin-table">
                <thead>
                    <tr><th>ID</th><th>Nom d'utilisateur</th><th>Email</th><th>Admin</th></tr>
                </thead>
                <tbody>
                <?php foreach ($users as $u): ?>
                    <tr>
                        <td><?php echo $u['id']; ?></td>
                        <td><?php echo htmlspecialchars($u['username']); ?></td>
                        <td><?php echo htmlspecialchars($u['email']); ?></td>
                        <td><?php echo $u['is_admin'] ? 'Oui' : 'Non'; ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>