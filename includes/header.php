<?php
// Header commun à toutes les pages
session_start();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mini Eshop</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<header>
    <nav>
        <a href="index.php">Accueil</a>
        <a href="products.php">Produits</a>
        <a href="cart.php">Panier</a>
        <?php if (isset($_SESSION['user'])): ?>
            <!-- Icône profil -->
            <div class="profile-menu">
                <span class="profile-icon">👤</span>
                <div class="profile-dropdown">
                    <a href="profile.php">Mon profil</a>
                    <a href="orders.php">Mes commandes</a>
                    <a href="logout.php">Déconnexion</a>
                </div>
            </div>
            <?php if (!empty($_SESSION['user']['is_admin']) && ($_SESSION['user']['is_admin'] == 1 || $_SESSION['user']['is_admin'] === '1')): ?>
                <a href="admin.php">Admin</a>
            <?php endif; ?>
        <?php else: ?>
            <a href="login.php">Connexion</a>
            <a href="register.php">Inscription</a>
        <?php endif; ?>
    </nav>
</header>
<main>
