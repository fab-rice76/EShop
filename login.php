
<?php
require_once __DIR__ . '/includes/db.php';
include __DIR__ . '/includes/header.php';

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';
        if (!$username || !$password) {
                $error = 'Tous les champs sont obligatoires.';
        } else {
                $stmt = $pdo->prepare('SELECT * FROM users WHERE username = ? OR email = ?');
                $stmt->execute([$username, $username]);
                $user = $stmt->fetch();
                if ($user && password_verify($password, $user['password'])) {
                        // Connexion OK
                        $_SESSION['user'] = [
                                'id' => $user['id'],
                                'username' => $user['username'],
                                'email' => $user['email'],
                                'is_admin' => $user['is_admin']
                        ];
                        if ($user['is_admin']) {
                                header('Location: admin.php');
                        } else {
                                header('Location: index.php');
                        }
                        exit;
                } else {
                        $error = 'Identifiants incorrects.';
                }
        }
}
?>

<div class="auth-page">
    <div class="auth-container">
        <div class="auth-card">
            <div class="auth-header">
                <h2>Connexion</h2>
                <p>Connectez-vous à votre compte</p>
            </div>
            <?php if ($error): ?>
                <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>
            <form method="post" class="auth-form">
                <div class="form-group">
                    <label>Nom d'utilisateur ou email :</label>
                    <input type="text" name="username" required>
                </div>
                <div class="form-group">
                    <label>Mot de passe :</label>
                    <input type="password" name="password" required>
                </div>
                <div class="form-actions">
                    <button type="submit" class="btn btn-primary btn-full">Se connecter</button>
                </div>
            </form>
            <div class="auth-footer">
                Pas encore de compte ? <a href="register.php">S'inscrire</a>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
