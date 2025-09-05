
<?php
require_once __DIR__ . '/includes/db.php';
include __DIR__ . '/includes/header.php';

$error = '';
$success = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $username = trim($_POST['username'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $password2 = $_POST['password2'] ?? '';
        if (!$username || !$email || !$password || !$password2) {
                $error = 'Tous les champs sont obligatoires.';
        } elseif ($password !== $password2) {
                $error = 'Les mots de passe ne correspondent pas.';
        } else {
                // Vérifier si l'utilisateur existe déjà
                $stmt = $pdo->prepare('SELECT id FROM users WHERE username = ? OR email = ?');
                $stmt->execute([$username, $email]);
                if ($stmt->fetch()) {
                        $error = 'Nom d\'utilisateur ou email déjà utilisé.';
                } else {
                        $hash = password_hash($password, PASSWORD_DEFAULT);
                        $stmt = $pdo->prepare('INSERT INTO users (username, email, password) VALUES (?, ?, ?)');
                        $stmt->execute([$username, $email, $hash]);
                        $success = 'Inscription réussie ! <a href="login.php">Se connecter</a>';
                }
        }
}
?>

<div class="auth-page">
    <div class="auth-container">
        <div class="auth-card">
            <div class="auth-header">
                <h2>Inscription</h2>
                <p>Créez votre compte</p>
            </div>
            <?php if ($error): ?>
                <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>
            <?php if ($success): ?>
                <div class="alert alert-success"><?php echo $success; ?></div>
            <?php endif; ?>
            <form method="post" class="auth-form">
                <div class="form-group">
                    <label>Nom d'utilisateur :</label>
                    <input type="text" name="username" required>
                </div>
                <div class="form-group">
                    <label>Email :</label>
                    <input type="email" name="email" required>
                </div>
                <div class="form-group">
                    <label>Mot de passe :</label>
                    <input type="password" name="password" required>
                </div>
                <div class="form-group">
                    <label>Confirmer le mot de passe :</label>
                    <input type="password" name="password2" required>
                </div>
                <div class="form-actions">
                    <button type="submit" class="btn btn-primary btn-full">S'inscrire</button>
                </div>
            </form>
            <div class="auth-footer">
                Déjà inscrit ? <a href="login.php">Se connecter</a>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
