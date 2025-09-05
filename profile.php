<?php
require_once __DIR__ . '/includes/db.php';
include __DIR__ . '/includes/header.php';

// Récupérer l'utilisateur connecté
$user_id = $_SESSION['user']['id'];
$stmt = $pdo->prepare('SELECT * FROM users WHERE id = ?');
$stmt->execute([$user_id]);
$user = $stmt->fetch();

$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $first_name = trim($_POST['first_name'] ?? '');
    $last_name = trim($_POST['last_name'] ?? '');
    $address = trim($_POST['address'] ?? '');
    $postal_code = trim($_POST['postal_code'] ?? '');
    $city = trim($_POST['city'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    // Mettre à jour les informations

    $stmt = $pdo->prepare('UPDATE users SET first_name=?, last_name=?, address=?, postal_code=?, city=?, phone=? WHERE id=?');
    $stmt->execute([$first_name, $last_name, $address, $postal_code, $city, $phone, $user_id]);
    $message = '<div class="alert alert-success">Profil mis à jour !</div>';

    // Recharger les infos utilisateur
    $stmt = $pdo->prepare('SELECT * FROM users WHERE id = ?');
    $stmt->execute([$user_id]);
    $user = $stmt->fetch();
}
?>

<div class="profile-page">
    <h2>Mon profil</h2>
    <?php if ($message) echo $message; ?>

    <form method="post" class="profile-form">
        <div class="form-group">
            <label>Nom d'utilisateur :</label>
            <input type="text" name="username" value="<?php echo htmlspecialchars($user['username'] ?? ''); ?>">
        </div>
        <div class="form-group">
            <label>Email :</label>
            <input type="text" name="email" value="<?php echo htmlspecialchars($user['email'] ?? ''); ?>">
        </div>
         <div class="form-group">
            <label>Nom :</label>
            <input type="text" name="last_name" value="<?php echo htmlspecialchars($user['last_name'] ?? ''); ?>">
        </div>
        <div class="form-group">
            <label>Prénom :</label>
            <input type="text" name="first_name" value="<?php echo htmlspecialchars($user['first_name'] ?? ''); ?>">
        </div>
        <div class="form-group">
            <label>Adresse :</label>
            <input type="text" name="address" value="<?php echo htmlspecialchars($user['address'] ?? ''); ?>">
        </div>
        <div class="form-group">
            <label>Téléphone :</label>
            <input type="text" name="phone" value="<?php echo htmlspecialchars($user['phone'] ?? ''); ?>">
        </div>
        <div class="form-group">
            <label>Ville :</label>
            <input type="text" name="city" value="<?php echo htmlspecialchars($user['city'] ?? ''); ?>">
        </div>
        <div class="form-group">
            <label>Date d'inscription :</label>
            <input type="text" name="created_at" value="<?php echo htmlspecialchars($user['created_at'] ?? ''); ?>" readonly>
        </div>
        <button type="submit" class="btn btn-primary">Mettre à jour</button>
    </form>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>
