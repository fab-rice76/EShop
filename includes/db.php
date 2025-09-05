<?php
// Connexion à la base de données avec PDO (sécurisé)
// À adapter avec vos identifiants MySQL

$host = 'sql100.infinityfree.com';
$db   = 'if0_39802182_eshop';
$user = 'if0_39802182';
$pass = 'vJHgmA7ZplGX';
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (PDOException $e) {
    exit('Erreur de connexion à la base de données : ' . $e->getMessage());
}
